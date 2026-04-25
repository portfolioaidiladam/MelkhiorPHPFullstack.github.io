@extends('layouts.app')

@section('title', 'Hasil Perhitungan IMT')

@section('content')
  @php
    $c = $statusColor;
    $markerLeft = min(($imt / 30) * 100, 98);
  @endphp

  <!-- ============ SCREEN #4: Hasil Perhitungan IMT ============ -->
  <div class="w-full max-w-lg bg-white rounded-xl shadow-sm p-8">

    <!-- Header -->
    <div class="text-center mb-6">
      <h1 class="text-xl font-bold text-slate-800">Hasil Penghitungan IMT</h1>
      <p class="text-sm text-slate-500 mt-1">{{ $data->no_hp }}</p>
    </div>

    <!-- Big IMT Score Card -->
    <div class="bg-gradient-to-br from-{{ $c }}-50 to-{{ $c }}-100 border border-{{ $c }}-200 rounded-xl p-6 text-center mb-6">
      <p class="text-xs font-medium text-{{ $c }}-700 uppercase tracking-wide mb-1">Skor IMT Anda</p>
      <p class="text-5xl font-extrabold text-{{ $c }}-700 mb-2">{{ number_format($imt, 1) }}</p>
      <span class="inline-block bg-{{ $c }}-600 text-white text-sm font-semibold px-3 py-1 rounded-full">
        {{ $status }}
      </span>
      <p class="text-sm text-{{ $c }}-800 mt-3">{{ $statusMessage }}</p>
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

    <!-- Classification Bar (VISUAL BONUS - bikin stand out) -->
    <div class="mb-6">
      <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-3">Klasifikasi IMT</p>

      <!-- Bar -->
      <div class="relative mb-2">
        <div class="flex h-3 rounded-full overflow-hidden">
          <div class="bg-indigo-400 flex-[17]" title="Sangat Kurus"></div>
          <div class="bg-sky-400 flex-[1.5]" title="Kurus"></div>
          <div class="bg-emerald-500 flex-[6.5]" title="Normal"></div>
          <div class="bg-amber-400 flex-[2]" title="Gemuk"></div>
          <div class="bg-red-500 flex-[3]" title="Obesitas"></div>
        </div>
        <!-- Marker posisi user -->
        <div class="absolute top-0 -mt-1 transform -translate-x-1/2" style="left: {{ $markerLeft }}%;">
          <div class="w-5 h-5 bg-white border-4 border-{{ $c }}-600 rounded-full shadow-md"></div>
        </div>
      </div>

      <!-- Scale labels -->
      <div class="flex justify-between text-[10px] text-slate-400 font-medium px-1">
        <span>0</span>
        <span>17</span>
        <span>18.5</span>
        <span>25</span>
        <span>27</span>
        <span>30+</span>
      </div>

      <!-- Legend -->
      <div class="grid grid-cols-2 gap-2 mt-4 text-xs">
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-sm bg-indigo-400"></span>
          <span class="text-slate-600">&lt;17 Sangat Kurus</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-sm bg-sky-400"></span>
          <span class="text-slate-600">17 – 18.5 Kurus</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-sm bg-emerald-500"></span>
          <span class="text-slate-600">18.5 – 25 Normal</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-sm bg-amber-400"></span>
          <span class="text-slate-600">25 – 27 Gemuk</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-sm bg-red-500"></span>
          <span class="text-slate-600">&gt;27 Obesitas</span>
        </div>
      </div>
    </div>

    <!-- Back Button -->
    <a href="{{ route('imt.form') }}" class="block w-full text-center bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 px-4 rounded-lg transition">
      Kembali
    </a>
  </div>
@endsection