<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Shortlisted;
use App\Models\Member;
use Yajra\Datatables\Datatables;
use DB;
class UserActivityLogController extends Controller
{
    public function shortlisted()
    {
        return view('admin.user-activity.shortlisted-profiles');
    }

    public function sent_interest()
    {
        return view('admin.user-activity.shortlisted-profiles');
    }

    public function received_interest()
    {
        return view('admin.user-activity.shortlisted-profiles');
    }

    public function viewed_contacts()
    {
        return view('admin.user-activity.shortlisted-profiles');
    }

    public function viewed_profiles()
    {
        return view('admin.user-activity.shortlisted-profiles');
    }

    public function wallet_payments(Request $request)
    {
        if ($request->ajax()) {
            $data = Member::join('member_wallet_payments', 'members.id', '=', 'member_wallet_payments.member_id')
                ->select('members.*', 'member_wallet_payments.*')
                ->get();
            return DataTables::of($data)
            ->addColumn('image', function($row) {
                if($row->photo != ''){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/'.$row->photo.'">';
                    return $img;
                }elseif($row->gender == 'Male'){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/boy.jpg">';
                    return $img;
                }elseif($row->gender == 'Female'){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/girl.jpg">';
                    return $img;
                }else{
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/no-image.jpg">';
                    return $img;
                }
                
            })
            ->rawColumns(['image'])
            ->make(true);
        }
        return view('admin.user-activity.wallet-payments');
    }

    public function get_data(Request $request)
    {
        $search = $request->input('search');
        $removedString = str_replace("HIM", "", $search);
        $number = (int)$removedString;
        $id = abs(10000 - $number);

        $page = $request->input('page');
        if($page == 'shortlisted-profiles')
        {
            $members = Member::orderBy('id','asc')
            ->where('active', 'Yes')
            ->whereIn('id', function($query) use ($id) {
                $query->select('profile_id')
                    ->from('short_listed')
                    ->where('member_id', $id);
            })
            ->get();
        }elseif($page == 'sent-interests')
        {
            $members = Member::join('sent_interests', 'members.id', '=', 'sent_interests.profile_id')
                ->select('members.*', 'sent_interests.status')
                ->where('members.active', 'yes')
                ->where('sent_interests.member_id', $id)
                ->get();
        }elseif($page == 'received-interests'){
            $members = Member::join('sent_interests', 'members.id', '=', 'sent_interests.member_id')
            ->select('members.*', 'sent_interests.status')
            ->where('sent_interests.profile_id', $id)
            ->get();
        }elseif($page == 'viewed-contacts'){
            $members = Member::join('viewed_contacts', 'members.id', '=', 'viewed_contacts.profile_id')
            ->select('members.*', 'viewed_contacts.viewed_date')
            ->where('viewed_contacts.member_id', $id)
            ->get();
        }elseif($page == 'viewed-profiles'){
            $members = Member::join('profile_viewed', 'members.id', '=', 'profile_viewed.viewed_profile_id')
            ->select('members.*')
            ->where('profile_viewed.member_id', $id)
            ->get();
        }
            return DataTables::of($members)
            ->addColumn('image', function($row) {
                if($row->photo != ''){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/'.$row->photo.'">';
                }elseif($row->gender == 'Male'){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/boy.jpg">';
                }elseif($row->gender == 'Female'){
                    $img = '<img width="100px" src="https://himrishtey.com/photos/photo/girl.jpg">';
                }
                return $img;
            })
            ->rawColumns(['image'])
            ->make(true);
        
    }

    
}
