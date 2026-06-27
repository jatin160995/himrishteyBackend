<?php

namespace App\Http\Controllers;
use App\Models\AnnualIncome;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class AnnualIncomeController extends Controller
{
    public function index()
    {
        return view('admin.master.annual_income');
    }

    public function get_annualincomes()
    {
        $annualincomes = AnnualIncome::orderBy('display_order', 'desc')->get();
        return DataTables::of($annualincomes)
            ->addIndexColumn()
            ->addColumn('action', function($annualincome){
                $button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$annualincome->id.'" data-name="'.$annualincome->annual_income.'" data-order="'.$annualincome->display_order.'" data-original-title="Edit" class="small-action-button edit"><i class="feather icon-edit"></i></a>';
                return $button;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function update_annualincome(Request $request){
        if(isset($request->id)){
            $annualincome = AnnualIncome::find($request->id);
            $annualincome->annual_income = $request->annual_income;
            $annualincome->display_order = $request->display_order;
            if($annualincome->save()){
                return redirect()->back();
            }
        }else{
            $annualincome = new AnnualIncome();
            $annualincome->annual_income = $request->annual_income;
            $annualincome->display_order = $request->display_order;
            if($annualincome->save()){
                return redirect()->back();
            }
        }
    }
}
