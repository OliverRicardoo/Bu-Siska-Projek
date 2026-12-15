@extends('layouts.app')

@section('title', 'Edit Analisis — ' . $analysis->common_name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('analyses.show', $analysis) }}" class="text-xs font-semibold text-[#2D6A4F] hover:underline">&larr; Kembali ke Dossier</a>
        <h1 class="mt-2 font-editorial text-3xl font-bold text-[#1B4332]">Perbarui Analisis: {{ $analysis->common_name }}</h1>
        <p class="mt-1 text-sm text-[#5C6B61]">Sesuaikan data harga, tren pencarian, atau unggah bukti terbaru.</p>
    </div>

    <form method="POST" action="{{ route('analyses.update', $analysis) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('analyses._form')
    </form>
@endsection
