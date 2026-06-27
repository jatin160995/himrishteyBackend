<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuccessStory;
use Yajra\Datatables\Datatables;
use Str;
class SuccessStoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = SuccessStory::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button" id="edit"><i class="feather icon-edit"></i></a>';
                    $btn .= ' <a href="' . route("story-delete", $row->id) . '" class="small-action-button"><i class="feather icon-delete"></i></a>';
                    return $btn;
                })
                ->addColumn('description', function ($member) {
                    return '<span class="short-description">' . Str::limit($member->detail, 60) . '...</span>';
                })
                ->addColumn('image',function($row){
                    $img = '<img src=https://himrishtey.com/photos/ss/'.$row->photo.' width="100px">';
                    return $img;
                })
                ->rawColumns(['action','image','description'])
                ->make(true);
        }
        return view('admin.success-stories.index');
    }

    public function success_story_store(Request $request)
    {
        $id = $request->input('sid');
        if($id != ''){
            $offer = SuccessStory::find($request->input('sid'));
            $offer->groom_name = $request->input('groom_name');
            $offer->bride_name = $request->input('bride_name');
            $offer->detail = $request->input("detail");
            if($request->has('image')){
                $image = $request->file('image');
                $path = public_path(). '/success-stories/';
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move($path, $filename);
                $offer->photo = url('/').'/public/success-stories/'.$filename;
            }
        }else{
            $offer = new Offer();
            $offer->groom_name = $request->input('groom_name');
            $offer->bride_name = $request->input('bride_name');
            $offer->detail = $request->input("detail");
            $image = $request->file('image');
            $path = public_path(). '/success-stories/';
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $offer->photo = url('/').'/public/success-stories/'.$filename;
        }
        if($offer->save()){
            return redirect('admin/success-stories');
        }
    }

    public function get_story(Request $request)
    {
        $offer = SuccessStory::find($request->input('id'));
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = SuccessStory::find($id);
        if($offer->delete()){
            return redirect()->route('success-stories')->with('success', 'Story deleted successfully.');
        }
    }
}
