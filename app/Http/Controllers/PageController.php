<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function terms_and_conditions()
    {
        $tnc = Page::where('id',1)->select('terms_and_conditions')->first();
        return view('admin.pages.terms-and-conditions',compact('tnc'));
    }

    public function refund_policy()
    {
        $rp = Page::where('id',1)->select('refund_policy')->first();
        return view('admin.pages.refund-policy',compact('rp'));
    }

    public function privacy_policy()
    {
        $pp = Page::where('id',1)->select('privacy_policy')->first();
        return view('admin.pages.privacy-policy',compact('pp'));
    }

    public function about_us()
    {
        $about = Page::where('id',1)->select('about_us')->first();
        return view('admin.pages.about-us',compact('about'));
    }

    public function update_pages(Request $request)
    {
        $page = Page::find(1);
        if($request->page == "tnc"){
            $page->terms_and_conditions = $request->content;
        }elseif($request->page == 'rp'){
            $page->refund_policy = $request->content;
        }elseif($request->page == 'pp'){
            $page->privacy_policy = $request->content;
        }elseif($request->page == 'ab'){
            $page->about_us = $request->content;
        }
        $page->save();
        return redirect()->back();
    }
}
