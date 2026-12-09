@extends('layouts.app')

@section('title', 'Tambah Ruangan — WorkNest Admin')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('admin.rooms.index') }}" class="hover:text-[#0284C7]">Kelola Ruangan</a>
            <span>/</span>
            <span class="text-slate-600">Tambah Ruangan Baru</span>
        </div>

        <div class="wn-card rounded-3xl p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-[#E2E8F0]">
                <h1 class="text-2xl font-extrabold text-[#1E293B]">Tambah Ruangan Baru</h1>
                <p class="mt-1 text-sm text-slate-500">Unggah foto interior yang cerah serta lengkapi kapasitas, fasilitas, dan tarif per jam.</p>
            </div>

            <form method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.rooms._form')
            </form>
        </div>
    </div>
@endsection
