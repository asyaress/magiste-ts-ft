@extends('layouts.admin')
@php $exists = $faq->exists; @endphp
@section('title', $exists ? 'Edit Langkah' : 'Tambah Langkah')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.faqs.index') }}">Alur Pendaftaran</a>
    <span class="mx-1">/</span><b>{{ $exists ? $faq->question : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit langkah' : 'Tambah langkah' }}</h1>
                <p>Nomor langkah otomatis mengikuti urutan di daftar.</p>
            </div>
        </div>

        <div class="cardx" style="max-width:860px">
            <div class="cardx-b">
                <div class="form-group">
                    <label for="question">Judul langkah <span class="req">*</span> <span class="counter"></span></label>
                    <input type="text" id="question" name="question" class="form-control" maxlength="255" data-count required autofocus value="{{ old('question', $faq->question) }}" placeholder="mis. Lakukan pembayaran biaya pendaftaran">
                </div>
                <div class="form-group">
                    <label>Penjelasan</label>
                    <div data-rte>
                        <textarea name="answer" rows="8" placeholder="Tulis penjelasan langkah. Gunakan tombol daftar poin untuk persyaratan.">{{ old('answer', $faq->answer) }}</textarea>
                    </div>
                    <div class="help">Teks yang ditempel (paste) otomatis dibersihkan dari format bawaan Word/website.</div>
                </div>
                @include('admin.partials.status', ['name' => 'is_active', 'value' => $faq->is_active])
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.faqs.index'), 'exists' => $exists])
    </form>
@endsection
