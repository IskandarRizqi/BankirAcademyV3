@extends('layouts.compact')

@section('title', 'Tulis ' . $contentLabel)

@section('content')
    <div class="news-admin-page">
        <div class="news-admin-heading"><div><span class="news-admin-kicker">Pusat informasi</span><h1>Tulis {{ $contentLabel }}</h1><p>Lengkapi konten, banner, dan metadata agar {{ strtolower($contentLabel) }} siap ditemukan di mesin pencari.</p></div><a href="{{ route($adminRoutePrefix . '.index') }}" class="btn btn-light"><i class="fas fa-arrow-left mr-1"></i> Kembali</a></div>
        @include('news.admin._form', ['action' => route($adminRoutePrefix . '.store'), 'method' => 'POST', 'news' => null, 'submitLabel' => 'Simpan ' . $contentLabel, 'category' => $category, 'contentLabel' => $contentLabel])
    </div>
@endsection
