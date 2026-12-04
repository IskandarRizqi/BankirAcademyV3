@extends('layouts.compact')

@section('title', 'Preview CV')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Preview CV</h4>
                        <p class="text-muted mb-0">{{ $fileName }}</p>
                    </div>
                    <a class="btn btn-primary btn-sm" href="{{ $downloadUrl }}">
                        <i class="bx bx-download me-1"></i> Unduh CV
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info mb-0">
                    Format {{ strtoupper(pathinfo($fileName, PATHINFO_EXTENSION)) }} tidak dapat ditampilkan langsung oleh
                    browser. Silakan unduh file untuk membukanya di aplikasi pengolah dokumen.
                </div>
            </div>
        </div>
    </div>
@endsection
