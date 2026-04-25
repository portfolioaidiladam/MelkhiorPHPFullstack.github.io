@extends('layouts.app')

@section('title', 'Data IMT')

@section('content')
  <!-- ============ SCREEN #1.3: Data IMT (read-only) ============ -->
  <div class="w-full max-w-md bg-white rounded-xl shadow-sm p-8">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-slate-800">Data IMT</h1>
      <a href="{{ route('imt.list') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
        Lihat data lain →
      </a>
    </div>

    <!-- Data Detail -->
    <div class="space-y-2.5 mb-6 bg-slate-50 rounded-lg p-4">
      <div class="flex justify-between text-sm">
        <span class="text-slate-500">Nomor HP</span>
        <span class="font-medium text-slate-800">{{ $data->no_hp }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-500">Nama</span>
        <span class="font-medium text-slate-800">{{ $data->nama }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-500">Tinggi Badan</span>
        <span class="font-medium text-slate-800">{{ +$data->tinggi_badan }} cm</span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-500">Berat Badan</span>
        <span class="font-medium text-slate-800">{{ +$data->berat_badan }} kg</span>
      </div>
    </div>

    <!-- Actions -->
    <div class="flex gap-2">
      <a href="{{ route('imt.hasil', $data->no_hp) }}" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-lg transition">
        Lihat Hasil
      </a>
      <a href="{{ route('imt.edit', $data->no_hp) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition">
        Edit
      </a>
    </div>
  </div>

  <!-- ============ MODAL: Nomor HP sudah terdaftar ============ -->
  @if (session('exists'))
    <div id="existsModal" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
      <div class="w-full max-w-sm bg-white rounded-xl shadow-lg p-6">
        <div class="text-center">
          <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-amber-100 flex items-center justify-center">
            <span class="text-amber-600 text-2xl font-bold">!</span>
          </div>
          <h2 class="text-lg font-bold text-slate-800 mb-1">Nomor HP Sudah Terdaftar</h2>
          <p class="text-sm text-slate-500 mb-5">Data dengan nomor HP <span class="font-medium text-slate-700">{{ $data->no_hp }}</span> sudah ada. Anda bisa melihat atau mengubah data yang tersimpan.</p>
          <button type="button" onclick="document.getElementById('existsModal').remove()" class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition">
            OK
          </button>
        </div>
      </div>
    </div>
  @endif
@endsection