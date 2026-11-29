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
}
