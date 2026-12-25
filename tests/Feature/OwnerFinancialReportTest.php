<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerFinancialReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    /**
     * Test Dashboard Laporan Keuangan Owner hanya dapat diakses oleh Admin/Owner (HTTP 200).
     */
    public function test_owner_can_access_financial_report_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan');
        $response->assertSee('Total Pendapatan');
        $response->assertSee('Transaksi Selesai');
        $response->assertSee('Produk Terjual');
        $response->assertSee('Tabel Statistik Produk Terlaris (Per-Item)');
    }

    /**
     * Test Alias Route /owner/reports juga dapat diakses oleh Admin/Owner (HTTP 200).
     */
    public function test_owner_can_access_reports_via_owner_url(): void
    {
        $response = $this->actingAs($this->admin)->get('/owner/reports');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan');
    }

    /**
     * Test Owner dapat memfilter laporan berdasarkan periode mingguan/bulanan/tahunan (AC #1).
     */
    public function test_owner_can_filter_report_by_period(): void
    {
        // 1. Filter Mingguan
        $responseWeekly = $this->actingAs($this->admin)->get('/admin/reports?periode=mingguan');
        $responseWeekly->assertStatus(200);
        $responseWeekly->assertSee('7 Hari Terakhir');

        // 2. Filter Bulanan
        $responseMonthly = $this->actingAs($this->admin)->get('/admin/reports?periode=bulanan');
        $responseMonthly->assertStatus(200);
        $responseMonthly->assertSee('Bulan ' . now()->translatedFormat('F Y'));

        // 3. Filter Tahunan
        $responseYearly = $this->actingAs($this->admin)->get('/admin/reports?periode=tahunan');
        $responseYearly->assertStatus(200);
        $responseYearly->assertSee('Tahun ' . now()->format('Y'));
    }

    /**
     * Test Fitur Ekspor Excel / Spreadsheet Resmi (Tugas Teknis 2).
     */
    public function test_owner_can_export_report_to_excel(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports/export/excel?periode=bulanan');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('.xls', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('urn:schemas-microsoft-com:office:spreadsheet', $response->getContent());
        $this->assertStringContainsString('Worksheet ss:Name="Laporan Keuangan"', $response->getContent());
        $this->assertStringContainsString('Worksheet ss:Name="Audit Transaksi"', $response->getContent());
    }

    /**
     * Test Halaman Cetak Bersih PDF A4 (Tugas Teknis 2).
     */
    public function test_owner_can_access_clean_printable_pdf_view(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports/export/pdf?periode=bulanan');

        $response->assertStatus(200);
        $response->assertSee('Cetak Laporan Keuangan & Statistik Penjualan — FERVENT APPAREL', false);
        $response->assertSee('DOKUMEN EKSEKUTIF OWNER');
        $response->assertSee('Rekapitulasi Keuangan & Transaksi', false);
        $response->assertSee('Statistik Produk Terlaris Beserta Volume Unit Terjual');
    }

    /**
     * Test Security: Guest & Pelanggan non-admin tidak dapat mengakses laporan keuangan.
     */
    public function test_guest_and_customer_cannot_access_financial_reports(): void
    {
        $this->get('/admin/reports')->assertRedirect(route('login'));
        $this->getJson('/admin/reports')->assertStatus(401);

        $customer = User::factory()->create(['role' => 'pelanggan']);
        $this->actingAs($customer)->getJson('/admin/reports')->assertStatus(403);
        $this->actingAs($customer)->getJson('/admin/reports/export/excel')->assertStatus(403);
    }
}
