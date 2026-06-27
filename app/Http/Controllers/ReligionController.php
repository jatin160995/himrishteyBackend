<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Religion;
use Yajra\DataTables\DataTables;

class ReligionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Religion::orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-name="'.$row->religion.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.master.religion');
    }

    public function update(Request $request)
    {
        if(isset($request->id)){
            $data = Religion::find($request->id);
            $data->religion = $request->religion;
            $data->save();
            return redirect()->back();
        }else{
            $data = new Religion();
            $data->religion = $request->religion;
            $data->save();
            return redirect()->back();
        }
    }
}
