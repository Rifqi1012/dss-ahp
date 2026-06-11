@extends('layouts.app')

@section('title', 'Hasil Penilaian Karyawan')
@section('header_title', 'Hasil Penilaian Saya')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4">Selamat datang, {{ auth()->user()->name }}!</h3>
    <p class="text-gray-600">Ini adalah halaman khusus karyawan untuk melihat hasil penilaian kinerja (KPI) Anda sendiri.</p>
</div>
@endsection
