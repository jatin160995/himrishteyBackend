<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MotherTongue;
use Yajra\DataTables\DataTables;
class MotherTongueController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $data = MotherTongue::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-name="'.$row->mother_tongue.'"  class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.mother-tongue');
    }

    public function update(Request $request){
        if(isset($request->id)){
            $data = MotherTongue::find($request->id);
            $data->mother_tongue = $request->mother_tongue;
            $data->save();
            return redirect()->back();
        }else{
            $data = new MotherTongue();
            $data->mother_tongue = $request->mother_tongue;
            $data->save();
            return redirect()->back();
        }
    }
}