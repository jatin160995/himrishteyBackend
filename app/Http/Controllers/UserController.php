<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Member;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            $user = User::all();
            return DataTables::of($user)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button" id="edit"><i class="feather icon-edit"></i></a>';
                    $btn .= ' <a href="' . route("user-delete", $row->id) . '" class="small-action-button"><i class="feather icon-delete"></i></a>';
                    return $btn;
                })
                ->addColumn('type', function ($row) {
                    if($row->user_type ==1){ $type=  "Super Admin"; }elseif($row->user_type ==2){ $type= "Admin"; }elseif($row->user_type ==3){ $type= "Relationship Manager"; }elseif($row->user_type ==4){ $type= "Editor"; }elseif($row->user_type ==11){ $type= "Team Leader"; }else{ $type= "Request Handler"; }
                    return $type;
                })
                ->rawColumns(['action','type'])
                ->make(true);
        }
        return view('admin.users.index');
    }

    public function get_user(Request $request)
    {
        $offer = User::find($request->input('id'));
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = User::find($id);
        if($offer->delete()){
            return redirect()->route('users')->with('success', 'User deleted successfully.');
        }
    }

    public function user_store(Request $request)
    {
        $id = $request->input('sid');
        if($id != ''){
            $user = User::find($id);
            $name = $user->display_name;
            $user->display_name = $request->input('display_name');
            $user->username = $request->input('username');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone_number');
            $user->password_copy = $request->input('password');
            $user->user_type = $request->input('user_type');
            $user->password = Hash::make($request->input('password'));
            
        }else{
            $user = new User();
            $user->display_name = $request->input('display_name');
            $user->username = $request->input('username');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone_number');
            $user->password_copy = $request->input('password');
            $user->user_type = $request->input('user_type');
            $user->password = Hash::make($request->input('password'));
        }
        if($user->save()){
            if($id != ''){
                Member::where('relationship_manager',$name)->update(['relationship_manager' => $user->display_name]);
                Member::where('assigned_to',$name)->update(['assigned_to' => $user->display_name]);
            }
            return redirect('admin/users');
        }
    }
}
