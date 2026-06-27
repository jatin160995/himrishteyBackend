<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfileRange;
use Yajra\DataTables\DataTables;
class ProfileRangeController extends Controller
{

    public function index(Request $request){
        if($request->ajax()){
            $data = ProfileRange::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-from="'.$row->range_from.'" data-to="'.$row->range_to.'" data-rate="'.$row->rate.'" class="edit btn btn-primary btn-sm edit">Edit</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.profile_range');
    }

    public function update(Request $request){
        if(isset($request->id)){
            $data = ProfileRange::find($request->id);
            $data->range_from = $request->range_from;
            $data->range_to = $request->range_to;
            $data->rate = $request->rate;
            $data->save();
            return redirect()->back();
        }else{
            $data = new ProfileRange();
            $data->range_from = $request->range_from;
            $data->range_to = $request->range_to;
            $data->rate = $request->rate;
            $data->save();
            return redirect()->back();
        }
    }
}
