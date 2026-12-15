@extends('layouts.app')

@section('title', 'Lab Analisis Baru — FloraMetrics')

@section('content')
    <div class="mb-6">
        <a href="{{ route('analyses.index') }}" class="text-xs font-semibold text-[#2D6A4F] hover:underline">&larr; Kembali ke Katalog</a>
        <h1 class="mt-2 font-editorial text-3xl font-bold text-[#1B4332]">Lab Input Analisis Spesimen</h1>
        <p class="mt-1 text-sm text-[#5C6B61]">Isi data botani dan metrik pasar. Simulator di sebelah kanan akan menghitung Viability Score secara otomatis.</p>
    </div>

    <form method="POST" action="{{ route('analyses.store') }}" enctype="multipart/form-data">
        @csrf
        @include('analyses._form')
    </form>
@endsection
