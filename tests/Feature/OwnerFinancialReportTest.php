<?php

namespace Tests\Feature;

use Tests\TestCase;

class OwnerFinancialReportTest extends TestCase
{
    /**
     * Test Dashboard Laporan Keuangan Owner dapat diakses (HTTP 200).
     */
    public function test_owner_can_access_financial_report_dashboard(): void
    {
        $response = $this->get('/admin/reports');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan & Statistik Penjualan');
        $response->assertSee('Total Pendapatan');
        $response->assertSee('Transaksi Selesai');
        $response->assertSee('Total Produk Terjual');
        $response->assertSee('Tabel Statistik Produk Terlaris (Per-Item)');
    }

    /**
     * Test Alias Route /owner/reports juga dapat diakses (HTTP 200).
     */
    public function test_owner_can_access_reports_via_owner_url(): void
    {
        $response = $this->get('/owner/reports');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan & Statistik Penjualan');
    }

    /**
     * Test Owner dapat memfilter laporan berdasarkan periode mingguan/bulanan/tahunan (AC #1).
     */
    public function test_owner_can_filter_report_by_period(): void
    {
        // 1. Filter Mingguan
        $responseWeekly = $this->get('/admin/reports?periode=mingguan');
        $responseWeekly->assertStatus(200);
        $responseWeekly->assertSee('Minggu Ini');

        // 2. Filter Bulanan
        $responseMonthly = $this->get('/admin/reports?periode=bulanan');
        $responseMonthly->assertStatus(200);
        $responseMonthly->assertSee('Bulan Ini (November 2026)');

        // 3. Filter Tahunan
        $responseYearly = $this->get('/admin/reports?periode=tahunan');
        $responseYearly->assertStatus(200);
        $responseYearly->assertSee('Tahun Berjalan (Tahun 2026)');
    }

    /**
     * Test Fitur Ekspor Excel / Spreadsheet Resmi (Tugas Teknis 2).
     */
    public function test_owner_can_export_report_to_excel(): void
    {
        $response = $this->get('/admin/reports/export/excel?periode=bulanan');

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
        $response = $this->get('/admin/reports/export/pdf?periode=bulanan');

        $response->assertStatus(200);
        $response->assertSee('Cetak Laporan Keuangan & Statistik Penjualan — FERVENT APPAREL');
        $response->assertSee('DOKUMEN EKSEKUTIF OWNER');
        $response->assertSee('Rekapitulasi Keuangan & Transaksi');
        $response->assertSee('Statistik Produk Terlaris Beserta Volume Unit Terjual');
    }
}
