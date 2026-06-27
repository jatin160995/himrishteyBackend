<?php

namespace App\Http\Controllers;
use App\Models\Offer;
use App\Models\Service;
use App\Models\WalletOffer;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;
use Str;

class OfferServicesController extends Controller
{
    public function offers(Request $request)
    {
        if ($request->ajax()) {
            $data = Offer::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button" id="edit"><i class="feather icon-edit"></i></a>';
                    $btn .= ' <a href="' . route("offer-delete", $row->id) . '" class="small-action-button"><i class="feather icon-delete"></i></a>';
                    return $btn;
                })
                ->addColumn('description', function ($member) {
                    return '<span class="short-description">' . Str::limit($member->description, 60) . '...</span>';
                })
                ->addColumn('image',function($row){
                    $img = '<img src='.$row->image.' width="100px">';
                    return $img;
                })
                ->rawColumns(['action','image','description'])
                ->make(true);
        }
        return view('admin.offer-and-services.offers');
    }

    public function offer_store(Request $request)
    {
        $id = $request->input('sid');
        if($id != ''){
            $offer = Offer::find($request->input('sid'));
            $offer->title = $request->input('offer_title');
            $offer->offer_date = $request->input('offer_date');
            $offer->description = $request->input("offer_description");
            if($request->has('offer_image')){
                $image = $request->file('offer_image');
                $path = public_path(). '/offers/';
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move($path, $filename);
                $offer->image = url('/').'/public/offers/'.$filename;
            }
            $offer->status = $request->input('offer_status');
            $offer->offer_time = $request->input('offer_time');
        }else{
            $offer = new Offer();
            $offer->title = $request->input('offer_title');
            $offer->offer_date = $request->input('offer_date');
            $offer->description = $request->input("offer_description");
            $image = $request->file('offer_image');
            $path = public_path(). '/offers/';
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $offer->image = url('/').'/public/offers/'.$filename;
            $offer->status = $request->input('offer_status');
            $offer->offer_time = $request->input('offer_time');
        }
        if($offer->save()){
            return redirect('admin/offers');
        }
    }

    public function get_offer(Request $request)
    {
        $offer = Offer::find($request->input('id'));
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = Offer::find($id);
        if($offer->delete()){
            return redirect()->route('offers')->with('success', 'Offer deleted successfully.');
        }
    }

    public function services(Request $request)
    {
        if ($request->ajax()) {
            $data = Service::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button" id="edit"><i class="feather icon-edit"></i></a>';
                    $btn .= ' <a href="' . route("service-delete", $row->id) . '" class="small-action-button"><i class="feather icon-delete"></i></a>';
                    return $btn;
                })
                ->addColumn('description', function ($member) {
                    return '<span class="short-description">' . Str::limit($member->description, 60) . '...</span>';
                })
                ->addColumn('image',function($row){
                    $img = '<img src='.$row->image.' width="100px">';
                    return $img;
                })
                ->rawColumns(['action','image','description'])
                ->make(true);
        }
        return view('admin.offer-and-services.services');
    }

    public function service_store(Request $request)
    {
        $id = $request->input('sid');
        if($id != ''){
            $offer = Service::find($request->input('sid'));
            $offer->title = $request->input('service_title');
            $offer->service_date = $request->input('service_date');
            $offer->description = $request->input("service_description");
            if($request->has('service_image')){
                $image = $request->file('service_image');
                $path = public_path(). '/services/';
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move($path, $filename);
                $offer->image = url('/').'/public/services/'.$filename;
            }
            $offer->status = $request->input('service_status');
            $offer->service_time = $request->input('service_time');
        }else{
            $offer = new services();
            $offer->title = $request->input('service_title');
            $offer->offer_date = $request->input('service_date');
            $offer->description = $request->input("service_description");
            $image = $request->file('service_image');
            $path = public_path(). '/services/';
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $offer->image = url('/').'/public/services/'.$filename;
            $offer->status = $request->input('service_status');
            $offer->offer_time = $request->input('service_time');
        }
        if($offer->save()){
            return redirect('admin/services');
        }
    }

    public function get_service(Request $request)
    {
        $offer = Service::find($request->input('id'));
        return response()->json($offer);
    }

    public function service_delete($id)
    {
        $offer = Service::find($id);
        if($offer->delete()){
            return redirect()->route('offers')->with('success', 'Service deleted successfully.');
        }
    }

    public function wallet_offers(Request $request)
    {
        if ($request->ajax()) {
            $data = WalletOffer::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="small-action-button" id="edit"><i class="feather icon-edit"></i></a>';
                    $btn .= ' <a href="' . route("wallet_offer-delete", $row->id) . '" class="small-action-button"><i class="feather icon-delete"></i></a>';
                    return $btn;
                })
                ->addColumn('description', function ($member) {
                    return '<span class="short-description">' . Str::limit($member->description, 60) . '...</span>';
                })
                ->rawColumns(['action','description'])
                ->make(true);
        }
        return view('admin.offer-and-services.wallet-offers');
    }

    public function wallet_offer_store(Request $request)
    {
        $id = $request->input('sid');
        if($id != ''){
            $offer = WalletOffer::find($request->input('sid'));
            $offer->title = $request->input('title');
            $offer->amount = $request->input('amount');
            $offer->description = $request->input("description");
            $offer->add_on_percentage = $request->input('add_on_percentage');
            $offer->final_amount = $request->input('add_on_percentage');
        }else{
            $offer = new services();
            $offer->title = $request->input('title');
            $offer->amount = $request->input('amount');
            $offer->description = $request->input("description");
            $offer->add_on_percentage = $request->input('add_on_percentage');
            $offer->final_amount = $request->input('add_on_percentage');
        }
        if($offer->save()){
            return redirect('admin/wallet-offers');
        }
    }

    public function get_wallet_offer(Request $request)
    {
        $offer = WalletOffer::find($request->input('id'));
        return response()->json($offer);
    }

    public function wallet_offer_delete($id)
    {
        $offer = WalletOffer::find($id);
        if($offer->delete()){
            return redirect()->route('wallet-offers')->with('success', 'Wallet Offer deleted successfully.');
        }
    }
}
