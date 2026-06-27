<?php

namespace App\Http\Controllers;
use App\Models\Payment;
use App\Models\Member;
use DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class PaymentSearchController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('admin.payments.search',compact('members'));
    }

    public function get_member(Request $request)
    {
        $name = $request->input('name');
        $members = Member::where('full_name','like', "%{$name}%")->get();
        return response()->json($members);
    }

    public function searched_member(Request $request)
    {
        $from_date = $request->input('start_date');
        $to_date = $request->input('end_date');
        $member_id = $request->input('member_id');
    
        if ($member_id == 'all') {
            $query = DB::table('payments')
                ->select(
                    'payments.*',
                    DB::raw("DATE_FORMAT(payments.payment_date, '%d-%m-%Y') as payment_date"),
                    'members.full_name'
                )
                ->join('members', 'members.id', '=', 'payments.member_id');
    
            if (!empty($from_date) && !empty($to_date)) {
                $query->whereBetween('payments.payment_date', [$from_date, $to_date]);
            }
    
            $payments = $query->get();
        } else {
            $query = Payment::select(
                    'payments.*',
                    DB::raw("DATE_FORMAT(payments.payment_date, '%d-%m-%Y') as payment_date"),
                    'members.full_name'
                )
                ->join('members', 'members.id', '=', 'payments.member_id')
                ->where('payments.member_id', $member_id);
    
            if (!empty($from_date) && !empty($to_date)) {
                $query->whereBetween('payments.payment_date', [$from_date, $to_date]);
            }
    
            $payments = $query->get();
        }
    
        return DataTables::of($payments)
            ->addColumn('action', function($row) {
                return '<a href="#" class="btn btn-sm btn-primary">Edit</a>';
            })
            ->addColumn('full_name', function($row) {
                // Check if 'full_name' exists in the row
                return $row->full_name ?? 'N/A';
            })
            ->rawColumns(['action', 'full_name'])
            ->make(true);
    }

}
