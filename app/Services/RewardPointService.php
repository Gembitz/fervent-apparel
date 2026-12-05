<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RewardPointService
{
    public const MIN_ELIGIBLE_AMOUNT = 100_000;
    public const BASE_UNIT_AMOUNT    = 10_000; // 1 base poin per Rp10.000
    public const POINT_VALUE_IDR     = 1;      // 1 Poin = Rp1 saat pencairan refund / belanja ulang
    public const POINT_EXPIRY_MONTHS = 12;

    /**
     * Menghitung perolehan poin secara proporsional dengan Bonus Tier Multiplier (Anti Split-Order):
     * - < Rp100.000      : 0 poin
     * - >= Rp100.000     : Base (1 poin / Rp10.000) × 1.00
     * - >= Rp500.000     : Base (1 poin / Rp10.000) × 1.25
     * - >= Rp1.000.000   : Base (1 poin / Rp10.000) × 1.50
     */
    public function calculatePoints(float|int $eligibleAmount): int
    {
        $amount = (int) floor($eligibleAmount);

        if ($amount < self::MIN_ELIGIBLE_AMOUNT) {
            return 0;
        }

        $basePoints = intdiv($amount, self::BASE_UNIT_AMOUNT);
        $multiplier = $this->getTierMultiplier($amount);

        return (int) floor($basePoints * $multiplier);
    }

    /**
     * Mengembalikan multiplier bonus berdasarkan tier belanja.
     */
    public function getTierMultiplier(int $amount): float
    {
        if ($amount >= 1_000_000) {
            return 1.50;
        }

        if ($amount >= 500_000) {
            return 1.25;
        }

        if ($amount >= self::MIN_ELIGIBLE_AMOUNT) {
            return 1.00;
        }

        return 0.0;
    }

    /**
     * Menghitung nominal belanja yang berhak mendapat poin (Subtotal Produk, exclude ongkir).
     * Fallback ke total_tagihan jika detail_pesanan tidak tersedia.
     */
    public function resolveEligibleAmount(Pesanan $pesanan): float
    {
        $subtotalProduk = (float) DetailPesanan::where('pesanan_id', $pesanan->id_pesanan)
            ->sum('subtotal_harga');

        return $subtotalProduk > 0 ? $subtotalProduk : (float) $pesanan->total_tagihan;
    }

    /**
     * Memberikan poin reward ke pelanggan saat pesanan selesai (diterima pelanggan).
     * Bersifat idempoten & mencatat riwayat mutasi di tabel point_transactions.
     */
    public function awardForOrder(Pesanan $pesanan): int
    {
        if (! $pesanan->user_id) {
            return 0;
        }

        return DB::transaction(function () use ($pesanan) {
            $lockedOrder = Pesanan::where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder || $lockedOrder->poin_diberikan_at !== null) {
                return 0;
            }

            $eligibleAmount = $this->resolveEligibleAmount($lockedOrder);
            $points = $this->calculatePoints($eligibleAmount);

            $lockedOrder->poin_diperoleh = $points;
            $lockedOrder->poin_diberikan_at = now();
            $lockedOrder->save();

            if ($points > 0) {
                $user = User::where('id', $lockedOrder->user_id)->lockForUpdate()->first();
                if ($user) {
                    $newBalance = (int) $user->poin_reward + $points;
                    $user->poin_reward = $newBalance;
                    $user->save();

                    PointTransaction::create([
                        'user_id'       => $user->id,
                        'pesanan_id'    => $lockedOrder->id_pesanan,
                        'type'          => 'earn',
                        'points'        => $points,
                        'balance_after' => $newBalance,
                        'description'   => "Perolehan poin dari pesanan #{$lockedOrder->kode_pesanan} (Subtotal Rp" . number_format($eligibleAmount, 0, ',', '.') . ')',
                        'expired_at'    => now()->addMonths(self::POINT_EXPIRY_MONTHS),
                    ]);

                    Log::info("Reward poin diberikan: +{$points} poin untuk user #{$user->id} (Pesanan {$lockedOrder->kode_pesanan}).");
                }
            }

            return $points;
        });
    }

    /**
     * Menarik kembali poin reward jika pesanan yang sudah mendapat poin dibatalkan/refund.
     */
    public function revokeForOrder(Pesanan $pesanan): int
    {
        if (! $pesanan->user_id) {
            return 0;
        }

        return DB::transaction(function () use ($pesanan) {
            $lockedOrder = Pesanan::where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder || $lockedOrder->poin_diberikan_at === null || $lockedOrder->poin_diperoleh <= 0) {
                return 0;
            }

            $pointsToRevoke = (int) $lockedOrder->poin_diperoleh;

            $user = User::where('id', $lockedOrder->user_id)->lockForUpdate()->first();
            if ($user) {
                $newBalance = max(0, (int) $user->poin_reward - $pointsToRevoke);
                $user->poin_reward = $newBalance;
                $user->save();

                PointTransaction::create([
                    'user_id'       => $user->id,
                    'pesanan_id'    => $lockedOrder->id_pesanan,
                    'type'          => 'revoke',
                    'points'        => -$pointsToRevoke,
                    'balance_after' => $newBalance,
                    'description'   => "Penarikan poin karena pesanan #{$lockedOrder->kode_pesanan} dibatalkan/retur",
                    'expired_at'    => null,
                ]);
            }

            $lockedOrder->poin_diperoleh = 0;
            $lockedOrder->poin_diberikan_at = null;
            $lockedOrder->save();

            Log::info("Reward poin ditarik kembali: -{$pointsToRevoke} poin dari user #{$lockedOrder->user_id} (Pesanan {$lockedOrder->kode_pesanan}).");

            return $pointsToRevoke;
        });
    }

    /**
     * Penyesuaian poin manual oleh Admin (add, subtract, set) sekaligus mencatat ledger.
     */
    public function adminAdjust(User $user, string $mode, int $amount, ?string $reason = null): int
    {
        return DB::transaction(function () use ($user, $mode, $amount, $reason) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
            $current = (int) $lockedUser->poin_reward;

            $newBalance = match ($mode) {
                'add'      => $current + $amount,
                'subtract' => max(0, $current - $amount),
                'set'      => max(0, $amount),
            };

            $delta = $newBalance - $current;
            $lockedUser->poin_reward = $newBalance;
            $lockedUser->save();

            if ($delta !== 0) {
                PointTransaction::create([
                    'user_id'       => $lockedUser->id,
                    'pesanan_id'    => null,
                    'type'          => 'admin_adjust',
                    'points'        => $delta,
                    'balance_after' => $newBalance,
                    'description'   => $reason ?: "Penyesuaian poin oleh Admin (mode: {$mode})",
                    'expired_at'    => $delta > 0 ? now()->addMonths(self::POINT_EXPIRY_MONTHS) : null,
                ]);
            }

            return $newBalance;
        });
    }

    /**
     * Mengkreditkan dana pengembalian retur dalam bentuk Poin Belanja (1 Poin = Rp1).
     */
    public function creditRefundPoints(User $user, Pesanan $pesanan, int $pointsAmount, string $kodeRetur): int
    {
        if ($pointsAmount <= 0) {
            return 0;
        }

        return DB::transaction(function () use ($user, $pesanan, $pointsAmount, $kodeRetur) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            // Pastikan idempoten: satu retur tidak dikreditkan dua kali
            $alreadyCredited = PointTransaction::where('user_id', $lockedUser->id)
                ->where('pesanan_id', $pesanan->id_pesanan)
                ->where('type', 'refund_point')
                ->where('description', 'LIKE', "%{$kodeRetur}%")
                ->exists();

            if ($alreadyCredited) {
                return (int) $lockedUser->poin_reward;
            }

            $newBalance = (int) $lockedUser->poin_reward + $pointsAmount;
            $lockedUser->poin_reward = $newBalance;
            $lockedUser->save();

            PointTransaction::create([
                'user_id'       => $lockedUser->id,
                'pesanan_id'    => $pesanan->id_pesanan,
                'type'          => 'refund_point',
                'points'        => $pointsAmount,
                'balance_after' => $newBalance,
                'description'   => "Pengembalian dana retur #{$kodeRetur} (Pesanan #{$pesanan->kode_pesanan}) ke Poin Belanja",
                'expired_at'    => now()->addMonths(self::POINT_EXPIRY_MONTHS),
            ]);

            Log::info("Refund poin retur dikreditkan: +{$pointsAmount} poin untuk user #{$lockedUser->id} ({$kodeRetur}).");

            return $newBalance;
        });
    }

    /**
     * Menggunakan Poin Belanja pelanggan sebagai potongan pembayaran di Checkout (1 Poin = Rp1).
     *
     * @throws \RuntimeException Jika saldo poin tidak mencukupi
     */
    public function redeemForOrder(User $user, Pesanan $pesanan, int $pointsToRedeem): int
    {
        if ($pointsToRedeem <= 0) {
            return 0;
        }

        return DB::transaction(function () use ($user, $pesanan, $pointsToRedeem) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
            $currentBalance = (int) $lockedUser->poin_reward;

            if ($currentBalance < $pointsToRedeem) {
                throw new \RuntimeException("Saldo Poin Anda tidak mencukupi (tersedia {$currentBalance} poin).");
            }

            $newBalance = $currentBalance - $pointsToRedeem;
            $lockedUser->poin_reward = $newBalance;
            $lockedUser->save();

            PointTransaction::create([
                'user_id'       => $lockedUser->id,
                'pesanan_id'    => $pesanan->id_pesanan,
                'type'          => 'redeem',
                'points'        => -$pointsToRedeem,
                'balance_after' => $newBalance,
                'description'   => "Pemakaian Poin Belanja untuk pesanan #{$pesanan->kode_pesanan}",
                'expired_at'    => null,
            ]);

            Log::info("Redeem poin checkout: -{$pointsToRedeem} poin dari user #{$lockedUser->id} (Pesanan {$pesanan->kode_pesanan}).");

            return $newBalance;
        });
    }

    /**
     * Mengembalikan Poin Belanja yang sempat terpakai jika pesanan Midtrans dibatalkan/kedaluwarsa.
     */
    public function refundRedeemedPointsForOrder(Pesanan $pesanan): int
    {
        $used = (int) ($pesanan->poin_digunakan ?? 0);
        if (! $pesanan->user_id || $used <= 0) {
            return 0;
        }

        return DB::transaction(function () use ($pesanan, $used) {
            $alreadyRefunded = PointTransaction::where('user_id', $pesanan->user_id)
                ->where('pesanan_id', $pesanan->id_pesanan)
                ->where('type', 'refund_redeem')
                ->exists();

            if ($alreadyRefunded) {
                return 0;
            }

            $lockedUser = User::where('id', $pesanan->user_id)->lockForUpdate()->first();
            if (! $lockedUser) {
                return 0;
            }

            $newBalance = (int) $lockedUser->poin_reward + $used;
            $lockedUser->poin_reward = $newBalance;
            $lockedUser->save();

            PointTransaction::create([
                'user_id'       => $lockedUser->id,
                'pesanan_id'    => $pesanan->id_pesanan,
                'type'          => 'refund_redeem',
                'points'        => $used,
                'balance_after' => $newBalance,
                'description'   => "Pengembalian Poin Belanja karena pesanan #{$pesanan->kode_pesanan} dibatalkan/kedaluwarsa",
                'expired_at'    => now()->addMonths(self::POINT_EXPIRY_MONTHS),
            ]);

            return $used;
        });
    }
}
