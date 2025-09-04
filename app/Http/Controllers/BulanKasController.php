<?php

namespace App\Http\Controllers;

use App\Models\BulanKas;
use App\Http\Requests\BulanKasRequest;

class BulanKasController extends Controller
{
    public function index()
    {
        $data = BulanKas::orderByDesc('bulan')->paginate(12);
        return view('bulan_kas.index', compact('data'));
    }

    public function create()
    {
        return view('bulan_kas.create');
    }

    public function store(BulanKasRequest $request)
    {
        BulanKas::create($request->validated());
        return redirect()->route('bulan-kas.index')->with('success','Target kas bulanan ditambahkan.');
    }

    public function edit(BulanKas $bulan_ka) // resource param default 'bulan_ka'
    {
        $bulanKas = $bulan_ka;
        return view('bulan_kas.edit', compact('bulanKas'));
    }

    public function update(BulanKasRequest $request, BulanKas $bulan_ka)
    {
        $bulan_ka->update($request->validated());
        return redirect()->route('bulan-kas.index')->with('success','Target kas diperbarui.');
    }

    public function destroy(BulanKas $bulan_ka)
    {
        $bulan_ka->delete();
        return redirect()->route('bulan-kas.index')->with('success','Target kas dihapus.');
    }
}
