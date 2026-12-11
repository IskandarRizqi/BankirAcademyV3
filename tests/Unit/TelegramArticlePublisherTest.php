<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Services\TelegramArticlePublisher;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramArticlePublisherTest extends TestCase
{
    public function test_published_article_is_sent_to_configured_telegram_group(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.article_chat_id' => '-1001234567890',
            'app.url' => 'https://bankiracademy.co.id',
        ]);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token/sendMessage' => Http::response([
                'ok' => true,
            ], 200),
        ]);

        $article = new Article([
            'title' => 'Judul <artikel>',
            'keyword' => 'edukasi bank',
            'slug' => 'judul-artikel',
        ]);

        app(TelegramArticlePublisher::class)->sendPublishedArticle($article);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://api.telegram.org/bottest-bot-token/sendMessage'
                && $request->data()['chat_id'] === '-1001234567890'
                && ! array_key_exists('parse_mode', $request->data())
                && str_contains($request->data()['text'], 'Judul <artikel>')
                && preg_match('~https?://\\S+/artikel/judul-artikel~', $request->data()['text']) === 1;
        });
    }

    public function test_notification_is_skipped_when_telegram_is_not_configured(): void
    {
        config([
            'services.telegram.bot_token' => null,
            'services.telegram.article_chat_id' => null,
        ]);

        Http::fake();

        app(TelegramArticlePublisher::class)->sendPublishedArticle(new Article([
            'title' => 'Artikel',
            'keyword' => 'edukasi',
            'slug' => 'artikel',
        ]));

        Http::assertNothingSent();
    }
}
