<?php

namespace App\Http\Controllers;
use App\Models\UserRating;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;
use Str;
class UserRatingController extends Controller
{
    public function index(request $request){
        if ($request->ajax()) {
            $data = UserRating::get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('description', function ($member) {
                    return '<span class="short-description">' . Str::limit($member->description, 60) . '...</span>';
                })
                ->rawColumns(['description'])
                ->make(true);
        }
        return view('admin.user-rating.index');
    }
}
