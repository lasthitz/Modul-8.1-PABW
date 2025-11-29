<?php

namespace Modules\Inventaris\App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Inventaris\App\Models\Inventaris;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::all();
        return view('inventaris::index', compact('inventaris'));
    }

    public function create()
    {
        return view('inventaris::create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori'    => 'required',
            'jumlah'      => 'required|integer',
            'kondisi'     => 'required',
            'lokasi'      => 'required',
        ]);

        Inventaris::create($request->all());

        return redirect()->route('inventaris.index')->with('success', 'Berhasil menambah data');
    }

    public function edit($id)
    {
        $item = Inventaris::findOrFail($id);
        return view('inventaris::edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Inventaris::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('inventaris.index')->with('success', 'Berhasil mengupdate data');
    }

    public function destroy($id)
    {
        Inventaris::destroy($id);

        return redirect()->route('inventaris.index')->with('success', 'Berhasil menghapus data');
    }
}
