@extends('errors.layout')
@section('code', '419')
@section('title', 'Sesi sudah berakhir')
@section('message', 'Halaman terlalu lama dibiarkan terbuka sehingga sesinya kedaluwarsa. Muat ulang halaman lalu coba lagi.')
@section('buttons')
    <a class="btn btn-p" href="javascript:location.reload()">Muat ulang</a>
    <a class="btn btn-g" href="{{ url('/') }}">Ke Beranda</a>
@endsection
