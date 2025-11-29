<?php

namespace Modules\Pendaftaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Pendaftaran\Models\Daftar;

class PendaftaranController extends Controller
{
    public function index()
    {
        return view('pendaftaran::index');
    }

    public function getData()
    {
        $pendaftarans = Daftar::latest()->get();
        return response()->json($pendaftarans);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'asal_sekolah'  => 'required',
            'prodi_tujuan'  => 'required',
        ]);

        Daftar::updateOrCreate(
            ['id' => $request->id],
            $request->only(['nama', 'asal_sekolah', 'prodi_tujuan'])
        );

        return response()->json(['success' => 'Data berhasil disimpan.']);
    }

    public function edit($id)
    {
        $pendaftaran = Daftar::findOrFail($id);
        return response()->json($pendaftaran);
    }

    public function destroy($id)
    {
        Daftar::findOrFail($id)->delete();

        return response()->json(['success' => 'Data berhasil dihapus.']);
    }
}
