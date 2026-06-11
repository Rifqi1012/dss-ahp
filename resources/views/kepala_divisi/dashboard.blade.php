@extends('layouts.app')

@section('title', 'Dashboard Kepala Divisi')
@section('header_title', 'Dashboard Kepala Divisi')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4">Selamat datang, {{ auth()->user()->name }}!</h3>
    <p class="text-gray-600">Ini adalah halaman dashboard Kepala Divisi. Anda memiliki akses untuk menilai karyawan dalam divisi Anda.</p>
</div>
@endsection
