@extends('layouts.app')

@section('title', '403 - Akses Ditolak')
@section('header_title', 'Akses Ditolak')

@section('content')
<x-empty-state 
    title="Akses Ditolak (403)" 
    message="{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk melihat atau memodifikasi sumber daya ini.' }}" 
    actionUrl="{{ url()->previous() !== url()->current() ? url()->previous() : '/home' }}" 
    actionLabel="Kembali ke Sebelumnya"
>
    <x-slot name="icon">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
        </svg>
    </x-slot>
</x-empty-state>
@endsection
