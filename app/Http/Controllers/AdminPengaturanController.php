<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPengaturanController extends Controller
{
    /**
     * Menampilkan halaman Pengaturan Toko & Operasional Admin.
     */
    public function index(): View
    {
        $settings = Pengaturan::allWithDefaults();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Menampilkan halaman khusus Pengaturan Jadwal & Waktu Flash Sale untuk Admin.
     */
    public function flashSale(): View
    {
        $settings = Pengaturan::allWithDefaults();
        $now = Carbon::now('Asia/Jakarta');
        $enabled = ($settings['flash_sale_enabled'] ?? '1') === '1';

        $startAt = ! empty($settings['flash_sale_start_at'])
            ? Carbon::parse($settings['flash_sale_start_at'], 'Asia/Jakarta')
            : null;
        $endAt = ! empty($settings['flash_sale_end_at'])
            ? Carbon::parse($settings['flash_sale_end_at'], 'Asia/Jakarta')
            : null;

        if (! $enabled) {
            $statusKey = 'inactive';
            $statusLabel = 'Dijeda Admin';
        } elseif ($startAt && $now->lt($startAt)) {
            $statusKey = 'upcoming';
            $statusLabel = 'Menunggu Waktu Mulai';
        } elseif ($endAt && $now->gte($endAt)) {
            $statusKey = 'ended';
            $statusLabel = 'Sesi Telah Berakhir';
        } else {
            $statusKey = 'active';
            $statusLabel = 'Sedang Berlangsung';
        }

        return view('admin.flash-sale.index', compact('settings', 'statusKey', 'statusLabel', 'startAt', 'endAt'));
    }

    /**
     * Menyimpan pembaruan jadwal & status Flash Sale dari halaman khusus Flash Sale Admin.
     */
    public function updateFlashSale(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->flashSaleRules($request),
            $this->flashSaleMessages()
        );

        $data = $this->normalizeFlashSaleData($request, $validated);

        $this->saveSettings($data, [
            'flash_sale_enabled'  => 'flash_sale',
            'flash_sale_title'    => 'flash_sale',
            'flash_sale_start_at' => 'flash_sale',
            'flash_sale_end_at'   => 'flash_sale',
        ]);

        return redirect()
            ->route('admin.flash-sale.edit')
            ->with('success', 'Jadwal & waktu Flash Sale berhasil diperbarui.');
    }

    /**
     * Menyimpan pembaruan pengaturan toko secara atomik.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate(array_merge([
            'store_name'            => ['required', 'string', 'max:100'],
            'store_tagline'         => ['nullable', 'string', 'max:150'],
            'support_email'         => ['required', 'email', 'max:120'],
            'support_phone'         => ['required', 'string', 'max:30'],
            'store_address'         => ['required', 'string', 'max:500'],
            'announcement_bar_text' => ['nullable', 'string', 'max:250'],
            'free_shipping_min'     => ['required', 'integer', 'min:0', 'max:100000000'],
            'default_shipping_cost' => ['required', 'integer', 'min:0', 'max:5000000'],
            'points_per_10k_spend'  => ['required', 'integer', 'min:0', 'max:10000'],
            'return_window_days'    => ['required', 'integer', 'min:1', 'max:90'],
            'maintenance_mode'      => ['nullable', 'in:0,1'],
        ], $this->flashSaleRules($request)), array_merge([
            'store_name.required'            => 'Nama toko wajib diisi.',
            'support_email.email'            => 'Format email layanan pelanggan tidak valid.',
            'free_shipping_min.integer'      => 'Minimal gratis ongkir harus berupa angka bulat.',
            'default_shipping_cost.integer'  => 'Ongkos kirim dasar harus berupa angka bulat.',
            'points_per_10k_spend.integer'   => 'Poin per kelipatan Rp10.000 harus berupa angka bulat.',
            'return_window_days.min'         => 'Batas hari retur minimal 1 hari.',
            'return_window_days.max'         => 'Batas hari retur maksimal 90 hari.',
        ], $this->flashSaleMessages()));

        $groups = [
            'store_name'            => 'identity',
            'store_tagline'         => 'identity',
            'support_email'         => 'identity',
            'support_phone'         => 'identity',
            'store_address'         => 'identity',
            'announcement_bar_text' => 'storefront',
            'free_shipping_min'     => 'operations',
            'default_shipping_cost' => 'operations',
            'points_per_10k_spend'  => 'operations',
            'return_window_days'    => 'operations',
            'maintenance_mode'      => 'storefront',
            'flash_sale_enabled'    => 'flash_sale',
            'flash_sale_title'      => 'flash_sale',
            'flash_sale_start_at'   => 'flash_sale',
            'flash_sale_end_at'     => 'flash_sale',
        ];

        $validated['maintenance_mode'] = $request->boolean('maintenance_mode') ? '1' : '0';
        $validated = $this->normalizeFlashSaleData($request, $validated);

        $this->saveSettings($validated, $groups);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }

    private function flashSaleRules(Request $request): array
    {
        return [
            'flash_sale_enabled'  => ['nullable', 'in:0,1'],
            'flash_sale_title'    => ['nullable', 'string', 'max:120'],
            'flash_sale_start_at' => ['nullable', 'date'],
            'flash_sale_end_at'   => [
                'nullable',
                'date',
                Rule::when($request->filled('flash_sale_start_at'), ['after:flash_sale_start_at']),
            ],
        ];
    }

    private function flashSaleMessages(): array
    {
        return [
            'flash_sale_start_at.date' => 'Format waktu mulai Flash Sale tidak valid.',
            'flash_sale_end_at.date'   => 'Format waktu berakhir Flash Sale tidak valid.',
            'flash_sale_end_at.after'  => 'Waktu berakhir Flash Sale harus lebih akhir dari waktu mulai.',
        ];
    }

    private function normalizeFlashSaleData(Request $request, array $validated): array
    {
        if ($request->has('flash_sale_enabled')) {
            $validated['flash_sale_enabled'] = $request->boolean('flash_sale_enabled') ? '1' : '0';
        } else {
            unset($validated['flash_sale_enabled']);
        }

        if ($request->has('flash_sale_title')) {
            $title = trim((string) ($validated['flash_sale_title'] ?? ''));
            $validated['flash_sale_title'] = $title !== '' ? $title : 'FLASH SALE SPESIAL HARI INI';
        } else {
            unset($validated['flash_sale_title']);
        }

        foreach (['flash_sale_start_at', 'flash_sale_end_at'] as $scheduleField) {
            if (! $request->has($scheduleField)) {
                unset($validated[$scheduleField]);
                continue;
            }

            $raw = trim((string) ($validated[$scheduleField] ?? ''));
            $validated[$scheduleField] = $raw !== ''
                ? Carbon::parse($raw, 'Asia/Jakarta')->format('Y-m-d\TH:i')
                : null;
        }

        return $validated;
    }

    private function saveSettings(array $values, array $groups): void
    {
        DB::transaction(function () use ($values, $groups): void {
            foreach ($values as $key => $value) {
                Pengaturan::setValue($key, $value, $groups[$key] ?? 'general');
            }
        });
    }
}
