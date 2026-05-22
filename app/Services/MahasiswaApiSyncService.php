<?php

namespace App\Services;

use App\Models\FinanceStudent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MahasiswaApiSyncService
{
    public function sync(?string $mahasiswaApiUrl = null, ?bool $verifySsl = null): array
    {
        $endpoint = $this->mahasiswaEndpoint($mahasiswaApiUrl);

        $response = Http::acceptJson()
            ->withOptions(['verify' => $verifySsl ?? (bool) config('services.mahasiswa_api.verify_ssl', true)])
            ->timeout(15)
            ->retry(2, 250)
            ->get($endpoint);

        $response->throw();

        $payload = $response->json();
        $students = collect($payload['data'] ?? [])
            ->filter(fn ($student) => is_array($student))
            ->values();

        if (($payload['success'] ?? true) !== true) {
            throw new \UnexpectedValueException('API Mahasiswa mengembalikan status gagal.');
        }
        $syncedAt = now();
        $totals = ['created' => 0, 'updated' => 0];

        $students->each(function (array $student) use ($syncedAt, &$totals) {
            $financeData = [
                'nama' => $this->stringValue($student, ['nama', 'name'], 'Tidak Diketahui'),
                'program_studi' => $this->stringValue($student, ['programStudi', 'program_studi', 'prodi'], '-'),
                'mata_kuliah' => $this->courseList($student),
                'status_akademik' => $this->stringValue($student, ['statusAkademik', 'status_akademik', 'status'], 'Tidak Diketahui'),
                'nilai_ukt' => $this->calculateUkt($student),
                'status_tagihan' => $this->determineBillStatus($student),
                'riwayat_pembayaran' => [],
                'last_synced_at' => $syncedAt,
                'raw_payload' => $student,
            ];

            $model = FinanceStudent::updateOrCreate(
                ['external_id' => $this->externalId($student)],
                $financeData
            );

            $totals[$model->wasRecentlyCreated ? 'created' : 'updated']++;
        });

        return [
            'message' => 'Sinkronisasi data mahasiswa berhasil.',
            'total' => $students->count(),
            'created' => $totals['created'],
            'updated' => $totals['updated'],
            'data' => FinanceStudent::query()->latest('last_synced_at')->get(),
        ];
    }

    private function calculateUkt(array $student): int
    {
        $baseUkt = 2500000;
        $courseCount = count($this->courseList($student));
        $programStudyBonus = strlen($this->stringValue($student, ['programStudi', 'program_studi', 'prodi'], '')) * 500;

        return $baseUkt + ($courseCount * 150000) + $programStudyBonus;
    }

    private function determineBillStatus(array $student): string
    {
        return strcasecmp($this->stringValue($student, ['statusAkademik', 'status_akademik', 'status'], ''), 'Aktif') === 0
            ? 'Belum Lunas'
            : 'Ditangguhkan';
    }

    private function externalId(array $student): string
    {
        foreach (['_id', 'id', 'nim', 'npm'] as $key) {
            if (! empty($student[$key])) {
                return (string) $student[$key];
            }
        }

        return (string) Str::uuid();
    }

    private function courseList(array $student): array
    {
        $courses = $student['mataKuliah'] ?? $student['mata_kuliah'] ?? [];

        if (! is_array($courses)) {
            return [];
        }

        return array_values($courses);
    }

    private function stringValue(array $student, array $keys, string $default): string
    {
        foreach ($keys as $key) {
            if (isset($student[$key]) && $student[$key] !== '') {
                return (string) $student[$key];
            }
        }

        return $default;
    }

    private function mahasiswaEndpoint(?string $mahasiswaApiUrl): string
    {
        $baseUrl = rtrim($mahasiswaApiUrl ?: config('services.mahasiswa_api.base_url'), '/');

        if (str_ends_with($baseUrl, '/api/mahasiswa')) {
            return $baseUrl;
        }

        return $baseUrl . '/api/mahasiswa';
    }
}
