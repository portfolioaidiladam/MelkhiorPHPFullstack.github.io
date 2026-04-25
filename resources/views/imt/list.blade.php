@extends('layouts.app')

@section('title', 'Daftar Data IMT')

@section('content')
  <!-- ============ SCREEN #3: IMT List ============ -->
  <div class="w-full max-w-4xl bg-white rounded-xl shadow-sm p-8">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-slate-800">Daftar Data IMT</h1>
      <a href="{{ route('imt.form') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
        + Tambah data baru
      </a>
    </div>

    @if ($items->isEmpty())
      <div class="text-center py-12 bg-slate-50 rounded-lg">
        <p class="text-sm text-slate-500">Belum ada data tersimpan.</p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-slate-200 text-left">
              <th class="py-3 px-3 font-semibold text-slate-600">No. HP</th>
              <th class="py-3 px-3 font-semibold text-slate-600">Nama</th>
              <th class="py-3 px-3 font-semibold text-slate-600 text-right">Tinggi</th>
              <th class="py-3 px-3 font-semibold text-slate-600 text-right">Berat</th>
              <th class="py-3 px-3 font-semibold text-slate-600 text-right">IMT</th>
              <th class="py-3 px-3 font-semibold text-slate-600">Status</th>
              <th class="py-3 px-3 font-semibold text-slate-600 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($items as $item)
              <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-3 px-3 font-medium text-slate-800">{{ $item->no_hp }}</td>
                <td class="py-3 px-3 text-slate-700">{{ $item->nama }}</td>
                <td class="py-3 px-3 text-slate-700 text-right">{{ +$item->tinggi_badan }} cm</td>
                <td class="py-3 px-3 text-slate-700 text-right">{{ +$item->berat_badan }} kg</td>
                <td class="py-3 px-3 text-slate-800 font-semibold text-right">{{ number_format($item->calculateImt(), 1) }}</td>
                <td class="py-3 px-3">
                  <span class="inline-block bg-{{ $item->status_color }}-100 text-{{ $item->status_color }}-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                    {{ $item->status }}
                  </span>
                </td>
                <td class="py-3 px-3 text-right">
                  <a href="{{ route('imt.show', $item->no_hp) }}" class="text-blue-600 hover:text-blue-700 hover:underline font-medium">Detail</a>
                  <span class="text-slate-300 mx-1">|</span>
                  <a href="{{ route('imt.edit', $item->no_hp) }}" class="text-blue-600 hover:text-blue-700 hover:underline font-medium">Edit</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <!-- Back -->
    <div class="mt-6">
      <a href="{{ route('imt.form') }}" class="inline-block bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 px-4 rounded-lg transition">
        Kembali
      </a>
    </div>
  </div>
@endsection