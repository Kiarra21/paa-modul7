<?php

namespace App\Http\Controllers;

use App\Models\FinanceStudent;
use App\Services\MahasiswaApiSyncService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class KeuanganController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => FinanceStudent::query()->latest('last_synced_at')->get(),
        ]);
    }

    public function show(string $externalId): JsonResponse
    {
        $student = FinanceStudent::query()->where('external_id', $externalId)->first();

        if (! $student) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa keuangan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student,
        ]);
    }

    public function update(Request $request, string $externalId): JsonResponse
    {
        $student = FinanceStudent::query()->where('external_id', $externalId)->first();

        if (! $student) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa keuangan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nilai_ukt' => ['sometimes', 'integer', 'min:0'],
            'status_tagihan' => ['sometimes', 'string', 'in:Belum Lunas,Lunas,Ditangguhkan'],
            'riwayat_pembayaran' => ['sometimes', 'array'],
        ]);

        $student->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data keuangan mahasiswa berhasil diperbarui.',
            'data' => $student->fresh(),
        ]);
    }

    public function sync(Request $request, MahasiswaApiSyncService $syncService): JsonResponse
    {
        $validated = $request->validate([
            'mahasiswa_api_url' => ['nullable', 'url'],
            'verify_ssl' => ['nullable', 'boolean'],
        ]);

        try {
            $result = $syncService->sync(
                $validated['mahasiswa_api_url'] ?? null,
                array_key_exists('verify_ssl', $validated) ? $request->boolean('verify_ssl') : null
            );
        } catch (RequestException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari API Mahasiswa.',
                'error' => $exception->getMessage(),
            ], 502);
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Sinkronisasi data mahasiswa gagal.',
                'error' => $exception->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'meta' => [
                'total' => $result['total'],
                'created' => $result['created'],
                'updated' => $result['updated'],
            ],
            'data' => $result['data'],
        ]);
    }
}
