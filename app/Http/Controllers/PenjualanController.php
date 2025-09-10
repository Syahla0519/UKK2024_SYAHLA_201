<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\PDF;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $penjualan = penjualan::query()
            ->get();
        return view('penjualan.index', compact('penjualan'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $penjualan = Penjualan::all();
        $kategori = kategori::all();
        $pelanggan = Pelanggan::all();
        $pembayaran = pembayaran::all();
        $obat = Obat::all();
        $user = User::where('is_admin', '1')->orWhere('is_admin', '2')->get();
        return view('penjualan.create', compact('kategori', 'obat', 'user', 'pembayaran', 'pelanggan', 'penjualan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        //
        //     $penjualan = new Penjualan();
        //     $penjualan->id_pelanggan = $request->input('id_pelanggan');
        //     $penjualan->id_pembayaran = $request->input('id_pembayaran');
        //     $penjualan->id_obat = $request->input('id_obat');
        //     $penjualan->id_user = Auth::id();
        //     $penjualan->tanggal = $request->input('tanggal');
        //     $penjualan->jumlah = $request->input('jumlah');
        //     $penjualan->total = $harga * $penjualan->jumlah;
        //     $penjualan->save();

        //     return redirect()->route('penjualan.index');
        // }
        $data = $request->validate([
            'id_pelanggan' => 'required',
            'id_pembayaran' => 'required',
            'id_obat' => 'required',
            'id_user' => 'required',
            'jumlah' => 'required',
            'tanggal' => 'required',
            'total' => 'required',
        ], [
            'id_pelanggan' => ' pelanggan wajib di isi',
            'id_pembayaran' => ' pembayaran wajib di isi',
            'id_user' => ' user wajib di isi',
        ]);

        // $obat = Obat::findOrFail($request->id_obat);
        // $stok_baru = (int) $obat->stok - (int) $request->jumlah;
        // $obat->update([
        //     'stok' => $stok_baru,
        // ]);

                $obat = Obat::findOrFail($request->id_obat);
    $jumlah_beli = (int) $request->jumlah;

    if ($obat->stok < $jumlah_beli) {
        return response()->json(['message' => 'Stok tidak mencukupi'], 400);
    }

    $stok_baru = (int) $obat->stok - $jumlah_beli;
    $obat->update([
        'stok' => $stok_baru,
    ]);
        // Simpan data
        Penjualan::create($data);

        return redirect()->route('penjualan.index')->with('success', 'Berhasil menambah');
    }


//     $obat = Obat::findOrFail($request->id_obat);
// $jumlah_beli = (int) $request->jumlah;

// if ($obat->stok < $jumlah_beli) {
//     return response()->json(['message' => 'Stok tidak mencukupi'], 400);
// }

// $stok_baru = (int) $obat->stok - $jumlah_beli;
// $obat->update([
//     'stok' => $stok_baru,
// ]);

// return response()->json(['message' => 'Stok berhasil diperbarui'], 200);


    public function cetakSiswa(penjualan $penjualan)
    {
        $penjualan = Penjualan::all();
        view()->share('penjualan', $penjualan);
        $pdf = PDF::loadView('penjualan.cetak');
        return $pdf->download('cetakpenjualan.pdf');
    }


    /**
     * Display the specified resource.
     */
    public function show(Penjualan $penjualan)
    {
        //
        return view('penjualan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function struk($id)
    //  {

    //   $penjualan = penjualan::findOrfail($id);
    //    view()->share('penjualan', $penjualan);
    //    $pdf = PDF::loadView('penjualan.struk');
    //    return $pdf->download('struk.pdf');
    // }

    public function struk(Penjualan $penjualan)
    {

        $user_id = Auth::id();
        $latestPenjualan = Penjualan::with('obat', 'pelanggan', 'pembayaran', 'user')->where('id_user', $user_id)->latest()->first();

        if (!$latestPenjualan) {
            return redirect()->back()->with('error', 'Anda tak memiliki data pembelian.');
        }

        $data = [
            'title' => 'Cetak Struk',
            'date' => date('m/d/Y'),
            'penjualan' => [$latestPenjualan] // Mengonversi hasil ke dalam array tunggal
        ];

        $pdf = PDF::loadView('penjualan.struk', $data);
        return $pdf->download('StrukPelanggan.pdf');
    }

    // $penjualan = Penjualan::with('pelanggan', 'user', 'obat', 'pembayaran')->first();
    // $data = [
    //     'title' => 'Laporan Pembelian',
    //     'date' => date('m/d/Y'),
    //     'penjualan' => $penjualan
    // ];

    // view()->share('penjualan', $penjualan);
    // $pdf = PDF::loadView('penjualan.struk', $data);
    // return $pdf->download('struk.pdf');

    // $penjualan = Penjualan::with('pelanggan', 'user', 'obat', 'pembayaran')->where('id','$id_penjualan')->first();
    // $data = [
    //     'title' => 'Laporan Pembelian',
    //     'date' => date('m/d/Y'),
    //     'penjualan' => $penjualan
    // ];

    // view()->share('penjualan', $penjualan);
    // $pdf = PDF::loadView('penjualan.struk', $data);
    // return $pdf->download('struk.pdf');




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        //
    }
}
