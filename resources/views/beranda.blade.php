@extends('layouts.publik')

@section('judul', 'Cherry Pet Clinic Karang Kobar | One Stop Pet Care')

@section('isi')
    @include('landing.hero')
    @include('landing.statistik')
    @include('landing.caradaftar')
    @include('landing.layanan')
    @include('landing.jadwal')
    @include('landing.kontrolulang')
    @include('landing.kontak')
    @include('landing.testimoni')
@endsection