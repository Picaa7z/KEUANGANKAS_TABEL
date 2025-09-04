<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Siswa;
use App\Http\Requests\KasRequest;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $siswa_id = $request->input('siswa_id');
        $from = $request->input('from');
        $to   = $request->input('to');

        $listSiswa = Siswa::orderBy('nama')->get();

        $data = Kas::with('siswa')
            ->when($siswa_id, fn($q) => $q->where('siswa_id',$siswa_id))
            ->when($from, fn($q) => $q->whereDate('tanggal','>=',$from))
            ->when($to,   fn($q) => $q->whereDate('tanggal','<=',$to))
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        $total = (clone $data->getCollection())->sum('jumlah'); // total di halaman ini

        $total_all = Kas::when($siswa_id, fn($q) => $q->where('siswa_id',$siswa_id))
                        ->when($from, fn($q) => $q->whereDate('tanggal','>=',$from))
                        ->when($to,   fn($q) => $q->whereDate('tanggal','<=',$to))
                        ->sum('jumlah');

        return view('kas.index', compact('data','listSiswa','siswa_id','from','to','total','total_all'));
    }

    public function create()
    {
        $listSiswa = Siswa::orderBy('nama')->get();
        return view('kas.create', compact('listSiswa'));
    }

    public function store(KasRequest $request)
    {
        Kas::create($request->validated());
        return redirect()->route('kas.index')->with('success','Pembayaran kas berhasil dicatat.');
    }

    public function edit(Kas $ka) // route-model param default 'ka' karena resource 'kas'
    {
        $kas = $ka;
        $listSiswa = Siswa::orderBy('nama')->get();
        return view('kas.edit', compact('kas','listSiswa'));
    }

    public function update(KasRequest $request, Kas $ka)
    {
        $ka->update($request->validated());
        return redirect()->route('kas.index')->with('success','Data kas berhasil diperbarui.');
    }

    public function destroy(Kas $ka)
    {
        $ka->delete();
        return redirect()->route('kas.index')->with('success','Data kas berhasil dihapus.');
    }
}
