@extends('layouts.app')

@section('title', 'Cek IMT Anda')

@section('content')
  <!-- ============ SCREEN #1: Form Cek IMT ============ -->
  <div class="w-full max-w-md bg-white rounded-xl shadow-sm p-8">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-slate-800">Cek IMT Anda</h1>
      <a href="{{ route('imt.list') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
        Lihat data lain →
      </a>
    </div>

    <!-- Form -->
    <form action="{{ route('imt.hitung') }}" method="POST" class="space-y-4">
      @csrf

      <!-- Nomor HP -->
      <div>
        <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1.5">
          Nomor HP
        </label>
        <input
          type="tel"
          id="no_hp"
          name="no_hp"
          value="{{ old('no_hp') }}"
          placeholder="08xxxxxxxxxx"
          pattern="[0-9]{10,13}"
          required
          class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
        />
        @error('no_hp')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Nama -->
      <div>
        <label for="nama" class="block text-sm font-medium text-slate-700 mb-1.5">
          Nama
        </label>
        <input
          type="text"
          id="nama"
          name="nama"
          value="{{ old('nama') }}"
          required
          class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
        />
        @error('nama')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Tinggi Badan -->
      <div>
        <label for="tinggi_badan" class="block text-sm font-medium text-slate-700 mb-1.5">
          Tinggi Badan <span class="text-slate-400 font-normal">(cm)</span>
        </label>
        <input
          type="number"
          id="tinggi_badan"
          name="tinggi_badan"
          value="{{ old('tinggi_badan') }}"
          min="50" max="250" step="0.1"
          required
          class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
        />
        @error('tinggi_badan')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Berat Badan -->
      <div>
        <label for="berat_badan" class="block text-sm font-medium text-slate-700 mb-1.5">
          Berat Badan <span class="text-slate-400 font-normal">(kg)</span>
        </label>
        <input
          type="number"
          id="berat_badan"
          name="berat_badan"
          value="{{ old('berat_badan') }}"
          min="10" max="300" step="0.1"
          required
          class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
        />
        @error('berat_badan')
          <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Submit Button -->
      <div class="pt-2">
        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition"
        >
          Hitung
        </button>
      </div>
    </form>
  </div>
@endsection
