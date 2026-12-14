<?php

namespace Tests\Feature;

use App\Models\ClassExamModel;
use App\Models\ScraperApiKey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ExamImportApiTest extends TestCase
{
    use RefreshDatabase;

    private const API_KEY = 'exam_live_test_key';

    public function test_valid_exam_file_returns_a_preview_without_persisting_records(): void
    {
        $this->createApiKey(self::API_KEY);

        $response = $this->withHeaders($this->headers(self::API_KEY))
            ->post('/api/v1/exams/import/preview', [
                'file' => $this->templateUpload(),
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.exam_count', 1)
            ->assertJsonPath('data.question_count', 2)
            ->assertJsonPath('data.exams.0.title', 'Contoh Exam Pengetahuan Umum');

        $this->assertNotEmpty($response->json('data.preview_token'));
        $this->assertNull($response->json('data.exams.0.class_id'));
        $this->assertDatabaseCount('class_exams', 0);
    }

    public function test_exam_file_is_persisted_only_after_confirmation_with_the_same_api_key(): void
    {
        $this->createApiKey(self::API_KEY);
        $preview = $this->withHeaders($this->headers(self::API_KEY))
            ->post('/api/v1/exams/import/preview', [
                'file' => $this->templateUpload(),
            ])
            ->assertOk();

        $response = $this->withHeaders($this->headers(self::API_KEY))
            ->postJson('/api/v1/exams/import/confirm', [
                'preview_token' => $preview->json('data.preview_token'),
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.exam_count', 1)
            ->assertJsonPath('data.question_count', 2);

        $this->assertDatabaseCount('class_exams', 1);
        $this->assertCount(2, ClassExamModel::query()->sole()->questions);
    }

    public function test_exam_import_preview_requires_an_exam_scoped_api_key(): void
    {
        $response = $this->post('/api/v1/exams/import/preview', [
            'file' => $this->templateUpload(),
        ], ['Accept' => 'application/json']);

        $response->assertUnauthorized();
        $this->assertDatabaseCount('class_exams', 0);
    }

    public function test_preview_cannot_be_confirmed_with_a_different_api_key(): void
    {
        $this->createApiKey(self::API_KEY);
        $this->createApiKey('exam_live_other_key');

        $preview = $this->withHeaders($this->headers(self::API_KEY))
            ->post('/api/v1/exams/import/preview', [
                'file' => $this->templateUpload(),
            ])
            ->assertOk();

        $this->withHeaders($this->headers('exam_live_other_key'))
            ->postJson('/api/v1/exams/import/confirm', [
                'preview_token' => $preview->json('data.preview_token'),
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('class_exams', 0);
    }

    private function createApiKey(string $plainTextKey): void
    {
        ScraperApiKey::create([
            'name' => 'Exam import test',
            'scope' => 'exams',
            'key_hash' => hash('sha256', $plainTextKey),
            'key_prefix' => substr($plainTextKey, 0, 12),
            'is_active' => true,
        ]);
    }

    private function headers(string $apiKey): array
    {
        return [
            'Accept' => 'application/json',
            'X-Scraper-Api-Key' => $apiKey,
        ];
    }

    private function templateUpload(): UploadedFile
    {
        $path = public_path('download/template_import_exam.xlsx');

        return new UploadedFile(
            $path,
            'template_import_exam.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );
    }
}
