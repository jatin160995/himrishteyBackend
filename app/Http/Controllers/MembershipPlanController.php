<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\MembershipType;
use Yajra\DataTables\DataTables;
class MembershipPlanController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MembershipPlan::orderBy('id','desc')->with('membershipType')->get();
            // dd($data);
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-url="'.url('admin/delete-membership-plan/'.$row->id).'" class="delete small-action-button"><i class="feather icon-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('membership_name', function (MembershipPlan $plan) {
                    return $plan->membershipType ? $plan->membershipType->plan_name : 'N/A';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.memberships.plan');
    }


    public function store(Request $request)
    {

        if(isset($request->id)){
            $membership = MembershipPlan::find($request->id);
            $membership->plan_name = $request->plan_name;
            $membership->duration_days = $request->duration_days;
            $membership->view_contact = $request->view_contacts;
            $membership->view_profile = $request->view_profile;
            $membership->plan_cost = $request->plan_cost;
            $membership->discount_percentage = $request->discount_percentage;
            $membership->final_cost = $request->final_cost;
            $membership->membership_type = $request->membership_type;
            $membership->save();
            return redirect()->back();
        }else{
            $membership = new MembershipPlan();
            $membership->plan_name = $request->plan_name;
            $membership->duration_days = $request->duration_days;
            $membership->view_contact = $request->view_contacts;
            $membership->view_profile = $request->view_profile;
            $membership->plan_cost = $request->plan_cost;
            $membership->discount_percentage = $request->discount_percentage;
            $membership->final_cost = $request->final_cost;
            $membership->membership_type = $request->membership_type;
            $membership->save();
            return redirect()->back();
        }
    }

    public function getplan(Request $request)
    {
        $id = $request->id;
        $data = MembershipPlan::with('membershipType')->find($id);
        return response()->json($data);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $type = MembershipPlan::find($id);
        $type->delete();
        return response()->json(['success'=>'Category deleted successfully.']);
    }

    public function getplans(Request $request)
    {
        $id = $request->id;
        $data = MembershipPlan::where('membership_type',$id)->get();
        return response()->json($data);
    }

}