<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScraperApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScraperApiKeyController extends Controller
{
    private const SCOPES = ['loker', 'article', 'classes', 'exams'];

    public function index(string $scope = 'loker')
    {
        $this->ensureScope($scope);

        $apiKeys = ScraperApiKey::where('scope', $scope)->latest()->paginate(10);

        if (in_array($scope, ['article', 'classes', 'exams'], true)) {
            return view('docs.api-key-manager', compact('apiKeys', 'scope'));
        }

        return view('docs.api-loker', compact('apiKeys'));
    }

    public function store(Request $request, string $scope = 'loker')
    {
        $this->ensureScope($scope);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Generate plain text key (hanya ditampilkan 1x saat sukses)
        $prefix = match ($scope) {
            'article' => 'article_live_',
            'classes' => 'class_live_',
            'exams' => 'exam_live_',
            default => 'scr_live_',
        };
        $plainTextKey = $prefix . Str::random(32);

        // Hash SHA-256 untuk disimpan ke Database
        $keyHash = hash('sha256', $plainTextKey);
        $keyPrefix = substr($plainTextKey, 0, 12) . '...';

        ScraperApiKey::create([
            'name'       => $request->name,
            'scope'      => $scope,
            'key_hash'   => $keyHash,
            'key_prefix' => $keyPrefix,
            'is_active'  => true,
        ]);

        // Kirim plainTextKey lewat flash session agar bisa dicopy admin
        return redirect()->back()->with([
            'success' => 'API Key berhasil dibuat!',
            'new_api_key' => $plainTextKey
        ]);
    }

    public function toggleStatus(ScraperApiKey $apiKey, string $scope = 'loker')
    {
        $this->ensureKeyScope($apiKey, $scope);

        $apiKey->update([
            'is_active' => !$apiKey->is_active
        ]);

        $status = $apiKey->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "API Key '{$apiKey->name}' berhasil {$status}.");
    }

    public function destroy(ScraperApiKey $apiKey, string $scope = 'loker')
    {
        $this->ensureKeyScope($apiKey, $scope);

        $apiKey->delete();
        return redirect()->back()->with('success', 'API Key berhasil dihapus.');
    }

    private function ensureScope(string $scope): void
    {
        abort_unless(in_array($scope, self::SCOPES, true), 404);
    }

    private function ensureKeyScope(ScraperApiKey $apiKey, string $scope): void
    {
        $this->ensureScope($scope);
        abort_unless($apiKey->scope === $scope, 404);
    }
}
