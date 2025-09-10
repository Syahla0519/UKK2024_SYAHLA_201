<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        //
        $pelanggan = pelanggan::all();
        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'username' => 'required',
            'password' => 'required',
            'nama_pelanggan' => 'required',
            'email' => 'required',
            'alamat' => 'required',
        ], [
            'username.required' => ' kelas wajib di isi',
            'password.required' => ' nominal wajib di isi',
            'nama_pelanggan.required' => ' nominal wajib di isi',
            'alamat.required' => ' nominal wajib di isi',
        ]);


        User::create([
            'name' => $data['nama_pelanggan'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        Pelanggan::create($data);
        return redirect()->route('pelanggan.index')->with('success', 'Berhasil menambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $pelangganItem = pelanggan::findOrFail($id);
        $id = $pelangganItem->id;
        return view('pelanggan.edit', compact('pelangganItem', 'id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $pelanggan = pelanggan::findOrfail($id);

        $data = $request->validate([
            'username' => 'required',
            'nama_pelanggan' => 'required',
        ]);


        $pelanggan->update($data);
        return redirect()->route('pelanggan.index')->with('success', 'Berhasil mengubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $id)
    {
        //
        $pelanggan = $id;
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'berhasil hapus data');
    }
}




// $obat = obat::where('kode_obat',$id)->get();
// $kategori = kategori::all();
