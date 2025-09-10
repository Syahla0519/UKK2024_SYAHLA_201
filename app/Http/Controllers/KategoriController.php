<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kategori = kategori::all();
        return view("kategori.index", compact("kategori"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kategori = kategori::all();
        return view("kategori.create", compact("kategori"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nama_kategori' => 'required',

        ], [
            'nama_kategori.required' => 'Wajib di isi',
        ]);

        kategori::create($data);

        return to_route('kategori.index')->with('success', 'Berhasil menambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $kategoriitem = kategori::findOrFail($id);
        $id = $kategoriitem->id;
        return view('kategori.edit', compact('kategoriitem', 'id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        // dd($request->all());
        // Gunakan nama model yang sesuai
        $kategori = kategori::findOrFail($id);

        // Validasi data
        $data = $request->validate([
            'nama_kategori' => 'required',
        ]);

        // Perbarui data
        $kategori->update($data);

        // Redirect dengan pesan sukses
        return redirect()->route('kategori.index')->with('success', 'Berhasil mengubah data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(kategori $id)
    {
        //
        // DB::table('kategoris')->where('id',$id)->delete();
        // $kategori = kategori::all();
        $kategori = $id;
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'berhasil hapus data');
    }
}
   