<?php

namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $data = Setting::find(1);
        // dd($data);
        return view('admin.settings.index',compact('data'));
    }
}
