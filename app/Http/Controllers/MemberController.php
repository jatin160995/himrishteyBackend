<?php


namespace App\Http\Controllers;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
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
use DB;
use App\Models\Payment;
use App\Models\Memberlog;
use App\Models\SentInterest;
use App\Models\EmployeeActivityLog;
use App\Models\StaffviewedContact;
use App\Models\DeleteProfile;
class MemberController extends Controller
{
    public function add_member()
    {
        $profileCreatedFor = ProfileCreatedFor::all();
        $heights = Height::all();
        $countries = Countrie::all();
        $educations = Education::all();
        $employers = Employer::all();
        $occupations = Occupation::where('status',1)->get();
        $annualincomes = AnnualIncome::all();
        $mothertongues = MotherTongue::all();
        $religions = Religion::all();
        $casts = Cast::all();
        $maritalstatus = MaritalStatus::all();
        $plans = MembershipPlan::all();
        $users = User::where('user_type',3)->get();
        return view('admin.members.add-member', compact(['profileCreatedFor','heights','countries','educations','employers','occupations','annualincomes','mothertongues','religions','casts','maritalstatus','plans','users']));
    }
    // public function active_members(Request $request)
    // {
    //     if ($request->ajax()) {
    //         // if(auth()->user()->user_type == 1 || auth()->user()->user_type == 11){
    //             $data = Member::with(['plans'])->where('active', 'Yes')->where('profile_hide','')->orderBy('activation_number','desc')->limit(3000)->get();
    //         // }else{
    //         //     $data = Member::with(['plans'])->where('active', 'Yes')->where('relationship_manager',auth()->user()->display_name)->orderBy('activation_number','desc')->get();
    //         // }
    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($row) {
    //                 $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
    //                 $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
    //                 if(auth()->user()->user_type == 1){
    //                 $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
    //                 }
    //                 $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
    //                 if(auth()->user()->user_type == 1){
    //                 $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
    //                 }
    //                 $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
    //                 // if(auth()->user()->user_type == 1){
    //                 $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
    //                 // }
    //                 $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
    //                 return $btn;
    //             })
    //             ->addColumn('plan_name', function (Member $member) {
    //                 return $member->plans ? $member->plans->plan_name : 'No Plan';
    //             })
    //             ->addColumn('registration_date', function (Member $member) {
    //                 return $member->registration_date .'<br>/'. $member->plan_activation_date;
    //             })
    //             ->addColumn('device', function($row){
    //                 if($row->register_through == "Android Application"){
    //                     $device = $row->profile_id.'<sup style="color:red;font-size:18px;font-weight:800">*<sup>'; 
    //                     return $device;
    //                 }elseif($row->register_through == "ios Application"){
    //                     $device = $row->profile_id.'<sup style="color:blue;font-size:18px;font-weight:800">*<sup>'; 
    //                     return $device;
    //                 }elseif($row->register_through == "web"){
    //                     $device = $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*<sup>'; 
    //                     return $device;
    //                 }elseif($row->register_through == "admin"){
    //                      $device = $row->profile_id.'<sup style="color:brown;font-size:18px;font-weight:800">*<sup>'; 
    //                     return $device;
    //                 }elseif($row->register_through == "himrishta"){
    //                      $device = $row->profile_id.'<sup style="color:orange;font-size:18px;font-weight:800">*<sup>'; 
    //                     return $device;
    //                 }else{
    //                     $device = $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*<sup>';  
    //                     return $device;
    //                 }
    //                 // return $device;
    //             })
    //             ->addColumn('checkbox', function ($row) {
    //                 return '<input type="checkbox" class="row-checkbox" data-id="'.$row->id.'">';
    //             })
    //             // ->addColumn('photo', function ($row) {
    //             //     $photo = !empty(trim($row->photo)) 
    //             //              ? $row->photo 
    //             //              : (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
    //             //     return '<img class="member-thumb" width="100px" height="100px" src="https://himrishtey.com/photos/photo/'.$photo.'" />';
    //             // })
    //             ->rawColumns(['action','device','checkbox','registration_date'])
    //             ->make(true);
    //     }

    //     return view('admin.members.active-members');
    // }
    public function active_members(Request $request)
{
    $authUser = auth()->user();

    // $users = User::whereNotIn('usertype', [1, 5, 11])
    //     ->select('id', 'displayname')
    //     ->get();

    $query = Member::leftJoin('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
        ->select([
            'members.id',
            'members.activation_number',
            'members.profile_id',
            'members.registration_date',
            'members.full_name',
            'members.gender',
            'members.profile_completed',
            'members.relationship_manager',
            'members.register_through',
            'members.plan_activation_date',
            'members.photo',
            'members.active',
            'membership_plans.plan_name',
        ])
        ->where('members.active', 'Yes')
        ->where(function ($q) {
            $q->whereNull('members.profile_hide')
              ->orWhere('members.profile_hide', '')
              ->orWhere('members.profile_hide', '!=', 'Yes');
        });

    if (!in_array($authUser->usertype, [1, 11])) {
        if (!empty($authUser->displayname)) {
            $query->where('members.relationship_manager', $authUser->displayname);
        }
    }

    // Search filters
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('members.full_name', 'like', '%'.$search.'%')
              ->orWhere('members.profile_id', 'like', '%'.$search.'%')
              ->orWhere('members.mobile_number', 'like', '%'.$search.'%');
        });
    }

    if ($request->filled('gender')) {
        $query->where('members.gender', $request->gender);
    }

    if ($request->filled('relationship_manager')) {
        $query->where('members.relationship_manager', $request->relationship_manager);
    }

    $perPage = in_array($request->per_page, [10, 25, 50, 100]) ? $request->per_page : 25;
$members = $query->orderByDesc('members.activation_number')->paginate($perPage)->withQueryString();

    return view('admin.members.active-members', compact('members', 'perPage'));
}
// public function active_members(Request $request)
// {
//     $users = Cache::remember('member_users', 3600, function () {
//         return User::whereNotIn('user_type', [1, 5, 11])
//             ->select('id', 'display_name')
//             ->get();
//     });

//     if ($request->ajax()) {

//         $authUser = auth()->user();

//         $query = Member::query()
//             ->leftJoin('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
//             ->select(
//                 'members.id',
//                 'members.profile_id',
//                 'members.assigned_to',
//                 'members.full_name',
//                 'members.registration_date',
//                 'members.gender',
//                 'members.profile_completed',
//                 'members.active',
//                 'members.register_through',
//                 'membership_plans.plan_name'
//             )
//             ->where('members.active', 'Yes');

//         if (!in_array($authUser->user_type, [1, 11])) {
//             $query->where('members.assigned_to', $authUser->display_name);
//         }

//         $query->orderByDesc('members.id');

//         return datatables()->eloquent($query)

//             ->addIndexColumn()

//             ->addColumn('checkbox', function ($row) {
//                 return '<input type="checkbox" class="row-checkbox" data-id="'.$row->id.'">';
//             })

//             ->addColumn('device', function ($row) {

//                 $colors = [
//                     'Android Application' => 'red',
//                     'ios Application' => 'blue',
//                     'web' => 'green',
//                     'admin' => 'brown',
//                     'himrishta' => 'orange',
//                 ];

//                 $color = $colors[$row->register_through] ?? 'green';

//                 return $row->profile_id .
//                     '<sup style="color:' . $color . ';font-size:18px;font-weight:800">*</sup>';
//             })

//             ->addColumn('action', function ($row) use ($authUser) {

//                 $buttons = [];

//                 $buttons[] = '<a href="javascript:void(0)" 
//                     id="viewMember"
//                     data-id="'.$row->id.'"
//                     data-url="'.route('view-member',$row->id).'"
//                     class="small-action-button">
//                     <i class="feather icon-search"></i></a>';

//                 $buttons[] = '<a href="'.url('admin/edit-member/'.$row->id).'"
//                     target="_blank"
//                     class="small-action-button edit ml-2">
//                     <i class="feather icon-edit"></i></a>';

//                 if ($authUser->user_type == 1) {

//                     $buttons[] = '<a href="'.url('admin/print-profile/'.$row->id).'"
//                         target="_blank"
//                         class="small-action-button ml-2">
//                         <i class="feather icon-printer"></i></a>';
//                 }

//                 return implode('', $buttons);
//             })

//             ->rawColumns(['checkbox', 'device', 'action'])

//             ->make(true);
//     }

//     return view('admin.members.active-members', compact('users'));
// }
    // public function new_members(Request $request)
    // {
    //     $users = User::whereNotIn('user_type', [1, 5, 11])->get();
    //     if ($request->ajax()) {
    //         if (auth()->user()->user_type == 1 || auth()->user()->user_type == 11) {
    //             $query = Member::with(['plans'])->where('active', '')->orderBy('id', 'desc');
    //         } else {
    //             $query = Member::with(['plans'])
    //                 ->where('active', '')
    //                 ->where('assigned_to', auth()->user()->display_name)
    //                 ->orderBy('id', 'desc');
    //         }
    //         return datatables()->of($query)
    //             ->addIndexColumn()
    //             ->addColumn('checkbox', function ($row) {
    //                 return '<input type="checkbox" class="row-checkbox" data-id="'.$row->id.'">';
    //             })
    //             ->addColumn('action', function ($row) {
    //                 $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
    //                 $btn .= '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    
    //                 if (auth()->user()->user_type == 1) {
    //                     $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
    //                 }
                    
    //                 $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    
    //                 if (auth()->user()->user_type == 1) {
    //                     $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
    //                 }
                    
    //                 $btn .= '<a href="javascript:void(0)" data-url="'.route('idproof',$row->id).'" class="small-action-button ml-2"><i class="feather icon-credit-card"></i></a>';
    //                 $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
    //                 $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" title="Remark"></i></a>';
                    
    //                 return $btn;
    //             })
    //             ->addColumn('plan_name', function (Member $member) {
    //                 return $member->plans ? $member->plans->plan_name : 'No Plan';
    //             })
    //             ->addColumn('device', function ($row) {
    //                 if ($row->register_through == "Android Application") {
    //                     return $row->profile_id.'<sup style="color:red;font-size:18px;font-weight:800">*</sup>'; 
    //                 } elseif ($row->register_through == "ios Application") {
    //                     return $row->profile_id.'<sup style="color:blue;font-size:18px;font-weight:800">*</sup>'; 
    //                 } elseif ($row->register_through == "web") {
    //                     return $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*</sup>'; 
    //                 } elseif ($row->register_through == "admin") {
    //                     return $row->profile_id.'<sup style="color:brown;font-size:18px;font-weight:800">*</sup>'; 
    //                 } elseif ($row->register_through == "himrishta") {
    //                     return $row->profile_id.'<sup style="color:orange;font-size:18px;font-weight:800">*</sup>'; 
    //                 } else {
    //                     return $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*</sup>'; 
    //                 }
    //             })
    //             ->rawColumns(['checkbox', 'action', 'device'])
    //             ->make(true);
    //     }
    
    //     return view('admin.members.new-members', compact('users'));
    // }
    
public function new_members(Request $request)
{
    $users = Cache::remember('member_users', 3600, function () {
        return User::whereNotIn('user_type', [1, 5, 11])
            ->select('id', 'display_name')
            ->get();
    });

    if ($request->ajax()) {

        $authUser = auth()->user();

        $query = Member::query()
            ->leftJoin('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
            ->select(
                'members.id',
                'members.profile_id',
                'members.assigned_to',
                'members.full_name',
                'members.registration_date',
                'members.gender',
                'members.profile_completed',
                'members.active',
                'members.register_through',
                'membership_plans.plan_name'
            )
            ->where('members.active', '');

        if (!in_array($authUser->user_type, [1, 11])) {
            $query->where('members.assigned_to', $authUser->display_name);
        }

        $query->orderByDesc('members.id');

        return datatables()->eloquent($query)

            ->addIndexColumn()

            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="row-checkbox" data-id="'.$row->id.'">';
            })

            ->addColumn('device', function ($row) {

                $colors = [
                    'Android Application' => 'red',
                    'ios Application' => 'blue',
                    'web' => 'green',
                    'admin' => 'brown',
                    'himrishta' => 'orange',
                ];

                $color = $colors[$row->register_through] ?? 'green';

                return $row->profile_id .
                    '<sup style="color:' . $color . ';font-size:18px;font-weight:800">*</sup>';
            })

            ->addColumn('action', function ($row) use ($authUser) {

                $buttons = [];

                $buttons[] = '<a href="javascript:void(0)" 
                    id="viewMember"
                    data-id="'.$row->id.'"
                    data-url="'.route('view-member',$row->id).'"
                    class="small-action-button">
                    <i class="feather icon-search"></i></a>';

                $buttons[] = '<a href="'.url('admin/edit-member/'.$row->id).'"
                    target="_blank"
                    class="small-action-button edit ml-2">
                    <i class="feather icon-edit"></i></a>';

                if ($authUser->user_type == 1) {

                    $buttons[] = '<a href="'.url('admin/print-profile/'.$row->id).'"
                        target="_blank"
                        class="small-action-button ml-2">
                        <i class="feather icon-printer"></i></a>';
                }

                return implode('', $buttons);
            })

            ->rawColumns(['checkbox', 'device', 'action'])

            ->make(true);
    }

    return view('admin.members.new-members', compact('users'));
}
    
    public function get_member($id)
    {
        $profileCreatedFor = ProfileCreatedFor::all();
        $heights = Height::all();
        $countries = Countrie::all();
        $educations = Education::all();
        $employers = Employer::all();
        $occupations = Occupation::where('status',1)->get();
        $annualincomes = AnnualIncome::all();
        $mothertongues = MotherTongue::all();
        $religions = Religion::all();
        $casts = Cast::all();
        $maritalstatus = MaritalStatus::all();
        $plans = MembershipPlan::all();
        $users = User::where('user_type',3)->get();
        $member = Member::find($id);
        return view('admin.members.edit-member', compact(['member','profileCreatedFor','heights','countries','educations','employers','occupations','annualincomes','mothertongues','religions','casts','maritalstatus','plans','users']));
    }

    /*************Paid Members *****************/

    public function paid_members(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('active', ' ')->where('plan_id','!=',0)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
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
        return view('admin.members.paid-member');
    }

    public function expired_members(Request $request)
    {
        if ($request->ajax()) {
            $sdata = Member::with(['plans'])
                ->where('plan_id', '!=', '')
                ->where('plan_activation_date', '!=', '')
                ->get();
        
            $cdate = date('Y-m-d');
            $data = [];
        
            foreach ($sdata as $mdata) {
                if (empty($mdata->plan_activation_date) || empty($mdata->plans) || empty($mdata->plans->duration_days)) {
                    continue; // Skip iteration if data is missing
                }
        
                $pdate = $mdata->plan_activation_date;
                if (!strtotime($pdate)) {
                    continue; // Skip invalid dates
                }
        
                $days = $mdata->plans->duration_days;
        
                // Perform the date calculation
                $newdate = strtotime("+" . $days . " days", strtotime($pdate));
        
                if (strtotime($cdate) > $newdate) {
                    // Populate $data array
                    $data[] = [
                        'id' => $mdata->id ?? null,
                        'full_name' => $mdata->full_name ?? '',
                        'profile_id' => $mdata->profile_id ?? '',
                        'plan_name' => $mdata->plans->plan_name ?? '',
                        'photo' => $mdata->photo ?? '',
                        'plan_activation_date' => $mdata->plan_activation_date ?? '',
                    ];
                }
            }
    
            // Convert $data array to a collection before passing to DataTables
            return DataTables::of(collect($data)) // Convert to collection
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row['id'].'" data-url="'.route('view-member',$row['id']).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row['id']).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row['id']).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row['id']).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row['id']).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row['id']).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row['id']).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row['id'].'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('admin.members.expired-members');
    }


    public function inactive_members(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('active', 'No')->orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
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
        return view('admin.members.inactive-members');
    }

    public function banned_members(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('active', 'Banned')->orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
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
        return view('admin.members.banned-members');
    }

    public function free_members(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('active', 'Yes')->where('plan_id',0)->orderBy('id','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
                    return $btn;
                })
                ->addColumn('plan_name', function (Member $member) {
                    return $member->plans ? $member->plans->plan_name : 'No Plan';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.members.free-members');
    }

    public function store(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        
        $reg_date = Carbon::now();
        $birth_date_time = Carbon::parse($request->input('birth_date') . ' ' . $request->input('birth_time'))->format('Y-m-d H:i:s');
        $plan_activation_date = Carbon::parse($request->input('plan_activation_date'))->format('Y-m-d');
    
        // Process multi-select fields
        $looking_for = implode(',', (array) $request->input('looking_for', []));
        $partner_country = implode(',', (array) $request->input('partner_country', []));
        $partner_religion = implode(',', (array) $request->input('partner_religion', []));
        $partner_cast = implode(',', (array) $request->input('partner_cast', []));
        $partner_education = implode(',', (array) $request->input('partner_education', []));
        $partner_mothertongue = implode(',', (array) $request->input('partner_mothertongue', []));
        // $looking_for = implode(',', (array) $request->input('looking_for', []));
        // Prepare data for insertion
        $data = [
            'registration_date' => $reg_date,
            'password' => $request->input('password'),
            'full_name' => $request->input('full_name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('mobile_number'),
            'profile_created_for' => $request->input('profile_created_for'),
            'height' => $request->input('height'),
            'gender' => $request->input('gender'),
            'birth_place' => $request->input('birth_place'),
            'birth_date_time' => $birth_date_time,
            'about_me' => $request->input('about_me'),
            'any_disability' => $request->input('any_disability'),
            'religion' => $request->input('religion'),
            'alternate_number' => $request->input('alternate_number'),
            'whatsapp_number' => $request->input('whatsapp_number'),
            'mother_tongue' => $request->input('mother_tongue'),
            'cast' => $request->input('cast') === 'Other' ? $request->input('cast_other') : $request->input('cast'),
            'gotra' => $request->input('gotra'),
            'manglik' => $request->input('manglik'),
            'marital_status' => $request->input('marital_status'),
            'country_living_in' => $request->input('country'),
            'state_living_in' => $request->input('state'),
            'city_living_in' => $request->input('city'),
            'address_living_in' => $request->input('address_living_in'),
            'education' => $request->input('education') === 'Other' ? $request->input('education_other') : $request->input('education'),
            'employed_in' => $request->input('employed_in') === 'Other' ? $request->input('employed_in_other') : $request->input('employed_in'),
            'occupation' => $request->input('occupation') === 'Other' ? $request->input('occupation_other') : $request->input('occupation'),
            'designation' => $request->input('designation'),
            'annual_income' => $request->input('annual_income'),
            'family_status' => $request->input('family_status'),
            'family_type' => $request->input('family_type'),
            'father_name' => $request->input('father_name'),
            'father_occupation' => $request->input('father_occupation'),
            'mother_name' => $request->input('mother_name'),
            'mother_occupation' => $request->input('mother_occupation'),
            'no_of_brothers' => $request->input('no_of_brothers'),
            'no_of_sisters' => $request->input('no_of_sisters'),
            'married_brothers' => $request->input('married_brothers'),
            'married_sisters' => $request->input('married_sisters'),
            'about_family' => $request->input('about_family'),
            'looking_for' => $looking_for,
            'partner_age_from' => $request->input('partner_age_from'),
            'partner_age_to' => $request->input('partner_age_to'),
            'partner_country' => $partner_country,
            'partner_religion' => $partner_religion,
            'partner_cast' => $partner_cast,
            'partner_height_from' => $request->input('partner_height_from'),
            'partner_height_to' => $request->input('partner_height_to'),
            'partner_education' => $partner_education,
            'partner_mothertongue' => $partner_mothertongue,
            'partner_annual_income_from' => $request->input('partner_annual_income_from'),
            'partner_annual_income_to' => $request->input('partner_annual_income_to'),
            'no_of_child' => $request->input('no_of_child'),
            'plan_id' => $request->input('plan_id'),
            'plan_activation_date' => $plan_activation_date,
            'active' => $request->input('active'),
            'promoted' => $request->input('promoted'),
            'referral_code' => $request->input('referral_code'),
            'any_other_qualifications' => $request->input('any_other_qualification'),
            'about_my_career' => $request->input('about_my_career'),
            'about_my_education' => $request->input('about_my_education'),
            'organization_name' => $request->input('organization_name'),
            'job_location' => $request->input('job_location'),
            'member_type' => $request->input('member_type'),
            'diet' => $request->input('diet'),
            'is_smoking' => $request->input('is_smoking'),
            'is_drinking' => $request->input('is_drinking'),
            'is_trusted' => $request->input('is_trusted'),
            'profile_view_count' => $request->input('profile_view_count'),
            'relationship_manager' => $request->input('relationship_manager'),
            'horoscope_needed' => $request->input('horoscope_needed'),
            'register_through' => 'admin',
            'about_my_partner' => $request->input('about_my_partner')
        ];
    
        $data = array_filter($data, fn($value) => !is_null($value));
    
        $member = Member::create($data);
    
        // Handle referral agent
        if ($request->filled('referral_code')) {
            $agent = Agent::where('agent_code', $request->input('referral_code'))->first();
            if ($agent) {
                $membershipPlan = MembershipPlan::where('plan_id', $request->input('plan_id'))->first();
                if ($membershipPlan) {
                    AgentProfile::create([
                        'agent_id' => $agent->id,
                        'profile_id' => $member->id,
                        'plan_id' => $request->input('plan_id'),
                        'points' => $membershipPlan->points,
                        'paid' => 'No'
                    ]);
                }
            }
        }
    
        // Generate profile ID
        $profile_id = 10000 + $member->id;
        $member->update(['profile_id' => 'HIM' . $profile_id]);
        $this->updateProfileCompletion($member->id);
    
        // Handle profile ranges
        MemberProfileRange::where('member_id', $member->id)->delete();
        if ($request->filled('range_from')) {
            foreach ($request->input('range_from') as $index => $range_from) {
                MemberProfileRange::create([
                    'range_from' => $range_from,
                    'range_to' => $request->input('range_to')[$index],
                    'price' => $request->input('price')[$index],
                    'member_id' => $member->id
                ]);
            }
        }
    
        return redirect()->route('edit-member', $member->id)->with('success', 'Saved Successfully');
    }


    public function edit_member($id)
    {
        $profileCreatedFor = ProfileCreatedFor::all();
        $heights = Height::all();
        $countries = Countrie::all();
        $educations = Education::all();
        $employers = Employer::all();
        $occupations = Occupation::where('status',1)->get();
        $annualincomes = AnnualIncome::all();
        $mothertongues = MotherTongue::all();
        $religions = Religion::all();
        $casts = Cast::all();
        $maritalstatus = MaritalStatus::all();
        $plans = MembershipPlan::all();
        $users = User::where('user_type',3)->get();
        $member = Member::find($id);
        // dd($member);
        $states = State::where('country_id','1')->get();
        $cities = City::where('state_id',4006)->get();
        return view('admin.members.edit-member', compact(['member','profileCreatedFor','heights','countries','educations','employers','occupations','annualincomes','mothertongues','religions','casts','maritalstatus','plans','users','states','cities']));
    }
    
    public function update_photo(Request $request, $id)
    {
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $image = $request->file('photo');
            $member = Member::find($id);
            $imageName = 'member-photo-'.'-'.$id.'-'.time() . '.' . $image->getClientOriginalExtension();
            $originalImagePath = public_path('../../photos/photo/');
            $thumbnailImagePath = public_path('../../photos/photo/thumbnails');
        
            // Ensure directories exist
            if (!file_exists($originalImagePath)) {
                mkdir($originalImagePath, 0777, true);
            }
            if (!file_exists($thumbnailImagePath)) {
                mkdir($thumbnailImagePath, 0777, true);
            }
        
            // Move the uploaded image
            $image->move($originalImagePath, $imageName);
        
            // Create and save the thumbnail
            $thumbnail = Image::make($originalImagePath . '/' . $imageName)->resize(150, 150, function ($constraint) {
                $constraint->aspectRatio();
            });
            $thumbnail->save($thumbnailImagePath . '/' . $imageName, 60); 
        
            // Update member photo field
            $member->photo = $imageName;
            $member->save();
        
            return redirect()->route('edit-member', $id)->with('success', 'Saved Successfully');
        } else {
            return redirect()->route('edit-member', $id)->with('error', 'No valid photo uploaded');
        }

    }
    public function update_idproof(Request $request, $id)
    {
        $image = $request->file('document');
        $member = Member::find($id);
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $originalImagePath = public_path('../photos/idproofs/original');
        $thumbnailImagePath = public_path('../photos/idproofs/thumbnails');
        if (!file_exists($originalImagePath)) {
            mkdir($originalImagePath, 0777, true);
        }
        if (!file_exists($thumbnailImagePath)) {
            mkdir($thumbnailImagePath, 0777, true);
        }
        $image->move($originalImagePath, $imageName);
        $thumbnail = Image::make($originalImagePath . '/' . $imageName)->resize(150, 150, function ($constraint) {
            $constraint->aspectRatio();
        });
        $thumbnail->save($thumbnailImagePath . '/' . $imageName, 60); // Save with 60% quality to reduce file size
        $member->id_proof = $imageName;
        $member->save();
        return redirect()->route('edit-member',$id)->with('success', 'Saved Successfully');
    }

    public function update_member(Request $request,$id)
    {
        // dd($request);
        $member = Member::find($id);
        $birthDateTime = $request->birth_date . ' ' . $request->birth_time;
        $remarks = implode(', ', $request->remark);
        $data = $request->all(); // Get all inputs
        $data['birth_date_time'] = $birthDateTime;
        $data['remarks'] = $remarks;
        $data['partner_cast'] = is_array($request->partner_cast ) ? implode(",",$request->partner_cast) : $request->partner_cast ;
        $data['partner_religion'] = is_array($request->partner_religion ) ? implode(",",$request->partner_religion) : $request->partner_religion;
        $data['partner_country'] = is_array($request->partner_country ) ? implode(',',$request->partner_country) : $request->partner_country;
        $data['partner_education'] = is_array($request->partner_education ) ? implode(",",$request->partner_education) : $request->partner_education;
        
        unset($data['birth_date'], $data['birth_time'], $data['remark']);
        // dd($data);
        if($member->update($data)){
            // dd($member);
            $this->updateProfileCompletion($id);
            $this->saveUserLog($member->profile_id);
            session()->flash('member_success', 'Member details updated successfully!');
             return redirect()->route('edit-member',$id);
        }
        
    }
    
    public function updateProfileCompletion($member_id)
    {
        $columns = [
            'full_name', 'email', 'mobile_number', 'birth_date_time', 'height', 'weight', 'gender', 
            'birth_place', 'religion', 'mother_tongue', 'cast', 'manglik', 'marital_status', 'education', 
            'employed_in', 'occupation', 'designation', 'annual_income', 'country_living_in', 
            'state_living_in', 'city_living_in', 'address_living_in', 'family_type', 'family_status', 
            'father_name', 'father_occupation', 'mother_name', 'mother_occupation', 'no_of_brothers', 
            'no_of_sisters', 'married_brothers', 'married_sisters', 'about_family', 'about_me', 
            'looking_for', 'partner_age_from', 'partner_age_to', 'partner_country', 'partner_religion', 
            'partner_cast', 'partner_height_from', 'partner_height_to', 'partner_education', 
            'partner_mothertongue', 'partner_annual_income_from', 'partner_annual_income_to', 
            'id_proof', 'photo', 'plan_id', 'plan_activation_date'
        ];
    
        // Fetch the member data
        $member = Member::find($member_id);
    // dd($member);
        if (!$member) {
            return response()->json(['error' => 'Member not found'], 404);
        }
    
        $total = count($columns);
        $notempty = 0;
    
        foreach ($columns as $column) {
            if (!empty($member->$column)) {
                $notempty++;
            }
        }
    
        $percentage = ($total > 0) ? round(($notempty / $total) * 100, 0) : 0;
        $member->profile_completed = $percentage;
        $member->save();
        return true;
    }

    public function saveUserLog($memberid){
        $log = new EmployeeActivityLog();
        $log->user = auth()->user()->display_name;
        $log->profile_id = $memberid;
        $log->action = "Edit Profile of profileID ".$memberid;
        $log->save();
        return true;
    }

    public function misc_member($id)
    {
        $member = Member::find($id);
        $plan_id = $member->plan_id; 
        $membershiptypes = MembershipType::all();
        $membershipplan = MembershipPlan::find($plan_id);
        if($membershipplan->membership_type == 0){
            $membershipplan->membership_type = 3;
        }
        $ranges = MemberProfileRange::where('member_id',$id)->get();
        $selectedmembershipType = MembershipType::where('id',$membershipplan->membership_type)->first();
        $plans = MembershipPlan::where('membership_type',$selectedmembershipType->id)->get();
        $users = User::where('user_type',3)->get();
        $wallet = Memberwallet::where('member_id', $id)->latest()->first();
        return view('admin.members.misc-member',compact(['member','membershiptypes','selectedmembershipType','plans','users','wallet','ranges']));
    }

    public function store_misc(Request $request, $id)
    {
        $member_id = $id;
        // dd($request->input());
        $plan_id = $request->input('membership_plan');
        $plan_activation_date = date('Y-m-d', strtotime($request->input('plan_activation_date')));
        $active = $request->input('active');
        $profile_view_count = $request->input('profile_view_count');
        $wallet_amount = $request->input('wallet_amount');
        $relationship_manager = $request->input('relationship_manager');
        $active_number = $request->input('activation_number');
        $email = $request->email;
        $mobile = $request->mobile_number;
        $password = $request->password;
        $hidden = $request->profile_hide;
        
        $lastActivationNumber = Member::max('activation_number') ?? 0;
        $ac_number = ($active === "Yes") ? $lastActivationNumber + 1 : 0;

        // Update member data
        $member = Member::find($member_id);
        $date1 = Carbon::parse($plan_activation_date);
        $date2 = Carbon::parse($member->plan_activation_date);
        if ($member) {
            if($member->activation_number && $date1->eq($date2)){
                $member->update([
                    'active' => $active,
                    'profile_view_count' => $profile_view_count,
                    'relationship_manager' => $relationship_manager,
                    'plan_id' => $plan_id,
                    // 'activation_number' => $ac_number,
                    'email' => $email,
                    'mobile_number' => $mobile,
                    'password' => $password,
                    'profile_hide' => $hidden
                ]);
            }else{
                $member->update([
                    'active' => $active,
                    'profile_view_count' => $profile_view_count,
                    'relationship_manager' => $relationship_manager,
                    'plan_id' => $plan_id,
                    'plan_activation_date' => $plan_activation_date,
                    'activation_number' => $ac_number,
                    'email' => $email,
                    'mobile_number' => $mobile,
                    'password' => $password,
                    'profile_hide' => $hidden
                ]);
            }
        }
        // Handle member profile ranges
        $range_froms = $request->input('range_from', []);
        $range_tos = $request->input('range_to', []);
        $prices = $request->input('price', []);

        // Delete existing ranges for the member
        MemberProfileRange::where('member_id', $member_id)->delete();

        // Insert or update profile ranges
        foreach ($range_froms as $index => $range_from) {
            $range_to = $range_tos[$index];
            $price = $prices[$index];

            MemberProfileRange::updateOrCreate(
                ['member_id' => $member_id, 'range_from' => $range_from],
                ['range_to' => $range_to, 'price' => $price]
            );
        }

        // Update member wallet balance
        $memberWallet = MemberWallet::orderBy('id', 'desc')->firstOrNew(['member_id' => $member_id]);
        // dd($memberWallet);
        // if()
        $blnc=  $memberWallet->wallet_balance;
        $amount = new MemberWallet();
        $amount->wallet_balance = $wallet_amount;
        $amount->amount_added = $wallet_amount;
        $amount->added_by = 'Admin';
        $amount->member_id = $member_id;
        $amount->save();

        $mlogs = Memberlog::where(['member_id' => $member_id, 'purpose'=> $relationship_manager, 'skey'=>'Relationship Manager'])->count();
        if($mlogs == 0){
            $log = new Memberlog();
            $log->skey = 'Relationship Manager';
            $log->purpose = $relationship_manager;
            $log->user = $relationship_manager;
            $log->member_id = $member_id;
            $log->assigned_date = date('Y-m-d H:i:s');
            $log->save();
        }
        session()->flash('misc', 'Member details updated successfully!');
        return redirect()->route('misc-member',$id);
    
    }

    public function viewMember($id)
    {
        $member = Member::find($id); 
        $memberlogs = Memberlog::where(['member_id'=> $id, 'skey'=> 'Assigned Remarks'])->get();
        $rmlogs = Memberlog::where(['member_id'=> $id, 'skey'=> 'Relationship Manager'])->get();
        $rmmemberlogs = Memberlog::where(['member_id'=> $id, 'skey'=> 'RM Remarks'])->get();
        $assignto = Memberlog::where(['member_id'=> $id, 'skey'=> 'assigned_to'])->get();
        $payment = Payment::where('member_id',$id)->first();
        $wallet = MemberWallet::select('amount_added', 'added_by', 'created_at')
            ->where('member_id', $id)
            ->where('amount_added', '!=', 0) // Add condition to filter amount_added
            ->get();
        // $walletAmnt = MemberWallet::where('member_id', $id)->latest()->first();
        $walletAmnt = MemberWallet::where('member_id', $id)->orderBy('id', 'DESC')->first();
        $shortlists = Member::select('members.*', 'short_listed.created_at')
            ->join('short_listed', 'members.id', '=', 'short_listed.profile_id')
            ->where('short_listed.member_id', $id)
            ->get();
            
        $viewed = Member::select('members.*', 'profile_viewed.created_at')
            ->join('profile_viewed', 'members.id', '=', 'profile_viewed.viewed_profile_id')
            ->where('profile_viewed.member_id', $id)
            ->get();
    
        $contacts = Member::select('members.*', 'viewed_contacts.viewed_date')
            ->join('viewed_contacts', 'members.id', '=', 'viewed_contacts.profile_id')
            ->where('viewed_contacts.member_id', $id)
            ->get();

        $whos = Member::select('members.*', 'profile_viewed.created_at')
        ->join('profile_viewed', 'members.id', '=', 'profile_viewed.member_id')
        ->where('profile_viewed.viewed_profile_id', $id)
        ->get();
        
        $pints = Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.profile_id')
            ->where('sent_interests.member_id', $id)
            ->where('sent_interests.status', 0)
            ->get();
            
        $aints = Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.profile_id')
            ->where('sent_interests.member_id', $id)
            ->where('sent_interests.status', 1)
            ->get();
       
        $rints = Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.profile_id')
            ->where('sent_interests.member_id', $id)
            ->where('sent_interests.status', 2)
            ->get();
        
        $repints =  Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.member_id')
            ->where('sent_interests.profile_id', $id)
            ->where('sent_interests.status', 0)
            ->get();
        $reaints = Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.member_id')
            ->where('sent_interests.profile_id', $id)
            ->where('sent_interests.status', 1)
            ->get();
        
        $rerints = Member::select('members.*', 'sent_interests.created_at')
            ->join('sent_interests', 'members.id', '=', 'sent_interests.member_id')
            ->where('sent_interests.profile_id', $id)
            ->where('sent_interests.status', 2)
            ->get();
        return view('layouts.modal-container',compact(['assignto','rmlogs','member','shortlists','viewed','contacts','whos','pints','aints','rints','repints','reaints','rerints','memberlogs','payment','wallet','rmmemberlogs','walletAmnt']));
    }

    public function printMember($id)
    {
        $member = Member::find($id);      
        return view('admin.members.print-profile',compact(['member']));
    }

    public function memberPhotos($id)
    {
        $member = Member::find($id);
        $gallery = MemberPhotos::where('member_id',$id)->get();
        return view('admin.members.member-photos',compact(['member','gallery']));
    }

    public function idproof($id)
    {
        $member = Member::find($id);
        return response()->json($member);
    }

    public function deleteMember($id)
    {
        try {
            $staff_id = auth()->user()->id;
            if($staff_id == 1){
                $user = Member::findOrFail($id); 
                $gallery = Memberphotos::where('member_id',$id)->get();
                $imageName = $user->photo; 
                $idproof = $user->id_proof;
                $user->photo = ''; 
                $user->id_proof = '';
                $user->active = 'deleted';
                $user->save();
                if ($imageName) {
                    $filePath = public_path('../photos/photo/' . $imageName);
                    if (file_exists($filePath)) {
                        unlink($filePath); 
                    }
    
                    $idPath = public_path('../photos/idproof/' . $imageName);
                    if (file_exists($idPath)) {
                        unlink($idPath); 
                    }
    
                    foreach ($gallery as $image) {
                        if (file_exists(public_path('../photos/photo_gallery/' . $imageName))) {
                            unlink(public_path($image));
                        }
                    }
    
                    return response()->json(['message' => 'Image deleted successfully'], 200);
                }
            }else{
                $user = Member::findOrFail($id); 
                $user->profile_hide = 'Yes';
                $user->save();
                $delrequest = new DeleteProfile();
                $delrequest->user_id = $user->id;
                $delrequest->request_by = $staff_id;
                $delrequest->date = date('m-d-Y');
                $delrequest->status = 0;
                $delrequest->save();
            }

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete image: ' . $e->getMessage()], 500);
        }
    }

    public function saveRemark(Request $request){
        
        $id = $request->input('my_member_id');
        if(isset($id)){
            $remark = $request->input('remark');
            $member = Member::find($id);
            $member->remarks = $remark;
            
            $log = new MemberLog();
            if($member->active == 'Yes'){
                $log->skey = "RM Remarks";
            }else{
               $log->skey = "Assigned Remarks"; 
            }
            $log->user = auth()->user()->display_name;
            $log->purpose = auth()->user()->display_name.'--'.$request->input('remark');
            $log->member_id = $member->id;
            $log->assigned_date = date('Y-m-d H:i:s');
            $log->save();
            if($log->save()){
                // return redirect()->route('active-members')->with('success', 'Saved Successfully');
                return true;
            }
        }
    }

    public function assignStaff(Request $request)
    {
        $memberIds = explode(',', $request->input('member_id'));
        $staff = $request->input('staff');

        Member::whereIn('id', $memberIds)->update(['assigned_to' => $staff]);
        
        $data = [];

        foreach ($memberIds as $memberId) {
            $data[] = [
                'member_id' => trim($memberId),
                'skey' => 'assigned_to',
                'purpose' => $staff,
                'assigned_date' => date('Y-m-d H:i:s')
            ];
        }

    // Insert data into the database
        Memberlog::insert($data);
        return redirect()->route('new-members')->with('success', 'Saved Successfully');
    }

    public function deletePhoto($id)
    {
        $user = Member::findOrFail($id);
        if ($user->photo) {
            $photoPath = public_path('../photos/photo/' . $user->photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
            $user->update(['photo' => '']);
        }
        return response()->json(['success' => 'Photo deleted successfully']);
    }

    public function deleteGalleryPhoto($id)
    {
        $user = MemberPhotos::findOrFail($id);
        if ($user->photo) {
            $photoPath = public_path('../../photos/photo-gallery/' . $user->photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
            $user->delete();
        }
        return response()->json(['success' => 'Photo deleted successfully']);
    }

    public function add_gallery_photo(Request $request)
    {
        if ($request->hasFile('document') && $request->file('document')->isValid()) {
            $image = $request->file('document');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $originalImagePath = public_path('../../photos/photo_gallery/');
            
            // dd($originalImagePath);
            if (!file_exists($originalImagePath)) {
                mkdir($originalImagePath, 0777, true);
            }
            $image->move($originalImagePath, $imageName);
            $thumbnail = Image::make($originalImagePath . '/' . $imageName)->resize(1000, 1000, function ($constraint) {
                $constraint->aspectRatio();
            });
            $thumbnail->save($originalImagePath . '/' . $imageName, 60); 
            $photos = new MemberPhotos();
            $photos->photo = $imageName;
            $photos->member_id = $request->input('member_id');
            $photos->photo_approved = 'Yes';
            $photos->save();
            return redirect()->route('member-photos',$request->input('member_id'))->with('success', 'Saved Successfully');
        }
    }

    public function photo_approval(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::select([
                'members.*',
                'membership_plans.plan_name',
                DB::raw("DATE_FORMAT(birth_date_time, '%d-%m-%Y %h:%i %p') AS birthdatetime")
            ])
            ->join('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
            ->where(function ($query) {
                $query->where('members.photo_approved', '!=', 'Yes')
                        ->where('members.photo_approved', '!=', 'No')
                      ->where('members.photo', '!=', '');
            })
            // ->orWhereIn('members.id', function ($subQuery) {
            //     $subQuery->select('member_id')
            //              ->from('member_photos')
            //              ->where('photo_approved', '!=', 'Yes');
            // })
            ->orderBy('members.profile_id', 'DESC')
            ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-checkbox" data-id="'.$row->id.'">';
                })
                ->addColumn('action', function ($row) {
                    $buttons = '';
                    // if ($row->photo_approved != 'Yes') {
                    //     $buttons .= '<a href="#" class="small-action-button" onclick="approvePhoto(' . $row->id . ');"><i class="fas fa-check-circle"></i></a>';
                    // }
                    $buttons .= '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    // $buttons .= '<a href="#" class="small-action-button" onclick="deletePhoto(' . $row->id . ');"><i class="fas fa-times"></i></a>';
                    return $buttons;
                })
    
                ->addColumn('photo', function ($row) {
                    $photo = !empty(trim($row->photo)) 
                             ? $row->photo 
                             : (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
                    return '<img class="member-thumb" width="100px" height="100px" src="https://himrishtey.com/photos/photo/'.$photo.'" />';
                })
                
                ->addColumn('plan_name', function (Member $member) {
                    return $member->plans ? $member->plans->plan_name : 'No Plan';
                })
                ->rawColumns(['action','photo','checkbox'])
                ->make(true);
        }

        return view('admin.members.photo-approval'); 
    }

    public function approvePhoto(Request $request)
    {
        $memberIds = explode(',', $request->input('ids'));
        Member::whereIn('id', $memberIds)->update(['photo_approved' => 'Yes']);
        return response()->json(['success' => true, 'message' => 'Photo approved successfully']);
    }

    public function disapprovePhoto(Request $request)
        {
            $memberIds = explode(',', $request->input('ids'));
            Member::whereIn('id', $memberIds)->update(['photo' => '']);
            return response()->json(['success' => true, 'message' => 'Photo Rejected successfully']);
        }
    // public function disapprovePhoto(Request $request)
    // {
    //     $id = $request->id;
    //     $member = Member::find($id);
    //     if (!$member) {
    //         return response()->json(['success' => false, 'message' => 'Member not found'], 404);
    //     }
    //     // if ($member->photo && file_exists(public_path('../photos/photo/' . $member->photo))) {
    //     //     unlink(public_path('../photos/photo/' . $member->photo));
    //     //     $member->photo = null; 
    //     // }
    //     $member->photo = '';
    //     $member->photo_approved = 'No';
    //     $member->save();

    //     return response()->json(['success' => true, 'message' => 'Photo deleted and approval status updated successfully']);
    // }

    public function getProfileDeleteRequests(Request $request)
    {
        if ($request->ajax()) {
            $deleteRequests = DB::table('delete_profile_request')
                ->join('users', 'delete_profile_request.request_by', '=', 'users.id')
                ->join('members', 'members.id', '=', 'delete_profile_request.user_id')
                ->select([
                    'delete_profile_request.id',
                    'delete_profile_request.date as request_date',
                    'users.username as requested_by',
                    'members.full_name',
                    'members.gender',
                    'members.photo',
                    'members.photo_approved',
                    'members.plan_id',
                    'members.id as member_id',
                ])
                ->whereNotNull('delete_profile_request.request_by')
                ->where('delete_profile_request.status', 0)
                ->get();

            return DataTables::of($deleteRequests)
                ->addIndexColumn()
                ->addColumn('photo', function ($row) {
                    $photo = $row->photo ?: (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
                    $approvePhotoButton = ($row->photo_approved != 'Yes' && $row->photo)
                        ? '<a id="approve-photo-' . $row->id . '" href="#" onclick="approvePhoto(' . $row->id . ');"><i class="fas fa-check-circle"></i></a>'
                        : '';
                    return '<img class="member-thumb"  width="100px" height="100px" src="https://himrishtey.com/photos/photo/' . $photo . '" />' . $approvePhotoButton;
                })
                ->addColumn('profile_id', function ($row) {
                    return 'HIM' . (10000 + $row->member_id);
                })
                ->addColumn('plan', function ($row) {
                    $plans = [
                        2 => 'SILVER',
                        12 => 'SILVER+',
                        19 => 'GOLD',
                        20 => 'GOLD+',
                    ];
                    return $plans[$row->plan_id] ?? 'FREE';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="' . $row->member_id . '" data-status="2" class="small-action-button action">Reject</a>';
                    return $btn;
                })
                ->rawColumns(['photo', 'action'])
                ->make(true);
        }

        return view('admin.members.delete-requests');
    }
    
    public function get_logs(Request $request, $id)
    {
        $data['member'] = Member::find($id);
        $data['interest'] = SentInterest::where('member_id',$id)->get();
        $data['payment'] = Payment::where('member_id',$id)->first();
        return view('layouts.modal-logs',compact(['data']));
    }
    
    public function staff_viewed_contact(Request $request)
    {
        $staff = $request->input('staff');
        $full_name = $request->input('full_name');
        $profile_id = $request->input('profile_id');
        $existingRecord = StaffviewedContact::where('staff', $staff)
            ->where('profile_id', $profile_id)
            ->first();

        if (!$existingRecord) {
            $staffViewedContact = new StaffviewedContact();
            $staffViewedContact->staff = $staff;
            $staffViewedContact->member_name = $full_name;
            $staffViewedContact->profile_id = $profile_id;
            $staffViewedContact->created_at = now();
            $staffViewedContact->save();

            return response()->json(['success' => 'Record added successfully!']);
        } else {
            // Record already exists
            return response()->json(['message' => 'Record already exists.']);
        }
        
    }
    
    
    public function all_new_members(Request $request)
    {
        if ($request->ajax()) {
                $data = Member::with(['plans'])->where('active', '')->orderBy('id', 'desc')->get();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('device', function($row){
                    if($row->register_through == "Android Application"){
                        $device = $row->profile_id.'<sup style="color:red;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }elseif($row->register_through == "ios Application"){
                        $device = $row->profile_id.'<sup style="color:blue;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }elseif($row->register_through == "web"){
                        $device = $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }elseif($row->register_through == "admin"){
                         $device = $row->profile_id.'<sup style="color:brown;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }elseif($row->register_through == "himrishta"){
                         $device = $row->profile_id.'<sup style="color:orange;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }else{
                        $device = $row->profile_id.'<sup style="color:green;font-size:18px;font-weight:800">*<sup>'; 
                        return $device;
                    }
                    // return $device;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
                    return $btn;
                })
                ->rawColumns(['device','action'])
                ->make(true);
        }
        return view('admin.members.all-new-members');
    }
    
    public function hidden_members(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::with(['plans'])->where('profile_hide', 'yes')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" id="viewMember" data-id="'.$row->id.'" data-url="'.route('view-member',$row->id).'" class="small-action-button"><i class="feather icon-search"></i></a>';
                    $btn .=  '<a href="'.url('admin/edit-member/'.$row->id).'" target="_blank" class="small-action-button edit ml-2"><i class="feather icon-edit"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/print-profile/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-printer"></i></a>';
                    }
                    $btn .= '<a href="'.url('admin/member-photos/'.$row->id).'" target="_blank"  class="small-action-button ml-2"><i class="feather icon-image"></i></a>';
                    if(auth()->user()->user_type == 1){
                    $btn .= '<a href="'.url('admin/misc-member/'.$row->id).'" target="_blank" class="small-action-button ml-2"><i class="feather icon-bookmark"></i></a><br>';
                    }
                    $btn .= '<a href="javascript:void(0)"  data-url="'.route('idproof',$row->id).'"  class="small-action-button ml-2 "><i class="feather icon-credit-card"></i></a>';
                    // if(auth()->user()->user_type == 1){
                    $btn .= '<a href="javascript:void(0)" data-url="'.url('admin/delete-member',$row->id).'" id="deleteMember" class="small-action-button ml-2"><i class="feather icon-delete"></i></a>';
                    // }
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" id="remarkMember" class="small-action-button ml-2"><i class="feather icon-message-circle" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remark"></i></a>';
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
        return view('admin.members.hidden-member');
    }

    public function bulkDelete(Request $request)
{
    $ids = $request->ids;

    if (!empty($ids)) {
        // Update status instead of deleting
        Member::whereIn('id', $ids)->update(['status' => 'deleted']);

        return response()->json([
            'success' => true,
            'message' => 'Selected members marked as deleted successfully.'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'No members selected.'
    ]);
}


}