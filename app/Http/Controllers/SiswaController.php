<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Http\Requests\SiswaRequest;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $gender = $request->input('gender');

        $data = Siswa::when($q, fn($s) => $s->where(function($x) use ($q){
                        $x->where('nama','like',"%$q%")
                          ->orWhere('nis','like',"%$q%");
                    }))
                    ->when($gender, fn($s) => $s->where('jenis_kelamin',$gender))
                    ->orderBy('nama')
                    ->paginate(10)
                    ->withQueryString();

        return view('siswas.index', compact('data','q','gender'));
    }

    public function create()
    {
        return view('siswas.create');
    }

    public function store(SiswaRequest $request)
    {
        Siswa::create($request->validated());
        return redirect()->route('siswas.index')->with('success','Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswas.edit', compact('siswa'));
    }

    public function update(SiswaRequest $request, Siswa $siswa)
    {
        $siswa->update($request->validated());
        return redirect()->route('siswas.index')->with('success','Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswas.index')->with('success','Siswa berhasil dihapus.');
    }
}
