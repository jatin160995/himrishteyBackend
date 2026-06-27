<?php

namespace App\Http\Controllers;
use App\Models\Employer;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class EmployerController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $data = Employer::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-name="'.$row->employer.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.employer');
    }

    public function update_employer(Request $request){
        if(isset($request->id)){
            $data = Employer::find($request->id);
            $data->employer = $request->employer;
            $data->save();
            return redirect()->back();
        }else{
            $data = new Employer();
            $data->employer = $request->employer;
            $data->save();
            return redirect()->back();
        }
    }
}
