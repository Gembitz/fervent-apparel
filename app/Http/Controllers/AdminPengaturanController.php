<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
     * Menyimpan pembaruan pengaturan toko secara atomik.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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
        ], [
            'store_name.required'            => 'Nama toko wajib diisi.',
            'support_email.email'            => 'Format email layanan pelanggan tidak valid.',
            'free_shipping_min.integer'      => 'Minimal gratis ongkir harus berupa angka bulat.',
            'default_shipping_cost.integer'  => 'Ongkos kirim dasar harus berupa angka bulat.',
            'points_per_10k_spend.integer'   => 'Poin per kelipatan Rp10.000 harus berupa angka bulat.',
            'return_window_days.min'         => 'Batas hari retur minimal 1 hari.',
            'return_window_days.max'         => 'Batas hari retur maksimal 90 hari.',
        ]);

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
        ];

        $validated['maintenance_mode'] = $request->boolean('maintenance_mode') ? '1' : '0';

        DB::transaction(function () use ($validated, $groups): void {
            foreach ($validated as $key => $value) {
                Pengaturan::setValue($key, $value, $groups[$key] ?? 'general');
            }
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
