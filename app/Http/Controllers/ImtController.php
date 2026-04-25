<?php

namespace App\Http\Controllers;

use App\Models\Imt;
use Illuminate\Http\Request;

class ImtController extends Controller
{
    public function index()
    {
        return view('imt.form');
    }

    public function hitung(Request $request)
    {
        $data = $request->validate([
            'no_hp'        => ['required', 'numeric', 'digits_between:10,13'],
            'nama'         => ['required', 'string', 'max:100'],
            'tinggi_badan' => ['required', 'numeric', 'min:50', 'max:250'],
            'berat_badan'  => ['required', 'numeric', 'min:10', 'max:300'],
        ]);

        $existing = Imt::where('no_hp', $data['no_hp'])->first();

        if ($existing) {
            return redirect()
                ->route('imt.show', $existing->no_hp)
                ->with('exists', true);
        }

        $imt = Imt::create($data);

        return redirect()->route('imt.hasil', $imt->no_hp);
    }

    public function show(string $noHp)
    {
        $data = Imt::where('no_hp', $noHp)->firstOrFail();

        return view('imt.show', ['data' => $data]);
    }

    public function edit(string $noHp)
    {
        $data = Imt::where('no_hp', $noHp)->firstOrFail();

        return view('imt.edit', ['data' => $data]);
    }

    public function update(Request $request, string $noHp)
    {
        $data = $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'tinggi_badan' => ['required', 'numeric', 'min:50', 'max:250'],
            'berat_badan'  => ['required', 'numeric', 'min:10', 'max:300'],
        ]);

        $imt = Imt::where('no_hp', $noHp)->firstOrFail();
        $imt->update($data);

        return redirect()->route('imt.hasil', $imt->no_hp);
    }

    public function hasil(string $noHp)
    {
        $data = Imt::where('no_hp', $noHp)->firstOrFail();

        return view('imt.hasil', [
            'data'          => $data,
            'imt'           => $data->calculateImt(),
            'status'        => $data->status,
            'statusColor'   => $data->status_color,
            'statusMessage' => $data->status_message,
        ]);
    }

    public function list()
    {
        return view('imt.list', [
            'items' => Imt::latest()->get(),
        ]);
    }
}