<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use App\Models\Obat;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $obat = Obat::all();
        $kategori = kategori::all();
        return view("obat.index", compact("obat", "kategori"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $obat = Obat::all();
        $kategori = kategori::all();
        $pembayaran = Pembayaran::all();
        return view("obat.create", compact("obat", "kategori", "pembayaran"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            // 'kode_obat' => 'required|nullable',
            'nama_obat' => 'required',
            'keterangan' => 'required',
            'harga' => 'required|unique:obats,harga,',
            'stok' => 'required',
            'exp' => 'required',
            'id_kategori' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'

        ], [
            // 'kode_obat.required' => 'Wajib di isi',
            // 'kode_obat.unique' => 'kode sudah ada',
            'nama_obat.required' => 'Wajib di isi',
            'keterangan.required' => 'Wajib di isi',
            'stok.required' => 'Wajib di isi',
            'harga.required' => 'Wajib di isi',
            'gambar.required' => ' gambar wajib di upload',

        ]);

        $gambar = $request->file('gambar');
        $namaGambar = Str::random(40) . '.' . $gambar->getClientOriginalExtension();
        $request->gambar->storeAs('gambar', $namaGambar, 'public');

        $data['gambar'] = $namaGambar;

        Obat::create($data);

        return to_route('obat.index')->with('success', 'Berhasil menambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Obat $obat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //\
        $kategori = kategori::all();
        $obat = Obat::findOrfail($id);

        // dd($cd);
        return view('obat.edit', compact('obat', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $obat = Obat::findOrFail($id);

        // dd($request->all());

        $data = $request->validate([
            // 'kode_obat' => 'required',
            'nama_obat' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'exp' => 'required',
            'keterangan' => 'required',
            'id_kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'

        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($obat->gambar && Storage::disk('public')->exists('gambar/' . $obat->gambar)) {
                Storage::disk('public')->delete('gambar/' . $obat->gambar);
            }

            // Upload gambar baru
            $gambar = $request->file('gambar');
            $namaGambar = Str::random(40) . '.' . $gambar->getClientOriginalExtension();
            $gambar->storeAs('gambar', $namaGambar, 'public');

            $obat->gambar = $namaGambar;

            $data['gambar'] = $namaGambar;
        }

        $obat->update($data);
        return to_route('obat.index')->with('success', 'Berhasil merubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(obat $id)
    {
        //
        if ($id->gambar && Storage::disk('public')->exists('gambar/' . $id->gambar)) {
            Storage::disk('public')->delete('gambar/' . $id->gambar);
        }

        $obat = $id;
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'berhasil hapus data');
    }
}
