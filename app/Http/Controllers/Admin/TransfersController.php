<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransfersController extends Controller
{
    public function getIndex(){
        return view('admin.transfers.index');
    }

    public function getListing()
    {
        $transfers = \App\Models\Transfer::select(['id','vehicle_name','vehicle_type']);
        return \DataTables::of($transfers)
        ->make();
    }
}
