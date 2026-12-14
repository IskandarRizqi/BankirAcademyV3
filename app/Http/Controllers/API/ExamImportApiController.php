<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Imports\ExamImport;
use App\Services\ClassExamImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ExamImportApiController extends Controller
{
    private const PREVIEW_TTL_MINUTES = 15;

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:xlsx,xls,csv'],
        ]);

        $import = new ExamImport;

        try {
            Excel::import($import, $validated['file']);
        } catch (Throwable $exception) {
            Log::warning('API exam import file could not be parsed.', [
                'exception_class' => get_class($exception),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'File tidak dapat dibaca. Gunakan template import Exam dari admin.',
            ], 422);
        }

        if ($import->hasErrors()) {
            return response()->json([
                'success' => false,
                'message' => 'File memiliki kesalahan dan belum disimpan.',
                'errors' => array_slice($import->errors(), 0, 20),
                'total_errors' => count($import->errors()),
            ], 422);
        }

        $exams = $import->exams();
        if ($exams === []) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak memiliki data soal.',
            ], 422);
        }

        $previewToken = (string) Str::uuid();
        Cache::put($this->pendingKey($previewToken), [
            'api_key_hash' => hash('sha256', (string) $request->header('X-Scraper-Api-Key')),
            'exams' => $exams,
            'question_count' => $import->questionCount(),
        ], now()->addMinutes(self::PREVIEW_TTL_MINUTES));

        return response()->json([
            'success' => true,
            'message' => 'Preview berhasil dibuat. Belum ada data yang disimpan.',
            'data' => [
                'preview_token' => $previewToken,
                'expires_in_minutes' => self::PREVIEW_TTL_MINUTES,
                'exam_count' => count($exams),
                'question_count' => $import->questionCount(),
                'exams' => $exams,
            ],
        ]);
    }

    public function confirm(Request $request, ClassExamImportService $examImportService): JsonResponse
    {
        $validated = $request->validate([
            'preview_token' => ['required', 'uuid'],
        ]);

        $previewToken = $validated['preview_token'];
        $pendingKey = $this->pendingKey($previewToken);
        $pending = Cache::get($pendingKey);
        $apiKeyHash = hash('sha256', (string) $request->header('X-Scraper-Api-Key'));

        if (! is_array($pending)
            || ! hash_equals((string) ($pending['api_key_hash'] ?? ''), $apiKeyHash)) {
            return response()->json([
                'success' => false,
                'message' => 'Preview tidak ditemukan, kedaluwarsa, atau bukan milik API key ini.',
            ], 404);
        }

        $processingKey = 'api:exam-import:processing:'.$previewToken;
        if (! Cache::add($processingKey, true, now()->addMinutes(5))) {
            return response()->json([
                'success' => false,
                'message' => 'Import sedang diproses.',
            ], 409);
        }

        try {
            $pending = Cache::get($pendingKey);
            if (! is_array($pending)
                || ! hash_equals((string) ($pending['api_key_hash'] ?? ''), $apiKeyHash)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Preview tidak ditemukan atau sudah kedaluwarsa.',
                ], 404);
            }

            $examImportService->persist($pending['exams']);
            Cache::forget($pendingKey);

            return response()->json([
                'success' => true,
                'message' => 'Import exam berhasil.',
                'data' => [
                    'exam_count' => count($pending['exams']),
                    'question_count' => (int) $pending['question_count'],
                ],
            ]);
        } catch (Throwable $exception) {
            Log::error('API exam import persistence failed.', [
                'preview_token' => $previewToken,
                'exception_class' => get_class($exception),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Import gagal disimpan. Preview masih dapat dicoba kembali.',
            ], 500);
        } finally {
            Cache::forget($processingKey);
        }
    }

    private function pendingKey(string $previewToken): string
    {
        return 'api:exam-import:pending:'.$previewToken;
    }
}
