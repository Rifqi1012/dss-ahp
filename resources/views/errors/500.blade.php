@extends('layouts.app')

@section('title', '500 - Kesalahan Server')
@section('header_title', 'Terjadi Kesalahan')

@section('content')
<x-empty-state 
    title="Kesalahan Server Internal (500)" 
    message="Maaf, terjadi kesalahan pada server kami saat memproses permintaan Anda. Tim teknis kami telah diberitahu. Silakan coba beberapa saat lagi." 
    actionUrl="{{ url()->previous() !== url()->current() ? url()->previous() : '/home' }}" 
    actionLabel="Kembali ke Sebelumnya"
>
    <x-slot name="icon">
        <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
    </x-slot>
</x-empty-state>
@endsection
