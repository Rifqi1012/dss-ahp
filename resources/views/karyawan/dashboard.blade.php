@extends('layouts.app')

@section('title', 'Dashboard Karyawan')
@section('header_title', 'Dashboard Karyawan')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4">Selamat datang, {{ auth()->user()->name }}!</h3>
    <p class="text-gray-600">Ini adalah halaman dashboard Karyawan. Anda dapat melihat hasil penilaian Anda melalui menu "Hasil Penilaian Saya".</p>
    
    <div class="mt-6">
        <a href="{{ route('assessment.my-results') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
            Lihat Hasil Penilaian
        </a>
    </div>
</div>
@endsection
