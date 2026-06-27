<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\MembershipPlan;
use Yajra\DataTables\DataTables;
use App\Models\ProfileCreatedFor;
use App\Models\Height;
use App\Models\Countrie;
use App\Models\Education;
use App\Models\Employer;
use App\Models\Occupation;
use App\Models\AnnualIncome;
use App\Models\MotherTongue;
use App\Models\Religion;
use App\Models\Cast;
use App\Models\MaritalStatus;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use App\Models\MembershipType;
use App\Models\MemberWallet;
use App\Models\MemberProfileRange;
use App\Models\MemberPhotos;

class EmployeeController extends Controller
{
    public function active_members(Request $request, $slug)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('assigned_to',$slug)->where('active', 'Yes')->orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 idproof"><i class="feather icon-credit-card"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle"></i></a>';
                    return $btn;
                })
                ->addColumn('plan_name', function (Member $member) {
                    return $member->plans ? $member->plans->plan_name : 'No Plan';
                })
                ->addColumn('photo', function ($row) {
                    $photo = !empty(trim($row->photo)) 
                             ? $row->photo 
                             : (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
                    return '<img class="member-thumb" width="100px" height="100px" src="https://himrishtey.com/photos/photo/'.$photo.'" />';
                })
                ->rawColumns(['action','photo'])
                ->make(true);
        }
        return view('admin.employee.active-members');
    }

    public function new_members(Request $request, $slug)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('assigned_to',$slug)->where('active', ' ')->orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 idproof"><i class="feather icon-credit-card"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle"></i></a>';
                    return $btn;
                })
                ->addColumn('plan_name', function (Member $member) {
                    return $member->plans ? $member->plans->plan_name : 'No Plan';
                })
                ->addColumn('photo', function ($row) {
                    $photo = !empty(trim($row->photo)) 
                             ? $row->photo 
                             : (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
                    return '<img class="member-thumb" width="100px" height="100px" src="https://himrishtey.com/photos/photo/'.$photo.'" />';
                })
                ->rawColumns(['action','photo'])
                ->make(true);
        }
        return view('admin.employee.new-members');
    }
}
