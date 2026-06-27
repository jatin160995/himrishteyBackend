<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Countrie;
use App\Models\State;
use App\Models\City;
use Yajra\DataTables\DataTables;
class CountryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Countrie::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-name="'.$row->name.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                     return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.master.country');
    }

    public function update(Request $request)
    {
        if(isset($request->id)){
            $data = Countrie::find($request->id);
            $data->name = $request->country;
            $data->save();
            return redirect()->back();
        }else{
            $data = new Countrie();
            $data->name = $request->country;
            $data->save();
            return redirect()->back();
        }
    }

    // public function getstate(Request $request)
    // {
    //     $state = State::where('country_id',$request->id)->get();
    //     return response()->json($state);
    // }

    // public function getcity(Request $request)
    // {
    //     $city = City::where('state_id',$request->id)->get();
    //     return response()->json($city);
    // }
     public function getstate(Request $request)
    {
        $country_id = Countrie::where('name',$request->id)->first();
        $state = State::where('country_id',$country_id['id'])->get();
        return response()->json($state);
    }

    public function getcity(Request $request)
    {
        $state_id = State::where('name',$request->id)->first();
        $city = City::where('state_id',$state_id['id'])->get();
        return response()->json($city);
    }
}
