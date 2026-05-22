<?php

namespace Tests\Feature;

use App\Models\FinanceStudent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KeuanganApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_endpoint_saves_mahasiswa_api_data_to_database(): void
    {
        Http::fake([
            'mahasiswa-api-psi.vercel.app/api/mahasiswa' => Http::response([
                'success' => true,
                'count' => 1,
                'data' => [[
                    '_id' => 'kiarra-001',
                    'nama' => 'Kiarra Putri Mulya',
                    'programStudi' => 'Sistem Informasi',
                    'mataKuliah' => ['Pemrograman Web', 'Basis Data'],
                    'statusAkademik' => 'Aktif',
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/api/keuangan/sync');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.created', 1);

        $this->assertDatabaseHas('finance_students', [
            'external_id' => 'kiarra-001',
            'nama' => 'Kiarra Putri Mulya',
            'program_studi' => 'Sistem Informasi',
            'status_akademik' => 'Aktif',
            'status_tagihan' => 'Belum Lunas',
        ]);
    }

    public function test_index_endpoint_returns_stored_finance_students(): void
    {
        FinanceStudent::create([
            'external_id' => 'mhs-002',
            'nama' => 'Siti Rahma',
            'program_studi' => 'Sistem Informasi',
            'mata_kuliah' => ['Basis Data'],
            'status_akademik' => 'Aktif',
            'nilai_ukt' => 2750000,
            'status_tagihan' => 'Belum Lunas',
            'riwayat_pembayaran' => [],
            'last_synced_at' => now(),
            'raw_payload' => ['_id' => 'mhs-002'],
        ]);

        $response = $this->getJson('/api/keuangan/mahasiswa');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');
    }

    public function test_update_endpoint_updates_finance_fields_manually(): void
    {
        FinanceStudent::create([
            'external_id' => 'kiarra-001',
            'nama' => 'Kiarra Putri Mulya',
            'program_studi' => 'Sistem Informasi',
            'mata_kuliah' => ['Basis Data'],
            'status_akademik' => 'Aktif',
            'nilai_ukt' => 2750000,
            'status_tagihan' => 'Belum Lunas',
            'riwayat_pembayaran' => [],
            'last_synced_at' => now(),
            'raw_payload' => ['_id' => 'kiarra-001'],
        ]);

        $response = $this->patchJson('/api/keuangan/mahasiswa/kiarra-001', [
            'nilai_ukt' => 2809000,
            'status_tagihan' => 'Lunas',
            'riwayat_pembayaran' => [
                [
                    'tanggal' => '2026-05-23',
                    'jumlah' => 2809000,
                    'metode' => 'Transfer Bank',
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nilai_ukt', 2809000)
            ->assertJsonPath('data.status_tagihan', 'Lunas');

        $this->assertDatabaseHas('finance_students', [
            'external_id' => 'kiarra-001',
            'nilai_ukt' => 2809000,
            'status_tagihan' => 'Lunas',
        ]);
    }
}
