<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $history = Penjualan::whereRelation('pelanggan', 'nama_pelanggan', auth()->user()->name);
        return view('', compact('history'));
    }
}
