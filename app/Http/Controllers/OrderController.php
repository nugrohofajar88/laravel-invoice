<?php

namespace App\Http\Controllers;

use App\Facades\Cart;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('orders');
        $this->access = build_access('orders');
    }

    public function create($is_new_transaction = 1)
    {
        if($this->access['create'] != 1){
            return redirect()->back()->with('error', 'You do not have access to this page!');
        }

        if($is_new_transaction){
            Cart::destroy();
            unset_session('userdata', ['order_id_customer', 'order_id_office']);
        }

        $userdata = session('userdata', []);

        // $id_customer = $userdata["order_id_customer"] ?? 0;
        // $id_office = $userdata["order_id_office"] ?? Auth::user()->id_office;

        // $customer = Customer::findOrFail($id_customer);

        $data = [
            "title" => "Tambah Order",
            "today" => get_long_current_date(),
            // "customer" => $customer
        ];
        
        return view('admin.order.create', $data);
    }
    
    public function get_customer_rank(Request $request){
        $result = DB::table('v_customer_period_rank_prev_month')
            ->where('id_office', $request->id_office)
            ->where('id_customer', $request->id_customer)
            ->first();

        if($result){
            $temp = explode(" ", $result->period_month);
            $result->period_month = ucwords(to_indonesian_month($temp[0])) . ' ' . $temp[1];
        }else{
            $rank = array(
                "id_office" => $request->id_office,
                "id_customer" => $request->id_customer,
                "period" => "",
                "period_month" => "",
                "amount" =>0,
                "rank" => 0,
            );

            $result = (object)$rank;
        }

        return response()->json([
            "data" => $result
        ]);
	}
}
