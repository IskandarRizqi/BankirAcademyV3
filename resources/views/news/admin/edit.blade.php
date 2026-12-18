@extends('layouts.compact')

@section('title', 'Edit ' . $contentLabel)

@section('content')
    <div class="news-admin-page">
        <div class="news-admin-heading"><div><span class="news-admin-kicker">Pusat informasi</span><h1>Edit {{ $contentLabel }}</h1><p>Perbarui isi {{ strtolower($contentLabel) }} tanpa kehilangan URL yang sudah dibagikan.</p></div><a href="{{ route($adminRoutePrefix . '.index') }}" class="btn btn-light"><i class="fas fa-arrow-left mr-1"></i> Kembali</a></div>
        @include('news.admin._form', ['action' => route($adminRoutePrefix . '.update', $news), 'method' => 'PUT', 'news' => $news, 'submitLabel' => 'Simpan Perubahan', 'category' => $category, 'contentLabel' => $contentLabel])
    </div>
@endsection
