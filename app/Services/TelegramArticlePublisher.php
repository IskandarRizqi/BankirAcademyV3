<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramArticlePublisher
{
    public function sendPublishedArticle(Article $article): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.article_chat_id');

        if (! filled($token) || ! filled($chatId)) {
            Log::warning('Notifikasi artikel Telegram dilewati karena konfigurasi bot belum lengkap.', [
                'article_id' => $article->id,
            ]);

            return;
        }

        $articleUrl = route('frontend.articles.show', ['slug' => $article->slug]);
        $message = implode("\n", [
            '📰 Artikel baru dipublikasikan',
            '',
            $article->title,
            'Keyword: '.$article->keyword,
            '',
            'Baca artikel:',
            $articleUrl,
        ]);

        try {
            $response = Http::timeout(5)
                ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'disable_web_page_preview' => false,
                ]);

            if (! $response->successful() || ! $response->json('ok')) {
                Log::error('Telegram gagal mengirim notifikasi artikel.', [
                    'article_id' => $article->id,
                    'status' => $response->status(),
                ]);
            }
        } catch (\Throwable $exception) {
            Log::error('Pengiriman notifikasi artikel Telegram gagal.', [
                'article_id' => $article->id,
                'exception_class' => get_class($exception),
            ]);
        }
    }
}
