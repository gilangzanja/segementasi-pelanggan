<?php

namespace App\Http\Controllers;

use App\Models\Tinta;
use Illuminate\Http\Request;

class TintaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tintas = Tinta::orderBy('id', 'desc')->paginate(20);
        return view('tintas.index', compact('tintas'));
    }

    public function create()
    {
        return view('tintas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tinta' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'stok_ml' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'harga_per_ml' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Tinta::create($data);
        return redirect('/tintas')->with('success', 'Tinta berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tinta = Tinta::findOrFail($id);
        return view('tintas.edit', compact('tinta'));
    }

    public function update(Request $request, $id)
    {
        $tinta = Tinta::findOrFail($id);

        $data = $request->validate([
            'nama_tinta' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'stok_ml' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'harga_per_ml' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $tinta->update($data);
        return redirect('/tintas')->with('success', 'Tinta berhasil diupdate');
    }

    public function destroy($id)
    {
        $tinta = Tinta::findOrFail($id);
        $tinta->delete();
        return redirect('/tintas')->with('success', 'Tinta berhasil dihapus');
    }

    public function restock(Request $request, $id)
    {
        $tinta = Tinta::findOrFail($id);

        $request->validate([
            'jumlah_ml' => 'required|integer|min:1',
        ]);

        $tinta->stok_ml += $request->jumlah_ml;
        $tinta->save();

        return redirect('/tintas')->with('success', 'Stok tinta berhasil ditambahkan');
    }

    public function history($id)
    {
        $tinta = Tinta::findOrFail($id);
        $usages = $tinta->tintaUsages()
            ->with('order.customer')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('tintas.history', compact('tinta', 'usages'));
    }
}
