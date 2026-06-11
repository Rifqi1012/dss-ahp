@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')
@section('header_title', 'Halaman Tidak Ditemukan')

@section('content')
<x-empty-state 
    title="Halaman Tidak Ditemukan (404)" 
    message="Maaf, halaman yang Anda cari tidak ada, sudah dipindahkan, atau Anda salah memasukkan URL." 
    actionUrl="{{ url()->previous() !== url()->current() ? url()->previous() : '/home' }}" 
    actionLabel="Kembali ke Sebelumnya"
>
    <x-slot name="icon">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
        </svg>
    </x-slot>
</x-empty-state>
@endsection
