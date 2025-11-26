<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Plat;
use App\Facades\Cart;
use App\Models\Offices;
use App\Models\Customer;
use Illuminate\Support\Str;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Models\AccountingInvoices;
use App\Models\AccountingPayments;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Models\AccountingPaymentInvoices;
use App\Models\AccountingPaymentAttachments;

class OrderController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('orders');
        $this->access = build_access('orders');
    }

    public function create()
    {
        if($this->access['create'] != 1){
            return redirect()->back()->with('error', 'You do not have access to this page!');
        }
        
        $data = [
            "title" => "New Invoice",
            "today" => get_long_current_date(),
            "products"  => $this->cart(),
        ];
        
        return view('admin.order.create', $data);
    }

    public function cart(){
        $products = array();
        $products["id_office"] = "";
        $products["id_customer"] = "";
        $products["cart"][] = array();
        $products["summary"]["subtotal"] = 0;
        $products["summary"]["payment_discount"] = 0;
        $products["summary"]["payment_discount_amount"] = 0;
        $products["summary"]["total"] = 0;

        foreach(Cart::contents() as $key => $row) {
            $temp = explode("_", $row["id"]);
            $type_product = $temp[0];
            $id_product = $temp[1];

            $price_option = $row["price_option"];
            $discount = $row["discount"];

            $products["cart"][] = array(
                'guid'    => $key,
                'id'      => $row["id"],
                'qty'     => $row["qty"],
                'qty_left'=> $row["qty_left"],
                'price'   => $row["price"],
                'price_option' => $price_option,
                'minute'  =>  $row["minute"],
                'discount' => $discount,
                'name'    => $row["name"],
                'options' => $row["options"],
            );

            if($type_product == 2 && $row["price"] == $price_option["per_minute"]){
                $products["summary"]["subtotal"] += round(($row["price"] * $row["minute"] * $row["qty"]) - (($discount/100) * ($row["price"] * $row["minute"] * $row["qty"])));

            }else{
                $products["summary"]["subtotal"] += round(($row["price"] * $row["qty"]) - (($discount/100) * ($row["price"] * $row["qty"])));
            }

        }
        $products["cart"]= array_filter($products["cart"], function($item) {
            return !empty($item);
        });
        $products["cart"] = array_values($products["cart"]);

        $products["summary"]["payment_discount_amount"] = $products["summary"]["payment_discount"]/100*$products["summary"]["subtotal"];
        $products["summary"]["total"] = $products["summary"]["subtotal"] - $products["summary"]["payment_discount_amount"];

        $userdata = session('userdata', []);
        if(isset($userdata["cart_id_office"])){
            $products["id_office"] = $userdata["cart_id_office"];
        }
        if(isset($userdata["cart_id_customer"])){
            $products["id_customer"] = $userdata["cart_id_customer"];
        }

        return $products;
        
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

    public function get_product_list(Request $request){
        $plats = Plat::with('office')->where('plat_prices.deleted', 0)->where('plat_prices.id_office', $request->id_office)
                ->join('plat_types', 'plat_prices.id_plat', '=', 'plat_types.id')
                ->orderBy('plat_types.name')
                ->orderBy('plat_prices.size')
                ->select('plat_prices.*', 'plat_types.name as name_plat')
                ->selectRaw("IF(plat_prices.discount > 0, plat_prices.price - (plat_prices.discount/100*plat_prices.price) , plat_prices.price) as price_end")
                ->where('plat_prices.qty', '>', 0)
                ->get();
        
        $jasa = Jasa::where('service_prices.deleted', 0)
                ->join('plat_types', 'service_prices.id_plat', '=', 'plat_types.id')
                ->join('cutting_types', 'service_prices.id_cutting_type', '=', 'cutting_types.id')
                ->select('service_prices.*', 'plat_types.name as name_plat', 'cutting_types.name as name_machine')
                ->orderBy('cutting_types.name', 'asc')
                ->orderBy('plat_types.name', 'asc')
                ->orderByRaw('CAST(service_prices.size AS UNSIGNED) ASC')
                ->get();
        
        $products = array();
        foreach($plats as $row){
            $item = array(
                "type" => 1, //plat
                "id" => $row->id,
                "name_plat" => $row->name_plat,
                "size" => $row->size,
                "qty" => $row->qty,
                "machine" => "N/A",
                "price" => format_money($row->price),
                "discount" => $row->discount." %",
            );

            $products[] = (object) $item;
        }

        foreach($jasa as $row){
            $easy = explode(".", format_money($row->easy));
            $diff = explode(".", format_money($row->difficult));
            $item = array(
                "type" => 2, //service
                "id" => $row->id,
                "name_plat" => $row->name_plat,
                "size" => $row->size,
                "qty" => "~",
                "machine" => $row->name_machine,
                "price" => format_money($easy[0]) . 'rb - ' . format_money($diff[0]) . 'rb',
                "discount" => $row->discount." %",
            );

            $products[] = (object) $item;
        }

        return response()->json([
            "data" => $products
        ]);
    }

    public function add_to_cart(Request $request){
        
        $id_products = $request->id_product;
        $type_products = $request->type_product;

        $items = array();
        foreach ($id_products as $key => $value) {      
            $name_product = "";
            $price_product = "";
            $price_option = array();
            $qty_left = 0;

            // 1 : PLAT, 2 : SERVICE
            if($type_products[$key] == 1){
                $item = Plat::find($value);
                
                $name_product = "Plat ".$item->name_plat." ".$item->size." mm";
                $price_product = $item->price - ($item->discount/100*$item->price);
                $qty_left = $item->qty;
            }else{
                $item = Jasa::with('cutting')->find($value);
                $name_product = " Jasa Potong ".$item->name_plat." ".$item->size." mm" . " - ".$item->cutting->name;
                $price_product = $item->easy - ($item->discount/100*$item->easy);

                $price_option = array(
                    "easy" => $item->easy - ($item->discount/100*$item->easy),
                    "medium" => $item->medium - ($item->discount/100*$item->medium),
                    "difficult" => $item->difficult - ($item->discount/100*$item->difficult),
                    "per_minute" => $item->per_minute - ($item->discount/100*$item->per_minute),
                );
            }

            $item = array(
                'id' => $type_products[$key]."_".$id_products[$key],
                'qty' => 1,
                'qty_left' => $qty_left,
                'price' => $price_product,
                'price_option' => $price_option,
                'minute' => "",
                'discount'=> 0,
                'name' => $name_product,
                'options' => array(
                    'type' => $type_products[$key]
                )
            );

            $items[] = $item;
        }

        if (!empty($items)) {
            $status = Cart::add($items);
            return response()->json([
                "status" => $status,
                "cart"   => Cart::contents(),
            ]);
        }
    }

    public function destroy_cart(Request $request){
        Cart::destroy();

        $userdata = session('userdata', []);
        unset($userdata["cart_id_office"]);
        unset($userdata["cart_id_customer"]);
        session(['userdata' => $userdata]);

        return response()->json([
            "status" => "cart_cleared",
            "cart"   => Cart::contents(),
        ]);
    }

    public function update_cart(Request $request){
        $cart = Cart::contents();

        $id_office = $request->id_office;
        $id_customer = $request->id_customer;

        if(!empty($id_office) && !empty($id_customer)){
            $userdata = session('userdata', []);
            
            $userdata = array_merge($userdata, array("cart_id_office" => $id_office, "cart_id_customer" => $id_customer));
            session(['userdata' => $userdata]);            
        }

        $guid = $request->guid;
        $id = $request->id;
        $price = $request->price;
        $minute = $request->minute;
        $qty = $request->qty;
        $discount = $request->discount;
        $amount = $request->amount;
        $guid_delete = $request->guid_delete;

        if($request->has('guid') == 0){
            return redirect()->route('ordersCreate');        
        }

        foreach($guid as $key => $value){
            $data = array(
                'id'        => $id[$key],
                'qty'       => (isset($guid_delete) && in_array($guid[$key], $guid_delete)) ? 0 : $qty[$key],
                'price'     => $price[$key],
                'minute'    => (isset($minute[$guid[$key]])) ? (empty($minute[$guid[$key]]) ? 0 : $minute[$guid[$key]]) : 0,
                'discount'  => (empty($discount[$key])) ? 0 : $discount[$key],
            );

            Cart::update($data);
        }

        return redirect()->route('ordersCreate');        
    }

    public function checkout_cart(Request $request){
        
        if (Cart::count() == 0) {
            return back()->with('error', 'Cart tidak boleh kosong');
        }
        
        $id_office = $request->head_id_office;
        $id_customer = $request->head_id_customer;

        $office = Offices::find($id_office);
        $customer = Customer::find($id_customer);
        
        $userdata = session('userdata', []);
            
        $userdata = array_merge($userdata, array("cart_id_office" => $id_office, "cart_id_customer" => $id_customer));
        session(['userdata' => $userdata]);   

        $data = [
            "title" => "Pembayaran Invoice",
            "today" => get_long_current_date(),
            "office" => $office,
            "customer" => $customer,
            "products"  => $this->cart(),
        ];
        
        return view('admin.order.checkout', $data);
    }

    public function payment(Request $request){
        if (Cart::count() == 0) {
            return back()->with('error', 'Cart tidak boleh kosong');
        }

        $cart = Cart::contents();
        /*
        ** Payment Method:
        ** 0. Pay later --> Just created Invoice
        ** 1. Cash
        ** 2. Transfer
        */

        $payment_method = $request->payment_method;
        $payment_discount =$request->payment_discount; //discount from payment
        $total_paid = unformat_money($request->total_paid); //paid from purchase
        $paid_invoices = $request->paid_invoices; //paid from make payment
        $is_down_payment = ($request->is_dp) ?? 0; //is_downpayment

        $invoice_id = "";
        $result = true;

        if(isset($cart) && Cart::count() > 0) {
            $products = $this->cart();

            $products["summary"]["payment_discount"] = $payment_discount;
            $products["summary"]["payment_discount_amount"] = $products["summary"]["payment_discount"]/100*$products["summary"]["subtotal"];
            $products["summary"]["total"] = $products["summary"]["subtotal"] - $products["summary"]["payment_discount_amount"];

            //Generate Invoice
            $data = array(
                "id_office" => $request->id_office,
                "id_customer" => $request->id_customer,
                "transaction_type" => 1, //purchase
                "handle_by_id" => Auth::user()->id,
            );

            $data["invoice"] = array(
                "id_transaction" => 0,
                "invoice_number" => "",
                "amount" => $products["summary"]["subtotal"],
                "discount" => $products["summary"]["payment_discount"],
                "discount_amount" => $products["summary"]["payment_discount_amount"],
            );

            foreach($products["cart"] as $row) {
                $temp = explode("_", $row["id"]);

                $amount= ($row["price"] * $row["qty"]);
                $discount = round(($row["discount"] / 100 * $amount));
                $id_plat = $temp[1];
                $id_service = $temp[1];

                if($row["options"]["type"] == 2){
                    if(!empty($row["minute"]) && $row["minute"] > 0){
                    $amount= ($row["price"] * $row["minute"] * $row["qty"]);
                    }
                    
                    $id_plat = 0;
                }else{
                    $id_service = 0;
                }

                $data["invoice"]["items"][] = array(
                    "id_invoice" => 0,
                    "id_plat" => $id_plat,
                    "id_service" => $id_service,
                    "price" => $row["price"],
                    "qty" => $row["qty"],
                    "minutes" => $row["minute"],
                    "amount" => $amount,           
                    "discount" => $row["discount"],
                    "discount_amount" => $discount,
                );
            }//end foreach

            try {
                DB::transaction(function () use ($data, &$invoice_id) {
                    // Create Accounting Invoice
                    $transaction = Transactions::create(
                        array(
                            'id_office' => $data['id_office'],
                            'id_customer' => $data['id_customer'],
                            'transaction_type' => $data['transaction_type'], // 1:purchasing, 2:payment
                            'transacted_on' => date('Y-m-d H:i:s'),
                            'handle_by_id' => $data['handle_by_id'],
                        )
                    );

                    // CREATE INVOICE NUMBER
                    // 1. Get last number of invoice based on office, month, year
                    $inv = DB::table('office_format_files')
                        ->where('id_office', $data['id_office'])
                        ->where('prefix', 'INV')
                        ->where('month_file', '=', DB::raw('MONTH(CURDATE())'))
                        ->where('year_file', '=', DB::raw('YEAR(CURDATE())'))
                        ->select('id', 'no_file')
                        ->first();
                    
                    $month = date('n');
                    $year = date('Y');
                    $newest_number = ($inv) ? $inv->no_file + 1 : 1;
                                        
                    // 2. Insert or Update invoice format number data
                    if($inv){
                        DB::table('office_format_files')
                            ->where('id', $inv->id)
                            ->update([
                                'no_file' => $newest_number,
                                'month_file' => $month,
                                'year_file' => $year,
                            ]);
                    }else{
                        DB::table('office_format_files')
                            ->insert([
                                'id_office' => $data['id_office'],
                                'prefix' => 'INV',
                                'no_file' => $newest_number,
                                'month_file' => $month,
                                'year_file' => $year,
                            ]);
                    }

                    // 3. Generate accounting invoice
                    $invoice_number = 'INV/' . str_pad($data['id_office'], 2, "0", STR_PAD_LEFT) . '/' . str_pad($newest_number, 3, "0", STR_PAD_LEFT) . '/' . $month . '/' . $year;
                    
                    $invoice = AccountingInvoices::create(array(
                        'id_transaction' => $transaction->id,
                        'invoice_number' => $invoice_number,
                        'amount' => $data['invoice']['amount'],
                        'discount' => $data['invoice']['discount'],
                        'discount_amount' => $data['invoice']['discount_amount']
                    ));

                    // 4. Generate detail invoice items
                    if($invoice){
                        $invoice_id = $invoice->id;

                        foreach($data['invoice']['items'] as $row){
                            DB::table('accounting_invoice_items')->insert([
                                'id_invoice' => $invoice->id,
                                'id_plat' => $row['id_plat'],
                                'id_service' => $row['id_service'],
                                'price' => $row['price'],
                                'qty' => $row['qty'],
                                'minutes' => $row['minutes'],
                                'amount' => $row['amount'],
                                'discount' => $row['discount'],
                                'discount_amount' => $row['discount_amount'],
                            ]);

                            // Kurangi qty plat di master plat
                            if($row['id_plat'] > 0){
                                DB::table('plat_prices')
                                    ->where('id_office', $data['id_office'])    
                                    ->where('id', $row['id_plat'])
                                    ->update([
                                        'qty' => DB::raw('qty - ' . (int)$row['qty']),
                                        'updated_on' => now(), 
                                        'updated_by' => Auth::user()->id,
                                    ]);

                            }                            
                        }
                    }
                });
            } catch (\Exception $e) {
                Log::error('Gagal menambah data order: ' . $e->getMessage());
                $result = false;
            }            
        }

        // Process the payment if any
        $payment_id = "";
        if($result && $payment_method > 0){
            try {
                DB::transaction(function () use ($data, $invoice_id, $total_paid, $is_down_payment, $payment_method, $paid_invoices) {
                    $transaction = Transactions::create(
                        array(
                            'id_office' => $data['id_office'],
                            'id_customer' => $data['id_customer'],
                            'transaction_type' => 2, // 1:purchasing, 2:payment
                            'transacted_on' => date('Y-m-d H:i:s'),
                            'handle_by_id' => $data['handle_by_id'],
                        )
                    );

                    // Populate the payment array
                    // If this payment from PURCHASE (New Invoice)
                    $payments_arr = array();
                    Log::error('Debug: ' . $invoice_id . ' - ' . $total_paid);
                    if($invoice_id != "" && $total_paid > 0){
                        $payments_arr[] = array(
                            "id_invoice" => $invoice_id,
                            "paid" => $total_paid,
                            "is_down_payment" => $is_down_payment,
                        );
                    }
                    else{
                        // If this payment from make payment
                        if(isset($paid_invoices) && count($paid_invoices) > 0) {
                            foreach($paid_invoices as $id_invoice => $amount){
                                $payments_arr[] = array(
                                    "id_invoice" => $id_invoice,
                                    "paid" => $amount,
                                    "is_down_payment" => $is_down_payment,
                                );
                            }
                        }
                    }                

                    // 1. Create Accounting Payment
                    $payment = AccountingPayments::create(array(
                        'id_transaction' => $transaction->id,
                        'payment_method_id' => $payment_method,
                    ));

                    // 2. Insert detail payment items
                    if($payment){
                        $payment_id = $payment->id;
                        foreach($payments_arr as $invoice){
                            AccountingPaymentInvoices::create([
                                'id_payment' => $payment->id,
                                'id_invoice' => $invoice['id_invoice'],
                                'amount' => $invoice['paid'],
                                "is_down_payment" => $invoice['is_down_payment'],
                            ]);
                        }
                    }

                });
            } catch (\Exception $e) {
                Log::error('Gagal menambah data payment: ' . $e->getMessage());
                $result = false;
            }
            
            if($result){
                // Save attachment if exist
                if ($request->hasFile('files')) {
                    $office = Offices::findOrFail($request->id_office);
                    $office_name = Str::slug($office->name, '-');

                    // Folder tujuan di public/
                    $uploadPath = public_path("uploads/offices/{$office_name}/payment_receipts/{$payment_id}");

                    // Buat folder jika belum ada
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0777, true);
                    }


                    foreach ($request->file('files') as $file) {
                        if (!$file->isValid()) {
                            continue; // Skip file yang tidak valid
                        }
                        
                        // Nama file unik
                        $encryptedName = uniqid().".".$file->getClientOriginalExtension();

                        // Simpan ke folder public/uploads/...
                        $file->move($uploadPath, $encryptedName);

                        // Simpan metadata ke DB
                        AccountingPaymentAttachments::create([
                            'id_payment'     => $payment_id,
                            'original_name'  => $file->getClientOriginalName(),
                            'encrypted_name' => $encryptedName,
                            'ext'            => $file->getClientOriginalExtension(),
                            'size'           => File::size($uploadPath . '/' . $encryptedName),
                            'location'       => "uploads/offices/{$office_name}/payment_receipts/{$payment_id}/{$encryptedName}",
                            'deleted'        => 0,
                            'created_on'     => now(),
                        ]);
                    }
                }
            }
        }

        Cart::destroy();
        $userdata = session('userdata', []);
        unset($userdata["cart_id_office"]);
        unset($userdata["cart_id_customer"]);
        session(['userdata' => $userdata]);

        if($result){
            return redirect()->route('ordersCreate')->with('success', 'Transaksi berhasil disimpan!');
        }else{
            return redirect()->route('ordersCreate')->with('error', 'Terjadi kesalahan saat menyimpan data!');
        }
    }

}
