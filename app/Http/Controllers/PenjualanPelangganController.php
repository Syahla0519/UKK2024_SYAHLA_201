<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanPelangganController extends Controller
{

    public function index()
    {
        $penjualan = Penjualan::all();
        $kategori = kategori::all();
        $pembayaran = Pembayaran::all();
        $pelanggan = pelanggan::all();
        $obat = Obat::all();
        return view('beli.create', compact('kategori', 'obat', 'pembayaran', 'penjualan', 'pelanggan'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pembayaran' => 'required',
            'id_obat' => 'required',
            'id_user' => 'required',
            'jumlah' => 'required',
            'tanggal' => 'required',
            'total' => 'required',
        ], [
            'id_pelanggan' => ' pelanggan wajib di isi',
            'id_pembayaran' => ' pembayaran wajib di isi',
        ]);

        $obat = Obat::findOrFail($request->id_obat);
        $stok_baru = (int) $obat->stok - (int) $request->jumlah;
        $obat->update([
            'stok' => $stok_baru,
        ]);

        $data['id_pelanggan'] = Pelanggan::where('username', auth()->user()->name)->first()->id;
        // Simpan data
        Penjualan::create($data);

        return redirect()->route('history.pelanggan')->with('success', 'Berhasil menambah');
    }


    public function show()
    {

        $user_id = Auth::id();
        $penjualan = Penjualan::with('obat', 'pelanggan', 'pembayaran', 'user')->where('id_user', $user_id)->get();
        $kategori = kategori::all();
        $obat = obat::all();
        $pembayaran = Pembayaran::all();
        return view('beli.index', compact('penjualan', 'kategori', 'obat', 'pembayaran'));
    }

    //petugas punya
    public function tumbas()
    {
        $penjualan = Penjualan::all();
        $kategori = kategori::all();
        $pelanggan = Pelanggan::all();
        $pembayaran = pembayaran::all();
        $obat = Obat::all();
        $user = User::where('is_admin', '1')->orWhere('is_admin', '2')->get();
        return view('beli.petugas', compact('kategori', 'obat', 'user', 'pembayaran', 'pelanggan', 'penjualan'));
    }


    public function tuku(Request $request)
    {
        $data = $request->validate([
            'id_pembayaran' => 'required',
            'id_obat' => 'required',
            'id_user' => 'required',
            'jumlah' => 'required',
            'tanggal' => 'required',
            'total' => 'required',
        ], [
            'id_pelanggan' => ' pelanggan wajib di isi',
            'id_pembayaran' => ' pembayaran wajib di isi',
        ]);

        $obat = Obat::findOrFail($request->id_obat);
        $stok_baru = (int) $obat->stok - (int) $request->jumlah;
        $obat->update([
            'stok' => $stok_baru,
        ]);

        $data['id_pelanggan'] = Pelanggan::where('username', auth()->user()->name)->first()->id;
        // Simpan data
        Penjualan::create($data);

        return redirect()->route('beli.petugas')->with('success', 'Berhasil menambah');
    }

    public function liat()
    {
        $user = user::findOrFail(auth()->user()->id);
        $penjualan = Penjualan::all();
        $kategori = kategori::all();
        $obat = obat::all();
        $pembayaran = Pembayaran::all();
        return view('beli.liat', compact('penjualan', 'kategori', 'obat', 'pembayaran', 'user'));
    }
}
