<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyArticleApiKey extends VerifyScraperApiKey
{
    public function handle(Request $request, Closure $next, string $scope = 'article'): Response
    {
        return parent::handle($request, $next, $scope);
    }
}
