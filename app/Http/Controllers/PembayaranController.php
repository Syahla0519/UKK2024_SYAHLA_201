<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pembayaran = Pembayaran::all();
        return view("PembayaranIndex", compact("pembayaran"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $pembayaran = Pembayaran::all();
        return view("PembayaranCreate ", compact("pembayaran"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'role' => 'required',
        ], [
            'role.required' => ' wajib di isi',
        ]);
        Pembayaran::create($data);
        return redirect()->route('pembayaran.index')->with('success', 'Berhasil menambah');
    }

    /**P
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $id)
    {
        //
    }
}
