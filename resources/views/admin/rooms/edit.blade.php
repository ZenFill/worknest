@extends('layouts.app')

@section('title', 'Ubah '.$room->name.' — WorkNest Admin')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('admin.rooms.index') }}" class="hover:text-[#0284C7]">Kelola Ruangan</a>
            <span>/</span>
            <span class="text-slate-600">Ubah {{ $room->name }}</span>
        </div>

        <div class="wn-card rounded-3xl p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-[#E2E8F0]">
                <h1 class="text-2xl font-extrabold text-[#1E293B]">Ubah Ruangan: {{ $room->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">Mengganti foto akan otomatis menghapus file foto sebelumnya dari penyimpanan.</p>
            </div>

            <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.rooms._form', ['room' => $room])
            </form>
        </div>
    </div>
@endsection
