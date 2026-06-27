<?php

namespace App\Http\Controllers;
use App\Models\MaritalStatus;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class MaritalStatusController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            $data = MaritalStatus::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-name="'.$row->marital_status.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.marital_status');
    }

    public function update(Request $request)
    {
        if(isset($request->id)){
            $maritalstatus = MaritalStatus::find($request->id);
            $maritalstatus->marital_status = $request->marital_status;
            if($maritalstatus->save()){
                return redirect()->back();
            }
        }else{
            $maritalstatus = new MaritalStatus();
            $maritalstatus->marital_status = $request->marital_status;
            if($maritalstatus->save()){
                return redirect()->back();
            }
        }
    }
}
