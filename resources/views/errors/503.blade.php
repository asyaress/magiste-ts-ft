@extends('errors.layout')
@section('code', '503')
@section('title', 'Sedang dalam perbaikan')
@section('message', 'Website sedang diperbarui dan akan kembali sebentar lagi. Terima kasih atas kesabarannya.')
@section('buttons')
    <a class="btn btn-p" href="javascript:location.reload()">Coba lagi</a>
@endsection
