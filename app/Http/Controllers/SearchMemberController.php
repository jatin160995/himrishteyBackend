<?php

namespace App\Http\Controllers;
use App\Models\Member;
use App\Models\MembershipPlan;
use Yajra\DataTables\DataTables;
use DB;
use App\Models\Cast;
use App\Models\Height;
use App\Models\Religion;
use App\Models\MotherTongue;
use App\Models\MaritalStatus;
use App\Models\Education;
use App\Models\Employer;
use App\Models\AnnualIncome;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\FamilyStatus;
use DateTime;
use App\Models\ProfileViewed;
use App\Models\ViewedContact;
use App\Models\City;
class SearchMemberController extends Controller
{
    public function index()
    {
        return view('admin.members.search-member');
    }


    public function get_members(Request $request)
    {
        $query = Member::select(
            'members.*',
            'membership_plans.plan_name',
            DB::raw("DATE_FORMAT(registration_date,'%d-%m-%Y %h:%i %p') AS registrationdate"),
            DB::raw("DATE_FORMAT(birth_date_time,'%d-%m-%Y %h:%i %p') AS birthdatetime")
        )
        ->join('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
        ->where('active', '!=', 'Banned') 
        ->where('active', '!=', 'deleted');
         $columns = ['photo', 'profile_id', 'registration_date', 'full_name', 'gender', 'profile_completed'];
        $orderColumnIndex = $request->input('order.0.column', 2); // Default to 'registration_date'
        $orderDir = $request->input('order.0.dir', 'desc'); // Default order direction
    
        if (isset($columns[$orderColumnIndex])) {
            $query->orderBy($columns[$orderColumnIndex], $orderDir);
        }
        if ($request->has('customsearch') && !empty($request->input('customsearch'))) {
            $search = $request->input('customsearch'); 
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('profile_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhere('alternate_number', 'like', "%{$search}%")
                    ->orWhere('gender', 'like', "%{$search}%")
                    ->orWhere('birth_place', 'like', "%{$search}%")
                    ->orWhere('religion', 'like', "%{$search}%")
                    ->orWhere('mother_tongue', 'like', "%{$search}%")
                    ->orWhere('cast', 'like', "%{$search}%")
                    ->orWhere('sub_cast', 'like', "%{$search}%")
                    ->orWhere('gotra', 'like', "%{$search}%")
                    ->orWhere('marital_status', 'like', "%{$search}%")
                    ->orWhere('education', 'like', "%{$search}%")
                    ->orWhere('employed_in', 'like', "%{$search}%")
                    ->orWhere('occupation', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('annual_income', 'like', "%{$search}%")
                    ->orWhere('country_living_in', 'like', "%{$search}%")
                    ->orWhere('state_living_in', 'like', "%{$search}%")
                    ->orWhere('city_living_in', 'like', "%{$search}%")
                    ->orWhere('address_living_in', 'like', "%{$search}%")
                    ->orWhere('family_type', 'like', "%{$search}%")
                    ->orWhere('family_status', 'like', "%{$search}%")
                    ->orWhere('father_name', 'like', "%{$search}%")
                    ->orWhere('mother_name', 'like', "%{$search}%")
                    ->orWhere('looking_for', 'like', "%{$search}%");
            });
        } elseif ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('profile_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhere('alternate_number', 'like', "%{$search}%")
                    ->orWhere('gender', 'like', "%{$search}%")
                    ->orWhere('birth_place', 'like', "%{$search}%")
                    ->orWhere('religion', 'like', "%{$search}%")
                    ->orWhere('mother_tongue', 'like', "%{$search}%")
                    ->orWhere('cast', 'like', "%{$search}%")
                    ->orWhere('sub_cast', 'like', "%{$search}%")
                    ->orWhere('gotra', 'like', "%{$search}%")
                    ->orWhere('marital_status', 'like', "%{$search}%")
                    ->orWhere('education', 'like', "%{$search}%")
                    ->orWhere('employed_in', 'like', "%{$search}%")
                    ->orWhere('occupation', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('annual_income', 'like', "%{$search}%")
                    ->orWhere('country_living_in', 'like', "%{$search}%")
                    ->orWhere('state_living_in', 'like', "%{$search}%")
                    ->orWhere('city_living_in', 'like', "%{$search}%")
                    ->orWhere('address_living_in', 'like', "%{$search}%")
                    ->orWhere('family_type', 'like', "%{$search}%")
                    ->orWhere('family_status', 'like', "%{$search}%")
                    ->orWhere('father_name', 'like', "%{$search}%")
                    ->orWhere('mother_name', 'like', "%{$search}%")
                    ->orWhere('looking_for', 'like', "%{$search}%");
            });
        }
            
        
        return DataTables::of($query)
            ->addColumn('action', function($row) {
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


    public function advance_search(Request $request)
    {
         $data['casts'] = Cast::all();
        $data['height'] = Height::all();
        $data['religions'] = Religion::all();
        $data['mothertongues'] = MotherTongue::all();
        $data['maritalstatus'] = MaritalStatus::all();
        $data['educations'] = Education::all();
        $data['employers'] = Employer::all();
        $data['incomes'] = AnnualIncome::all();
        $data['status'] = FamilyStatus::all();
        $data['cities'] = City::where('state_id',4006)->get();
 
        return view('admin.members.advance-search')->with(['data'=>$data]);
    }
    
    public function advance_search_result(Request $request)
    {

        if ($request->ajax()) {
            $query = Member::select(
                'members.*',
                'membership_plans.plan_name',
                DB::raw("DATE_FORMAT(registration_date,'%d-%m-%Y %h:%i %p') AS registrationdate"),
                DB::raw("DATE_FORMAT(birth_date_time,'%d-%m-%Y %h:%i %p') AS birthdatetime")
            )
            ->join('membership_plans', 'membership_plans.id', '=', 'members.plan_id')
            ->where('active', '!=', 'Banned') 
            ->where('active','!=', 'deleted')
            ->orderBy('members.id', 'DESC'); 
            if ($request->has('profile_id') && $request->input('profile_id') !== null) {
                $search = $request->input('profile_id');
                $query->where('profile_id', $search);
            }
            if ($request->has('age_from') && $request->has('age_to') && $request->input('age_from') !== null && $request->input('age_to') !== null) {
                
                $ageFrom = $request->input('age_from');
                $ageTo = $request->input('age_to');
                if ($ageFrom <= $ageTo) {
                    $dateTo = Carbon::now()->subYears($ageFrom)->toDateString();
                    $dateFrom = Carbon::now()->subYears($ageTo)->toDateString();
            
                    $query->whereBetween('birth_date_time', [$dateFrom, $dateTo]);
                } else {
                    $query->whereRaw('1=0'); 
                }
            
            } elseif ($request->has('age_from') && $request->input('age_from') !== null ) {
                $ageFrom = $request->input('age_from');
                $dateTo = Carbon::now()->subYears($ageFrom)->toDateString();
                $query->where('birth_date_time', '<=', $dateTo);
            
            } elseif ($request->has('age_to') && $request->input('age_to') !== null) {
                $ageTo = $request->input('age_to');
                $dateFrom = Carbon::now()->subYears($ageTo)->toDateString();
                $query->where('birth_date_time', '>=', $dateFrom);
            }
            if ($request->has('gender') && $request->input('gender') !== null) {
                $gender = $request->input('gender');
                $query->where('gender', $gender);
            }
            if ($request->has('height_from') && $request->has('height_to') && $request->input('height_from') !== null && $request->input('height_to') !== null) {
                $heightFrom = $request->input('height_from');
                $heightTo = $request->input('height_to');
            
                if ($heightFrom <= $heightTo) {
                    $query->whereBetween('height', [$heightFrom, $heightTo]);  
                } else {
                    $query->whereRaw('1=0'); 
                }
            
            } elseif ($request->has('height_from') && $request->input('height_from') !== null) {
                $heightFrom = $request->input('height_from');
                $query->where('height', '>=', $heightFrom); 
            
            } elseif ($request->has('height_to') && $request->input('height_to') !== null) {
                $heightTo = $request->input('height_to');
                $query->where('height', '<=', $heightTo); 
            }
            
            // if ($request->has('annual_income') && $request->input('annual_income') !== null) {
            //     $annual_income = $request->input('annual_income');
            //     $query->where('annual_income','>=', $annual_income);
            // }
            // if ($request->has('annual_income_to') && $request->input('annual_income_to') !== null) {
            //     $annual_income_to = $request->input('annual_income_to');
            //     $query->where('annual_income','<=', $annual_income_to);
            // }
            
            // if ($request->has('annual_income') && $request->input('annual_income') !== null && 
            //         $request->has('annual_income_to') && $request->input('annual_income_to') !== null) {
            //         $annual_income = $request->input('annual_income');
            //         $annual_income_to = $request->input('annual_income_to');
            //         $query->whereBetween('annual_income', [$annual_income, $annual_income_to]);
            // }
            if ($request->filled('annual_income') && $request->filled('annual_income_to')) {

                // Extract numeric part from request inputs
                $from = (int) trim(explode(' ', $request->annual_income)[0]);      // "20 lakh" → 20
                $to   = (int) trim(explode(' ', $request->annual_income_to)[0]);   // "30 lakh" → 30
            
                $query->whereRaw(
                    "CAST(TRIM(SUBSTRING_INDEX(annual_income, ' ', 1)) AS UNSIGNED) BETWEEN ? AND ?",
                    [$from, $to]
                );
            }

            if ($request->has('religions')  && $request->input('religions') !== null) { 
                $religions = $request->input('religions');
            
                if (is_array($religions)) { 
                    $query->whereIn('religion', $religions);
                } else {
                    Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            if ($request->has('casts')  && $request->input('casts') !== null) { 
                $casts = $request->input('casts');
            
                if (is_array($casts)) { 
                    $query->whereIn('cast', $casts);
                } else {
                    Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            if ($request->has('mother_tongue') && $request->input('mother_tongue') !== null) {
                $mother_tongue = $request->input('mother_tongue');
                $query->where('mother_tongue', $mother_tongue);
            }
            if ($request->has('manglik') && $request->input('manglik') !== null) {
                $manglik = $request->input('manglik');
                $query->where('manglik', $manglik);
            }
            // if ($request->has('marital_status') && $request->input('marital_status') !== null) {
            //     $marital_status = $request->input('marital_status');
            //     $query->where('marital_status', $marital_status);
            // }
            if ($request->has('marital_status')  && $request->input('marital_status') !== null) { 
                $marital_status = $request->input('marital_status');
            
                if (is_array($marital_status)) { 
                    $query->whereIn('marital_status', $marital_status);
                } else {
                    // Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            // if ($request->has('city') && $request->input('city') !== null) {
            //     $city = $request->input('city');
            //     $query->where('birth_place', $city);
            // }
            
            if ($request->has('city')  && $request->input('city') !== null) { 
                $cities = $request->input('city');
            
                if (is_array($cities)) { 
                    $query->whereIn('city_living_in', $cities);
                } else {
                    Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            if ($request->has('education')  && $request->input('education') !== null) { 
                $educations = $request->input('education');
            
                if (is_array($educations)) { 
                    $query->whereIn('education', $educations);
                } else {
                    Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            if ($request->has('employed')  && $request->input('employed') !== null) { 
                $employeds = $request->input('employed');
            
                if (is_array($employeds)) { 
                    $query->whereIn('employed_in', $employeds);
                } else {
                    Log::warning('Religions input is not an array.');
                    $query->whereRaw('1=0');
                }
            }
            if ($request->has('family_status') && $request->input('family_status') !== null) {
                $family_status = $request->input('family_status');
                $query->where('family_status', $family_status);
            }
            if ($request->has('family_status') && $request->input('family_status') !== null) {
                $family_status = $request->input('family_status');
                $query->where('family_status', $family_status);
            }
            // if ($request->has('annual_income') && $request->input('annual_income') !== null) {
            //     $annual_income = $request->input('annual_income');
            //     $query->where('annual_income', $annual_income);
            // }
            // if ($request->has('annual_income') && $request->input('annual_income') !== null) {
            //     $annual_income = $request->input('annual_income');
            //     $query->where('annual_income', $annual_income);
            // }
            return DataTables::of($query)
                ->addColumn('action', function($row) {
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
                ->addColumn('birth_date_time', function($row){
                    $dateString = $row->birth_date_time; 
                    $date = new DateTime($dateString);
                    return $date->format("Y-m-d H:i:s");
                })
                ->addColumn('age', function ($row) {
                    if ($row->birth_date_time) {
                        try {
                            $birth_date = new DateTime($row->birth_date_time);
                            $today = new DateTime();
                            $age = $today->diff($birth_date);
                            return $age  = $age->y.' Years ' . $age->m .'months'; 
                        } catch (Exception $e) {
                            // Handle invalid date format or other errors
                            return 'Invalid Date'; // Or log the error
                        }
                    } else {
                        return 'N/A'; // Or handle the case where birth_date_time is null
                    }    
                })
                ->addColumn('photo', function ($row) {
                    $photo = !empty(trim($row->photo)) 
                             ? $row->photo 
                             : (($row->gender == 'Male') ? 'boy.jpg' : (($row->gender == 'Female') ? 'girl.jpg' : 'no-image.jpg'));
                    return '<img class="member-thumb" width="100px" height="100px" src="https://himrishtey.com/photos/photo/'.$photo.'" />';
                })
                ->rawColumns(['action','age','birth_date_time','photo'])
                ->make(true); 
        }
    }
    
    public function member_activity()
    {
        return view('admin.members.member-activity');
    }

    
    // public function member_activity_search(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $searchString = $request->input('search_string');
    //         $sdate = $request->input('start_date');
    //         $edate = $request->input('end_date');
    
    //         if (empty($searchString)) {
    //             return response()->json(['data' => []]);
    //         }
    
    //         // Predefined Date Ranges
    //         $cdate = date("Y-m-d");
    //         $dateRanges = [
    //             $cdate => [$cdate, $cdate],
    //             date('Y-m-d', strtotime("-1 days")) => [date('Y-m-d', strtotime("-1 days")), $cdate],
    //             date('Y-m-d', strtotime("-7 days")) => [date('Y-m-d', strtotime("-7 days")), $cdate],
    //             date('Y-m-d', strtotime("-30 days")) => [date('Y-m-d', strtotime("-30 days")), $cdate],
    //             date('Y-m-d', strtotime("-175 days")) => [date('Y-m-d', strtotime("-175 days")), $cdate],
    //         ];
    
    //         if (isset($dateRanges[$searchString])) {
    //             [$sdate, $edate] = $dateRanges[$searchString];
    //         }
    
    //         // Optimize by filtering and aggregating data first
    //         $vcQuery = DB::table('viewed_contacts')
    //             ->select('member_id', DB::raw('COUNT(DISTINCT id) as contact_view_count'))
    //             ->whereBetween('viewed_date', [$sdate, $edate])
    //             ->groupBy('member_id');
    
    //         $pvQuery = DB::table('profile_viewed')
    //             ->select('member_id', DB::raw('COUNT(DISTINCT id) as profile_view_count'))
    //             ->whereBetween('created_at', [$sdate . ' 00:00:00', $edate . ' 23:59:59'])
    //             ->groupBy('member_id');
    
    //         $members = Member::with(['membershipPlan'])
    //             ->leftJoinSub($vcQuery, 'vc', function ($join) {
    //                 $join->on('vc.member_id', '=', 'members.id');
    //             })
    //             ->leftJoinSub($pvQuery, 'pv', function ($join) {
    //                 $join->on('pv.member_id', '=', 'members.id');
    //             })
    //             ->where('members.active', 'Yes')
    //             ->groupBy('members.id', 'members.full_name', 'members.registration_date', 'members.birth_date_time', 'members.plan_id','members.profile_id' )
    //             ->select([
    //                 'members.id',
    //                 'members.full_name',
    //                 'members.profile_id',
    //                 'members.registration_date',
    //                 'members.birth_date_time',
    //                 'members.plan_id',
    //                 DB::raw('COALESCE(vc.contact_view_count, 0) as contact_view_count'),
    //                 DB::raw('COALESCE(pv.profile_view_count, 0) as profile_view_count')
    //             ])
    //             ->havingRaw('contact_view_count > 0 OR profile_view_count > 0');
    
    //         return DataTables::of($members)
    //             ->addIndexColumn()
    //             ->addColumn('registrationdate', function ($member) {
    //                 return $member->registration_date;
    //             })
    //             ->addColumn('birthdatetime', function ($member) {
    //                 return $member->birth_date_time;
    //             })
    //             ->addColumn('plan_name', function ($member) {
    //                 return $member->membershipPlan ? $member->membershipPlan->plan_name : "FRE";
    //             })
    //             ->editColumn('profile_view_count', function ($member) {
    //                 return $member->profile_view_count;
    //             })
    //             ->editColumn('contact_view_count', function ($member) {
    //                 return $member->contact_view_count;
    //             })
    //              ->filterColumn('profile_view_count', function($query, $keyword) {
    //                 $query->havingRaw("COALESCE(pv.profile_view_count, 0) LIKE ?", ["%{$keyword}%"]);
    //             })
    //             ->filterColumn('contact_view_count', function($query, $keyword) {
    //                 $query->havingRaw("COALESCE(vc.contact_view_count, 0) LIKE ?", ["%{$keyword}%"]);
    //             })
    //             ->rawColumns(['registrationdate', 'birthdatetime', 'profile_view_count', 'contact_view_count'])
    //             ->make(true);
    //     }
    // }
    
    public function member_activity_search(Request $request)
    {
    if ($request->ajax()) {
        $searchString = $request->input('search_string');
        $sdate = $request->input('start_date');
        $edate = $request->input('end_date');

        if (empty($searchString)) {
            return response()->json(['data' => []]);
        }

        // Predefined Date Ranges
        $cdate = date("Y-m-d");
        $dateRanges = [
            $cdate => [$cdate, $cdate],
            date('Y-m-d', strtotime("-1 days")) => [date('Y-m-d', strtotime("-1 days")), $cdate],
            date('Y-m-d', strtotime("-7 days")) => [date('Y-m-d', strtotime("-7 days")), $cdate],
            date('Y-m-d', strtotime("-30 days")) => [date('Y-m-d', strtotime("-30 days")), $cdate],
            date('Y-m-d', strtotime("-175 days")) => [date('Y-m-d', strtotime("-175 days")), $cdate],
        ];

        if (isset($dateRanges[$searchString])) {
            [$sdate, $edate] = $dateRanges[$searchString];
        }

        // Optimize by filtering and aggregating data first
        $vcQuery = DB::table('viewed_contacts')
            ->select('member_id', DB::raw('COUNT(DISTINCT id) as contact_view_count'))
            ->whereBetween('viewed_date', [$sdate, $edate])
            ->groupBy('member_id');

        $pvQuery = DB::table('profile_viewed')
            ->select('member_id', DB::raw('COUNT(DISTINCT id) as profile_view_count'))
            ->whereBetween('created_at', [$sdate . ' 00:00:00', $edate . ' 23:59:59'])
            ->groupBy('member_id');

        $members = Member::with(['membershipPlan'])
            ->leftJoinSub($vcQuery, 'vc', function ($join) {
                $join->on('vc.member_id', '=', 'members.id');
            })
            ->leftJoinSub($pvQuery, 'pv', function ($join) {
                $join->on('pv.member_id', '=', 'members.id');
            })
            ->leftJoin('membership_plans', 'members.plan_id', '=', 'membership_plans.id') // Join membership_plans table
            ->where('members.active', 'Yes')
            ->groupBy('members.id', 'members.full_name', 'members.registration_date', 'members.birth_date_time', 'members.plan_id', 'members.profile_id', 'membership_plans.plan_name')
            ->select([
                'members.id',
                'members.full_name',
                'members.profile_id',
                'members.registration_date',
                'members.birth_date_time',
                'members.plan_id',
                DB::raw('COALESCE(vc.contact_view_count, 0) as contact_view_count'),
                DB::raw('COALESCE(pv.profile_view_count, 0) as profile_view_count'),
                DB::raw('COALESCE(membership_plans.plan_name, "FREE") as plan_name') // Select plan_name directly
            ])
            ->havingRaw('contact_view_count > 0 OR profile_view_count > 0');

        return DataTables::of($members)
            ->addIndexColumn()
            ->addColumn('registrationdate', function ($member) {
                return $member->registration_date;
            })
            ->addColumn('birthdatetime', function ($member) {
                return $member->birth_date_time;
            })
            ->editColumn('profile_view_count', function ($member) {
                return $member->profile_view_count;
            })
            ->editColumn('contact_view_count', function ($member) {
                return $member->contact_view_count;
            })
            ->filterColumn('profile_view_count', function($query, $keyword) {
                $query->havingRaw("COALESCE(pv.profile_view_count, 0) LIKE ?", ["%{$keyword}%"]);
            })
            ->filterColumn('contact_view_count', function($query, $keyword) {
                $query->havingRaw("COALESCE(vc.contact_view_count, 0) LIKE ?", ["%{$keyword}%"]);
            })
            ->filterColumn('plan_name', function($query, $keyword) {
                $query->whereRaw("COALESCE(membership_plans.plan_name, 'FREE') LIKE ?", ["%{$keyword}%"]);
            }) // Add filter for plan_name
            ->rawColumns(['registrationdate', 'birthdatetime', 'profile_view_count', 'contact_view_count'])
            ->make(true);
    }
}
    public function new_member_activity()
    {
        return view('admin.members.new-member-activity');
    }
    
    public function new_member_activity_search(Request $request)
    {
    if ($request->ajax()) {
        $searchString = $request->input('search_string');
        $sdate = $request->input('start_date');
        $edate = $request->input('end_date');

        if (empty($searchString)) {
            return response()->json(['data' => []]);
        }

        // Predefined Date Ranges
        $cdate = date("Y-m-d");
        $dateRanges = [
            $cdate => [$cdate, $cdate],
            date('Y-m-d', strtotime("-1 days")) => [date('Y-m-d', strtotime("-1 days")), $cdate],
            date('Y-m-d', strtotime("-7 days")) => [date('Y-m-d', strtotime("-7 days")), $cdate],
            date('Y-m-d', strtotime("-30 days")) => [date('Y-m-d', strtotime("-30 days")), $cdate],
            date('Y-m-d', strtotime("-175 days")) => [date('Y-m-d', strtotime("-175 days")), $cdate],
        ];

        if (isset($dateRanges[$searchString])) {
            [$sdate, $edate] = $dateRanges[$searchString];
        }

        // Optimize by filtering and aggregating data first
        $vcQuery = DB::table('viewed_contacts')
            ->select('member_id', DB::raw('COUNT(DISTINCT id) as contact_view_count'))
            ->whereBetween('viewed_date', [$sdate, $edate])
            ->groupBy('member_id');

        $pvQuery = DB::table('profile_viewed')
            ->select('member_id', DB::raw('COUNT(DISTINCT id) as profile_view_count'))
            ->whereBetween('created_at', [$sdate . ' 00:00:00', $edate . ' 23:59:59'])
            ->groupBy('member_id');

        $members = Member::with(['membershipPlan'])
            ->leftJoinSub($vcQuery, 'vc', function ($join) {
                $join->on('vc.member_id', '=', 'members.id');
            })
            ->leftJoinSub($pvQuery, 'pv', function ($join) {
                $join->on('pv.member_id', '=', 'members.id');
            })
            ->leftJoin('membership_plans', 'members.plan_id', '=', 'membership_plans.id') // Join membership_plans table
            ->where('members.active', '')
            ->groupBy('members.id', 'members.full_name', 'members.registration_date', 'members.birth_date_time', 'members.plan_id', 'members.profile_id', 'membership_plans.plan_name')
            ->select([
                'members.id',
                'members.full_name',
                'members.profile_id',
                'members.registration_date',
                'members.birth_date_time',
                'members.plan_id',
                DB::raw('COALESCE(vc.contact_view_count, 0) as contact_view_count'),
                DB::raw('COALESCE(pv.profile_view_count, 0) as profile_view_count'),
                DB::raw('COALESCE(membership_plans.plan_name, "FREE") as plan_name') // Select plan_name directly
            ])
            ->havingRaw('contact_view_count > 0 OR profile_view_count > 0');

            return DataTables::of($members)
                ->addIndexColumn()
                ->addColumn('registrationdate', function ($member) {
                    return $member->registration_date;
                })
                ->addColumn('birthdatetime', function ($member) {
                    return $member->birth_date_time;
                })
                ->editColumn('profile_view_count', function ($member) {
                    return $member->profile_view_count;
                })
                ->editColumn('contact_view_count', function ($member) {
                    return $member->contact_view_count;
                })
                ->filterColumn('profile_view_count', function($query, $keyword) {
                    $query->havingRaw("COALESCE(pv.profile_view_count, 0) LIKE ?", ["%{$keyword}%"]);
                })
                ->filterColumn('contact_view_count', function($query, $keyword) {
                    $query->havingRaw("COALESCE(vc.contact_view_count, 0) LIKE ?", ["%{$keyword}%"]);
                })
                ->filterColumn('plan_name', function($query, $keyword) {
                    $query->whereRaw("COALESCE(membership_plans.plan_name, 'FREE') LIKE ?", ["%{$keyword}%"]);
                }) // Add filter for plan_name
                ->rawColumns(['registrationdate', 'birthdatetime', 'profile_view_count', 'contact_view_count'])
                ->make(true);
        }
    }
  
}
