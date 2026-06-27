<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipType;
use Yajra\DataTables\DataTables;
class MembershipTypeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MembershipType::orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" data-url="'.url('admin/get-membership-type/'.$row->id).'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-url="'.url('admin/delete-membership-type/'.$row->id).'" class="delete small-action-button"><i class="feather icon-trash"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.memberships.type');
    }


    public function store(Request $request)
    {
        $type = new MembershipType();
        $type->plan_name = $request->plan_name;
        $type->plan_guide = $request->plan_guide_1.','.$request->plan_guide_2.','.$request->plan_guide_3.','.$request->plan_guide_4.','.$request->plan_guide_5.','.$request->plan_guide_6;
        $type->plan_description = $request->description;
        $type->terms_and_conditions = $request->terms_and_conditions;
        $type->save();
        return redirect()->back();
    }

    public function getmembershiptype($id)
    {
        $type = MembershipType::find($id);
        return response()->json($type);
    }

    public function update(Request $request)
    {
        $type = MembershipType::find($request->id);
        $type->plan_name = $request->plan_name;
        $type->plan_guide = $request->plan_guide_1.'_'.$request->plan_guide_2.'_'.$request->plan_guide_3.'_'.$request->plan_guide_4.'_'.$request->plan_guide_5.'_'.$request->plan_guide_6;
        $type->plan_description = $request->description;
        $type->terms_and_conditions = $request->terms_and_conditions;
        $type->save();
        return redirect()->back();
    }
    public function destroy($id)
    {
        $type = MembershipType::find($id);
        $type->delete();
        return response()->json(['success'=>'Category deleted successfully.']);
    }

    public function getMembershipTypes()
    {
        $types = MembershipType::all();
        return response()->json($types);
    }
}
