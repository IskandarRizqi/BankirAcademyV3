@php
    $scopeLabel = ['classes' => 'Kelas', 'exams' => 'Exam', 'article' => 'Artikel'][$scope] ?? 'Artikel';
    $keyRoutePrefix = match ($scope) {
        'classes' => 'class-api-keys',
        'exams' => 'exam-api-keys',
        default => 'article-api-keys',
    };
    $documentationUrl = match ($scope) {
        'classes' => '/docs/api/classes',
        'exams' => '/docs/api/exams',
        default => '/docs/api/article',
    };
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Key {{ $scopeLabel }} - Bankir Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto max-w-5xl space-y-8 px-6 py-10 md:px-10">
        <header class="border-b border-slate-200 pb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-cyan-700">Admin Panel</p>
                    <h1 class="mt-2 text-3xl font-black text-slate-950">API Key {{ $scopeLabel }}</h1>
                    <p class="mt-2 text-sm text-slate-600">Key ini hanya berlaku untuk endpoint {{ $scopeLabel }}.</p>
                </div>
                <a href="{{ url($documentationUrl) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Dokumentasi {{ $scopeLabel }}
                </a>
            </div>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success') && !session('new_api_key'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('new_api_key'))
            <section class="space-y-3 rounded-xl border-2 border-amber-300 bg-amber-50 p-5">
                <h2 class="font-bold text-amber-900">API Key {{ $scopeLabel }} berhasil dibuat</h2>
                <p class="text-xs text-amber-800">Salin key ini sekarang. Demi keamanan, key hanya ditampilkan satu kali.</p>
                <code class="block break-all rounded-lg bg-slate-900 p-4 text-sm text-green-400">{{ session('new_api_key') }}</code>
            </section>
        @endif

        <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Generate API Key {{ $scopeLabel }}</h2>
            <form action="{{ route($keyRoutePrefix.'.store') }}" method="POST" class="flex flex-col gap-3 sm:flex-row">
                @csrf
                <input type="text" name="name" placeholder="Nama integrasi / workflow" required
                    class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500">
                <button type="submit" class="rounded-lg bg-cyan-600 px-5 py-2 text-sm font-semibold text-white hover:bg-cyan-700">
                    Generate API Key
                </button>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-6 py-4">
                <h2 class="text-sm font-bold text-slate-800">Daftar API Key {{ $scopeLabel }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Prefix</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Terakhir digunakan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($apiKeys as $key)
                            <tr>
                                <td class="p-4 font-bold">{{ $key->name }}</td>
                                <td class="p-4 font-mono text-slate-600">{{ $key->key_prefix }}</td>
                                <td class="p-4">
                                    @if ($key->is_active)
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 font-bold text-emerald-800">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-2 py-1 font-bold text-slate-600">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="p-4 text-slate-500">{{ $key->last_used_at ? $key->last_used_at->diffForHumans() : 'Belum pernah' }}</td>
                                <td class="space-x-2 p-4 text-right">
                                    <form action="{{ route($keyRoutePrefix.'.toggle', $key->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-amber-300 px-2.5 py-1 font-semibold text-amber-700">
                                            {{ $key->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route($keyRoutePrefix.'.destroy', $key->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus API key ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 px-2.5 py-1 font-semibold text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400">Belum ada API key {{ strtolower($scopeLabel) }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if (method_exists($apiKeys, 'links'))
                <div class="border-t border-slate-100 p-4">{{ $apiKeys->links() }}</div>
            @endif
        </section>
    </main>
</body>

</html>
