<?php

namespace App\Http\Controllers;
use App\Models\Education;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Education::orderBy('id','DESC')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="small-action-button edit" data-id="'.$row->id.'" data-name="'.$row->education.'"><i class="feather icon-edit"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.education');
    }

    public function update_education(Request $request)
    {
        if(isset($request->id)){
            $education = Education::find($request->id);
            $education->education = $request->education;
            if($education->save()){
                return redirect()->back();
            }
        }else{
            $education = new Education();
            $education->education = $request->education;
            if($education->save()){
                return redirect()->back();
            }
        }
    }
}
