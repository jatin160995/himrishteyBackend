<?php

namespace App\Http\Controllers;
use App\Models\DeleteProfile;
use Illuminate\Http\Request;
use DB;
use App\Models\Member;
use App\Models\MemberPhotos;
use Yajra\Datatables\Datatables;
class DeleteProfileController extends Controller
{
    // public function index(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = DB::table('members')
    //             ->leftJoin('delete_profile_request', 'delete_profile_request.user_id', '=', 'members.id')
    //             ->select(
    //                 'members.id as mid',
    //                 'members.profile_id',
    //                 'members.plan_id',
    //                 'delete_profile_request.id as rid',
    //                 'members.profile_completed',
    //                 'delete_profile_request.reason',
    //                 'delete_profile_request.date',
    //                 DB::raw('COALESCE(COUNT(delete_profile_request.id), 0) as request_count'), // Handle NULL cases
    //                  DB::raw('MAX(delete_profile_request.date) as latest_request_date')
    //             )
    //             ->where(function ($query) {
    //                 $query->where('delete_profile_request.request_by', 0)
    //                       ->where('delete_profile_request.status', 0);
    //             })
    //             ->groupBy('members.id', 'members.profile_id', 'members.plan_id', 'members.profile_completed')
    //             // ->orderByDesc('request_count')
    //             ->orderBy('rid','asc')
    //             ->get();
                
    //         // usort($data, function($a, $b) {
    //         //     return $b->rid - $a->rid; // Descending order (high to low)
    //         // });
    //         return Datatables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($row) {
    //                 $btn = ' <a href="javascript:void(0)"  data-id="'.$row->mid.'" data-status="1" class="small-action-button action">Accept</a>';
    //                 $btn .= ' <a href="javascript:void(0)"  data-id="'.$row->mid.'" data-status="2" class="small-action-button action">Reject</a>';
    //                 return $btn;
    //             })
    //             ->addColumn('plan',function($row){
    //                 if($row->plan_id == 2){
    //                     return 'Silver';
    //                 }elseif($row->plan_id == 12){
    //                     return 'Silver +';
    //                 }elseif($row->plan_id == 19){
    //                     return 'Gold';
    //                 }elseif($row->plan_id == 20){
    //                     return 'Gold +';
    //                 }else{
    //                     return 'Free';
    //                 }
    //             })
    //             ->rawColumns(['action','plan'])
    //             ->make(true);
    //     }

    //     return view('admin.user-rating.delete-requests');
    // }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('members')
                ->leftJoin('delete_profile_request', 'delete_profile_request.user_id', '=', 'members.id')
                ->select(
                    'members.id as mid',
                    'members.profile_id',
                    'members.plan_id',
                    'members.register_through',
                    'delete_profile_request.id as rid',
                    'members.profile_completed',
                    'delete_profile_request.reason',
                    'delete_profile_request.date',
                    DB::raw('COALESCE(COUNT(delete_profile_request.id), 0) as request_count'),
                    DB::raw('MAX(delete_profile_request.date) as latest_request_date')
                )
                ->where(function ($query) {
                    $query->where('delete_profile_request.request_by', 0)
                        ->where('delete_profile_request.status', 0);
                })
                ->groupBy('members.id', 'members.profile_id', 'members.plan_id', 'members.profile_completed')
                ->orderBy('rid', 'desc') // Sort by rid in descending order
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="' . $row->mid . '" data-status="1" class="small-action-button action">Accept</a>';
                    $btn .= '<a href="javascript:void(0)" data-id="' . $row->mid . '" data-status="2" class="small-action-button action">Reject</a>';
                    return $btn;
                })
                ->addColumn('plan', function ($row) {
                    if ($row->plan_id == 2) {
                        return 'Silver';
                    } elseif ($row->plan_id == 12) {
                        return 'Silver +';
                    } elseif ($row->plan_id == 19) {
                        return 'Gold';
                    } elseif ($row->plan_id == 20) {
                        return 'Gold +';
                    } else {
                        return 'Free';
                    }
                })
                ->rawColumns(['action', 'plan'])
                ->make(true);
        }

        return view('admin.user-rating.delete-requests');
    }
    // public function action(Request $request)
    // {
    //     $id = $request->input('id');
    //     $status = $request->input('status');
    //     $profile = DeleteProfile::where('user_id',$id)->get();
    //     $profile->status = $status;
    //     if($profile->save()){
    //         return response()->json('Status Update');
    //     }
    // }
    
    public function action(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');
        if(DeleteProfile::where('user_id',$id)->update(['status' => $status])){
            if($status == 1){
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
                }
                return response()->json('Status Update');
            }else{
                $user = Member::findOrFail($id);
                $user->profile_hide = ' ';
                if($user->save()){
                   return response()->json('Status Update'); 
                }
            }
            // return response()->json('Status Update');
        }
    }
    public function deleteMember($id)
    {
        try {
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
            }

            // return response()->json(['error' => 'Image not found'], 404);
        } catch (\Exception $e) {
            return false;
        }
    }
}
