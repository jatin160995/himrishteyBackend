<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Occupation;
use Yajra\DataTables\DataTables;
class OccupationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Occupation::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function($row){
                    if($row->status == 1){
                        $btn =  '<span class="badge badge-success">Active</span>';
                    }else{
                       $btn = '<span class="badge badge-danger">Inactive</span>';
                    }
                    return $btn;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="small-action-button edit" data-id="'.$row->id.'" data-name="'.$row->occupation.'"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action','status'])
                ->make(true);
        }
        return view('admin.master.occupation');
    }

    public function update(Request $request)
    {
        if(isset($request->id)){
            $data = Occupation::find($request->id);
            $data->occupation = $request->occupation;
            $data->status = $request->status;
            $data->save();
            return redirect()->back();
        }else{
            $data = new Occupation();
            $data->occupation = $request->occupation;
            $data->status = $request->status;
            $data->save();
            return redirect()->back();
        }
    }
}
