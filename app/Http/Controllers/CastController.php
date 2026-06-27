<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cast;
use App\Models\Religion;
use Yajra\DataTables\DataTables;

class CastController extends Controller
{
    public function index()
    {
        $religion = Religion::all();
        return view('admin.master.cast',compact('religion'));
    }

    public function get_casts(Request $request)
    {
        $religion = $request->category_id; 
        if($request->category_id == 'All'){
            $casts = Cast::all();
        }else{
            $casts = Cast::where('religion',$religion)->get();
        }
        return DataTables::of($casts)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="javascript:void(0)" data-name="' . $row->cast . '" data-id="' . $row->id . '" data-religion="'.$row->religion.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function update_cast(Request $request)
    {
        if(isset($request->id)){
            $cast = Cast::find($request->id);
            $cast->cast = $request->cast;
            $cast->religion = $request->religion;
            if($cast->save()){
                return redirect()->back();
            }
        }else{
            $cast = new Cast();
            $cast->cast = $request->cast;
            $cast->religion = $request->religion;
            if($cast->save()){
                return redirect()->back();
            }
        }
    }

    public function store(Request $request)
    {
        $cast = new Cast();
        $cast->cast = $request->cast;
        if($cast->save()){
            return redirect()->back();
        }
    }
    
    public function get_religions()
    {
        $data =  Religion::all();
         return response()->json($data);
    }
    
    public function getCast(Request $request)
    {
        $casts = Cast::where('religion',$request->religion)->get();
        return response()->json($casts);
    }
}
