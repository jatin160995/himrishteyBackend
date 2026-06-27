<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Memberlog;
use App\Models\EmployeeActivityLog;
use App\Models\User;
use Yajra\DataTables\DataTables;
use App\Models\UserActivityLog;
use App\Models\StaffviewedContact;
class EmployeeActivityController extends Controller
{
    public function index()
    {
        $users = User::where('user_type','!=',1)->get();
        return view('admin.members.employee-activity',compact(['users']));
    }

    public function search_employee_activity(Request $request)
    {
        if ($request->ajax()) {
            $s = $request->input('search_string');
            $member = $request->input('member');
            // Define predefined date ranges
            $cdate = date("Y-m-d");
            $ydate = date('Y-m-d', strtotime("-1 days"));
            $wdate = date('Y-m-d', strtotime("-7 days"));
            $mdate = date('Y-m-d', strtotime("-30 days"));
            $smdate = date('Y-m-d', strtotime("-175 days"));
            if ($s == $cdate) {
                $startDate = $cdate;
                $endDate = $cdate;
            } elseif ($s == $ydate) {
                $startDate = $ydate;
                $endDate = $ydate;
            } elseif ($s == $wdate) {
                $startDate = $wdate;
                $endDate = $cdate;
            } elseif ($s == $mdate) {
                $startDate = $mdate;
                $endDate = $cdate;
            } elseif ($s == $smdate) {
                $startDate = $smdate;
                $endDate = $cdate;
            } else {
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
            }
            
            $data = Memberlog::where(['user'=>$member])
                ->whereBetween('assigned_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();

            return DataTables::of($data)
             ->addColumn('member_id', function ($data) {
                    return 'HIM' . 10000+$data->member_id;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .= '<a href="'.url('admin/edit-member/'.$row->member_id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    
                    if (auth()->user()->user_type == 1) {
                        $btn .= '<a href="'.url('admin/print-profile/'.$row->member_id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->member_id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    
                    if (auth()->user()->user_type == 1) {
                        $btn .= '<a href="'.url('admin/misc-member/'.$row->member_id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    
                    $btn .= '<a href="javascript:void(0)" data-url="'.route('idproof',$row->member_id).'" class="small-action-button ml-2"><i class="feather icon-credit-card"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->member_id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->member_id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" title="Remark"></i></a>';
                    
                    return $btn;
                })
                ->rawColumns(['member_id','action'])
                ->make(true);
        }

    }
    
    public function employee_member_log()
    { 
         $users = User::where('user_type','!=',1)->get();
        return view('admin.members.employee-member-activity',compact(['users']));   
    }
    public function employee_members_log_search(Request $request){
        if ($request->ajax()) {
            $s = $request->input('search_string');
            $member = $request->input('member');
            // Define predefined date ranges
            $cdate = date("Y-m-d");
            $ydate = date('Y-m-d', strtotime("-1 days"));
            $wdate = date('Y-m-d', strtotime("-7 days"));
            $mdate = date('Y-m-d', strtotime("-30 days"));
            $smdate = date('Y-m-d', strtotime("-175 days"));
            if ($s == $cdate) {
                $startDate = $cdate;
                $endDate = $cdate;
            } elseif ($s == $ydate) {
                $startDate = $ydate;
                $endDate = $ydate;
            } elseif ($s == $wdate) {
                $startDate = $wdate;
                $endDate = $cdate;
            } elseif ($s == $mdate) {
                $startDate = $mdate;
                $endDate = $cdate;
            } elseif ($s == $smdate) {
                $startDate = $smdate;
                $endDate = $cdate;
            } else {
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
            }
            
            $data = EmployeeActivityLog::where(['user'=>$member])
                ->whereBetween('date_time', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();
            return DataTables::of($data)
                ->addColumn('actions', function ($row) {
                        $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                        $btn .= '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                        
                        if (auth()->user()->user_type == 1) {
                            $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                        }
                        
                        $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                        
                        if (auth()->user()->user_type == 1) {
                            $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                        }
                        
                        $btn .= '<a href="javascript:void(0)" data-url="'.route('idproof',$row->id).'" class="small-action-button ml-2"><i class="feather icon-credit-card"></i></a>';
                        $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                        $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" title="Remark"></i></a>';
                        
                        return $btn;
                    })
                ->rawColumns(['actions'])
                ->make(true);
        }
    }
    
    public function employee_logs()
    { 
         $users = User::where('user_type','!=',1)->get();
        return view('admin.members.employee-logs',compact(['users']));   
    }
    
    public function search_employee_logs(Request $request){
        if ($request->ajax()) {
            $s = $request->input('search_string');
            $member = $request->input('member');
            // Define predefined date ranges
            $cdate = date("Y-m-d");
            $ydate = date('Y-m-d', strtotime("-1 days"));
            $wdate = date('Y-m-d', strtotime("-7 days"));
            $mdate = date('Y-m-d', strtotime("-30 days"));
            $smdate = date('Y-m-d', strtotime("-175 days"));
            if ($s == $cdate) {
                $startDate = $cdate;
                $endDate = $cdate;
            } elseif ($s == $ydate) {
                $startDate = $ydate;
                $endDate = $ydate;
            } elseif ($s == $wdate) {
                $startDate = $wdate;
                $endDate = $cdate;
            } elseif ($s == $mdate) {
                $startDate = $mdate;
                $endDate = $cdate;
            } elseif ($s == $smdate) {
                $startDate = $smdate;
                $endDate = $cdate;
            } else {
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
            }
            
            $data = UserActivityLog::where(['username'=>$member])
                ->whereBetween('activity_time', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();

            return DataTables::of($data)->make(true);
        }
    }
    
     public function staff_viewed_contact()
    { 
         $users = User::where('user_type','!=',1)->get();
        return view('admin.members.staff_contact',compact(['users']));   
    }
    
    public function search_staff_viewed_contact(Request $request){
        if ($request->ajax()) {
            $s = $request->input('search_string');
            $member = $request->input('member');
            // Define predefined date ranges
            $cdate = date("Y-m-d");
            $ydate = date('Y-m-d', strtotime("-1 days"));
            $wdate = date('Y-m-d', strtotime("-7 days"));
            $mdate = date('Y-m-d', strtotime("-30 days"));
            $smdate = date('Y-m-d', strtotime("-175 days"));
            if ($s == $cdate) {
                $startDate = $cdate;
                $endDate = $cdate;
            } elseif ($s == $ydate) {
                $startDate = $ydate;
                $endDate = $ydate;
            } elseif ($s == $wdate) {
                $startDate = $wdate;
                $endDate = $cdate;
            } elseif ($s == $mdate) {
                $startDate = $mdate;
                $endDate = $cdate;
            } elseif ($s == $smdate) {
                $startDate = $smdate;
                $endDate = $cdate;
            } else {
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
            }
            
            $data = StaffviewedContact::where(['staff'=>$member])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();

            return DataTables::of($data)->make(true);
        }
    }

}