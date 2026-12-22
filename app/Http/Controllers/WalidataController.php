<?php

namespace App\Http\Controllers;

use App\Models\Ccd_desc;
use App\Models\Ccd_indicator;
use Illuminate\Http\Request;

class WalidataController extends Controller
{
    public function index()
    {
        return view('walidata.dashboard');
    }

    public function tarkin()
    {
        return view('walidata.form-indikator');
    }

    public function tarang()
    {
        return view('walidata.form-anggaran');
    }

    public function skbaru(){
        return view('walidata.form-sk');
    }

    public function desc()
    {
        $descs = Ccd_desc::orderBy('master_id')->get();

        return view('walidata.deskripsi', compact('descs'));
    }

    public function indikator()
    {
        $indicators = Ccd_indicator::with('deskripsi')
            ->orderBy('master_ik')
            ->get();

        return view('walidata.indikator', compact('indicators'));
    }
}
