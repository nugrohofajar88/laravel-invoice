<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountingInvoices;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('invoices');
        $this->access = build_access('invoices');
    }

    public function index(Request $request)
    {
        $title = 'Invoice All';
        $invoice_type = '';

        if($request->query('type') != null){
            set_parent_url("invoices_" . $request->query('type'));
            switch ($request->query('type')) {
                case 'confirm':
                    $title = 'Invoice - Konfirmasi';
                    $invoice_type = 0;
                    break;
                case 'requesttoken':
                    $title = 'Invoice - Request Token';
                    $invoice_type = 1;
                    break;
                case 'waitinglist':
                    $title = 'Invoice - Waiting List';
                    $invoice_type = 2;
                    break;
                case 'processing':
                    $title = 'Invoice - Diproses';
                    $invoice_type = 3;
                    break;
                case 'done':
                    $title = 'Invoice - Selesai';
                    $invoice_type = 4;
                    break;
                case 'cancelled':
                    $title = 'Invoice - Dibatalkan';
                    $invoice_type = 5;
                    break;
                
                default:
                    break;
            }
        }

        $data = [
            "title" => $title,
            "invoice_type" => $invoice_type,
            "allowed" => $this->access
        ];

        return view('admin.invoice.index', $data);
    }

    public function get_offices(Request $request)
    {
        $offices = DB::table('offices')
            ->select('id', 'name')
            ->where('active', '=', 1)
            ->orderBy('name', 'ASC');
        if (!is_admin() && !is_center_admin()) {
            $offices->where('id', '=', Auth::user()->id_office);
        }
        $offices = $offices->get();

        $list = [];
        foreach ($offices as $row) {
            if($row->id == Auth::user()->id_office){
                $list[] = array(
                "id" => $row->id,
                "text" => $row->name,
                "selected" => true
                );
            }
            else{
                $list[] = array(
                "id" => $row->id,
                "text" => $row->name,
                );  
            }
        }

        return response()->json([
            "data" => $list
        ]);
    }

    public function get_customers(Request $request)
    {
        $customers = Customer::notDeleted()
            ->orderBy('name', 'ASC');

        if (!empty($request->id_office)) {
            $customers->where('id_office', '=', $request->id_office);
        }
        $customers = $customers->get();

        $list[] = array(
            "id" => "0",
            "text" => "-- Pilih Customer --",
        );  

        foreach ($customers as $row) {
            $list[] = array(
                "id" => $row->id,
                "text" => $row->name,
            );  
        }

        return response()->json([
            "data" => $list
        ]);
    }

    public function get_invoices(Request $request){
        
        $draw   = $request->input('draw');
        $id_office = $request->id_office;
        $id_customer = $request->id_customer;
        $invoice_type = $request->invoice_type;

        $query = DB::table('accounting_invoices as ai')
            ->leftJoin('transactions as tr', 'tr.id', '=', 'ai.id_transaction')
            ->leftJoin('offices as of', 'of.id', '=', 'tr.id_office')
            ->leftJoin('customers as cr', 'cr.id', '=', 'tr.id_customer')
            ->select(
                'ai.id AS id_invoice',
                'tr.id AS id_transaction',
                'tr.id_office',
                'tr.id_customer',
                DB::raw('DATE_FORMAT(tr.transacted_on, \'%Y/%m/%d\') AS transacted_on'),
                'tr.cancelled_on',
                'tr.posted',
                'of.name AS name_office',
                'cr.name AS name_customer',
                'ai.invoice_number',
                'ai.amount AS due',
                'ai.discount_amount AS discount',
                DB::raw('(ai.amount - COALESCE(ai.discount_amount, 0)) AS total'),
                'ai.status AS status'
            )
            ->orderBy('tr.transacted_on', 'DESC');

        if (!(is_admin() && !is_center_admin())) {
            $query->where('tr.id_office', '=', Auth::user()->id_office);
        }
        else{
            if(!empty($id_office)){
                $query->where('tr.id_office', '=', $id_office);
            }
        }

        if(!empty($id_customer)){
            $query->where('tr.id_customer', '=', $id_customer);
        }

        if($invoice_type != ''){
            $query->where('ai.status', '=', $invoice_type);
        }

        $result = $query->get();

        foreach ($result as $key => $value) {
            $result[$key]->invoice_number = format_invoice($value->invoice_number);
	    	$result[$key]->total = format_money($value->total);

            $category = "";
	    	switch ($value->status) {
	    		case 1:
	    			$category = "requesttoken";
	    			$result[$key]->status_label = '<small class="badge badge-info"> Request Token </small>';
	    			break;
	    		case 2:
	    			$category = "waitinglist";
	    			$result[$key]->status_label = '<small class="badge badge-warning"> Waiting List </small>';
	    			break;
	    		case 3:
	    			$category = "processing";
	    			$result[$key]->status_label = '<small class="badge badge-primary"> Diproses </small>';
	    			break;
	    		case 4:
	    			$category = "done";
	    			$result[$key]->status_label = '<small class="badge badge-success"> Selesai </small>';
	    			break;
	    		case 5:
	    			$category = "cancel";
	    			$result[$key]->status_label = '<small class="badge badge-danger"> Dibatalkan </small>';
	    			break;
	    		
	    		default:
	    		$category = "confirm";
	    			$result[$key]->status_label = '<small class="badge badge-secondary"> Konfirmasi </small>';
	    			break;
	    	}

            $tools = "";
			
            $cancel_option = ($value->status < 3) ? '<option value="delete">Batal</option>' : '';
            $tools = '
            <select name="tools[]" class="form-control tool-act" data-id_office="'.$value->id_office.'" data-id_customer="'.$value->id_customer.'" onchange="invoiceTodo(this,\''.$value->id_invoice.'\', \''.$category.'\')">
            <option>--Pilih--</option>
            <option value="detail">Detail</option>
            '.$cancel_option.'
            </select>
            ';
			

			$result[$key]->tools = $tools;
        }

        return response()->json([
            "draw" => intval($draw),
            "recordsTotal" => count($result),
            "recordsFiltered" => count($result),
            "data" => $result
        ]);
    }

    public function calculate_invoices(){        
        $result = DB::table('accounting_invoices as ai')
            ->leftJoin('transactions as tr', 'tr.id', '=', 'ai.id_transaction')
            ->selectRaw("
                SUM(CASE WHEN ai.status = 0 THEN 1 ELSE 0 END) as status_0,
                SUM(CASE WHEN ai.status = 1 THEN 1 ELSE 0 END) as status_1,
                SUM(CASE WHEN ai.status = 2 THEN 1 ELSE 0 END) as status_2,
                SUM(CASE WHEN ai.status = 3 THEN 1 ELSE 0 END) as status_3
            ")
            ->where('tr.id_office', Auth::user()->id_office)
            ->first();

        return response()->json([
            "data" => $result
        ]);
    }
}
