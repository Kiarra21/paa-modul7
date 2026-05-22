<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SwaggerController extends Controller
{
    public function documentation(): View
    {
        return view('swagger');
    }

    public function openapi(): JsonResponse
    {
        return response()->json([
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'API Keuangan SIAKAD',
                'description' => 'Dokumentasi API Keuangan untuk sinkronisasi data mahasiswa dari API Mahasiswa dan penyimpanan data ke database.',
                'version' => '1.0.0',
            ],
            'servers' => [
                [
                    'url' => url('/api'),
                    'description' => 'Local API server',
                ],
            ],
            'tags' => [
                [
                    'name' => 'Keuangan',
                    'description' => 'Endpoint data keuangan mahasiswa dan sinkronisasi API Mahasiswa.',
                ],
            ],
            'paths' => [
                '/keuangan/sync' => [
                    'post' => [
                        'tags' => ['Keuangan'],
                        'summary' => 'Sinkronisasi data mahasiswa',
                        'description' => 'Mengambil data dari API Mahasiswa secara dinamis, menghitung data keuangan, lalu menyimpan atau memperbarui data di database.',
                        'requestBody' => [
                            'required' => false,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        '$ref' => '#/components/schemas/SyncRequest',
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Sinkronisasi berhasil.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/SyncResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '502' => [
                                'description' => 'Gagal mengambil data dari API Mahasiswa.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '500' => [
                                'description' => 'Sinkronisasi gagal.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/keuangan/mahasiswa' => [
                    'get' => [
                        'tags' => ['Keuangan'],
                        'summary' => 'Daftar data keuangan mahasiswa',
                        'description' => 'Menampilkan seluruh data keuangan mahasiswa yang sudah tersimpan di database.',
                        'responses' => [
                            '200' => [
                                'description' => 'Daftar data berhasil ditampilkan.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/FinanceStudentListResponse',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/keuangan/mahasiswa/{externalId}' => [
                    'get' => [
                        'tags' => ['Keuangan'],
                        'summary' => 'Detail data keuangan mahasiswa',
                        'description' => 'Menampilkan satu data keuangan mahasiswa berdasarkan ID dari API Mahasiswa.',
                        'parameters' => [
                            [
                                'name' => 'externalId',
                                'in' => 'path',
                                'required' => true,
                                'description' => 'ID mahasiswa dari API Mahasiswa, contoh: kiarra-001.',
                                'schema' => [
                                    'type' => 'string',
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Detail data berhasil ditampilkan.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/FinanceStudentResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Data tidak ditemukan.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'patch' => [
                        'tags' => ['Keuangan'],
                        'summary' => 'Update data keuangan mahasiswa',
                        'description' => 'Mengubah nilai UKT, status tagihan, dan riwayat pembayaran mahasiswa secara manual.',
                        'parameters' => [
                            [
                                'name' => 'externalId',
                                'in' => 'path',
                                'required' => true,
                                'description' => 'ID mahasiswa dari API Mahasiswa, contoh: kiarra-001.',
                                'schema' => [
                                    'type' => 'string',
                                ],
                            ],
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        '$ref' => '#/components/schemas/UpdateFinanceRequest',
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Data keuangan berhasil diperbarui.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/FinanceStudentUpdateResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Data tidak ditemukan.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '422' => [
                                'description' => 'Data input tidak valid.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ValidationErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'put' => [
                        'tags' => ['Keuangan'],
                        'summary' => 'Update data keuangan mahasiswa',
                        'description' => 'Mengubah nilai UKT, status tagihan, dan riwayat pembayaran mahasiswa secara manual.',
                        'parameters' => [
                            [
                                'name' => 'externalId',
                                'in' => 'path',
                                'required' => true,
                                'description' => 'ID mahasiswa dari API Mahasiswa, contoh: kiarra-001.',
                                'schema' => [
                                    'type' => 'string',
                                ],
                            ],
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        '$ref' => '#/components/schemas/UpdateFinanceRequest',
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Data keuangan berhasil diperbarui.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/FinanceStudentUpdateResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Data tidak ditemukan.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                            '422' => [
                                'description' => 'Data input tidak valid.',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            '$ref' => '#/components/schemas/ValidationErrorResponse',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'components' => [
                'schemas' => [
                    'SyncRequest' => [
                        'type' => 'object',
                        'properties' => [
                            'mahasiswa_api_url' => [
                                'type' => 'string',
                                'format' => 'uri',
                                'description' => 'URL root API Mahasiswa atau endpoint lengkap /api/mahasiswa. Boleh dikosongkan untuk memakai konfigurasi .env.',
                                'example' => 'https://mahasiswa-api-psi.vercel.app',
                            ],
                            'verify_ssl' => [
                                'type' => 'boolean',
                                'description' => 'Aktifkan validasi SSL saat mengambil API Mahasiswa. Untuk Windows lokal yang bermasalah sertifikat, bisa diisi false.',
                                'example' => false,
                            ],
                        ],
                    ],
                    'UpdateFinanceRequest' => [
                        'type' => 'object',
                        'properties' => [
                            'nilai_ukt' => [
                                'type' => 'integer',
                                'minimum' => 0,
                                'example' => 2809000,
                            ],
                            'status_tagihan' => [
                                'type' => 'string',
                                'enum' => ['Belum Lunas', 'Lunas', 'Ditangguhkan'],
                                'example' => 'Lunas',
                            ],
                            'riwayat_pembayaran' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'tanggal' => [
                                            'type' => 'string',
                                            'format' => 'date',
                                            'example' => '2026-05-23',
                                        ],
                                        'jumlah' => [
                                            'type' => 'integer',
                                            'example' => 2809000,
                                        ],
                                        'metode' => [
                                            'type' => 'string',
                                            'example' => 'Transfer Bank',
                                        ],
                                    ],
                                ],
                                'example' => [
                                    [
                                        'tanggal' => '2026-05-23',
                                        'jumlah' => 2809000,
                                        'metode' => 'Transfer Bank',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'FinanceStudent' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => ['type' => 'integer', 'example' => 1],
                            'external_id' => ['type' => 'string', 'example' => 'kiarra-001'],
                            'nama' => ['type' => 'string', 'example' => 'Kiarra Putri Mulya'],
                            'program_studi' => ['type' => 'string', 'example' => 'Sistem Informasi'],
                            'mata_kuliah' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                                'example' => ['Pemrograman Web', 'Basis Data'],
                            ],
                            'status_akademik' => ['type' => 'string', 'example' => 'Aktif'],
                            'nilai_ukt' => ['type' => 'integer', 'example' => 2809000],
                            'status_tagihan' => ['type' => 'string', 'example' => 'Belum Lunas'],
                            'riwayat_pembayaran' => [
                                'type' => 'array',
                                'items' => ['type' => 'object'],
                                'example' => [],
                            ],
                            'last_synced_at' => ['type' => 'string', 'format' => 'date-time'],
                            'raw_payload' => ['type' => 'object'],
                            'created_at' => ['type' => 'string', 'format' => 'date-time'],
                            'updated_at' => ['type' => 'string', 'format' => 'date-time'],
                        ],
                    ],
                    'FinanceStudentResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['$ref' => '#/components/schemas/FinanceStudent'],
                        ],
                    ],
                    'FinanceStudentUpdateResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'message' => ['type' => 'string', 'example' => 'Data keuangan mahasiswa berhasil diperbarui.'],
                            'data' => ['$ref' => '#/components/schemas/FinanceStudent'],
                        ],
                    ],
                    'FinanceStudentListResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => [
                                'type' => 'array',
                                'items' => ['$ref' => '#/components/schemas/FinanceStudent'],
                            ],
                        ],
                    ],
                    'SyncResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'message' => ['type' => 'string', 'example' => 'Sinkronisasi data mahasiswa berhasil.'],
                            'meta' => [
                                'type' => 'object',
                                'properties' => [
                                    'total' => ['type' => 'integer', 'example' => 1],
                                    'created' => ['type' => 'integer', 'example' => 1],
                                    'updated' => ['type' => 'integer', 'example' => 0],
                                ],
                            ],
                            'data' => [
                                'type' => 'array',
                                'items' => ['$ref' => '#/components/schemas/FinanceStudent'],
                            ],
                        ],
                    ],
                    'ErrorResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => false],
                            'message' => ['type' => 'string', 'example' => 'Data mahasiswa keuangan tidak ditemukan.'],
                            'error' => ['type' => 'string', 'example' => 'Detail error'],
                        ],
                    ],
                    'ValidationErrorResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'message' => ['type' => 'string', 'example' => 'The selected status tagihan is invalid.'],
                            'errors' => [
                                'type' => 'object',
                                'example' => [
                                    'status_tagihan' => [
                                        'The selected status tagihan is invalid.',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
