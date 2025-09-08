<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Offices;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('customers');
        $this->access = build_access('customers');
    }

    public function index()
    {
        $customers = Customer::whereHas('office', function ($query) {
            $query->where('deleted', 0);
        })->with('sales')->notDeleted()->orderBy('name');

        if (!is_admin() && !is_center_admin()) {
            $customers->where('id_office', '=', Auth::user()->id_office);
        }

        $data = [
            "title" => "Customer",
            "customers" => $customers->get(),
            "allowed" => $this->access
        ];
        return view('admin.customer.index', $data);
    }

    public function create()
    {
        if (!is_admin() && !is_center_admin()) {
            $sales = Sales::whereHas('office', function ($query) {
                $query->where('deleted', 0);
            })->where('deleted', 0)->where('id_office', '=', Auth::user()->id_office)->orderBy('name')->get();
        } else {
            $sales = Sales::whereHas('office', function ($query) {
                $query->where('deleted', 0);
            })->where('deleted', 0)->orderBy('name')->get();
        }

        $data = [
            "title" => "Tambah Customer",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "sales" => $sales,
            "allowed" => $this->access
        ];

        return view('admin.customer.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_office' => 'required|exists:offices,id',
            'id_sales' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ], [
            'id_office.required' => 'Kantor Cabang harus dipilih.',
            'id_sales.required' => 'Sales harus dipilih.',
            'name.required' => 'Nama harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.string' => 'Telepon harus berupa string.',
            'address.string' => 'Alamat harus berupa string.',
        ]);

        $customer = $request->all();
        $customer['created_on'] = get_current_datetime();
        $customer['created_by'] = Auth::user()->id;

        $customer = Customer::create($customer);

        return redirect()->route('customer.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!is_admin() && !is_center_admin()) {
            $sales = Sales::whereHas('office', function ($query) {
                $query->where('deleted', 0);
            })->where('deleted', 0)->where('id_office', '=', Auth::user()->id_office)->orderBy('name')->get();
        } else {
            $sales = Sales::whereHas('office', function ($query) {
                $query->where('deleted', 0);
            })->where('deleted', 0)->orderBy('name')->get();
        }

        $data = [
            "title" => "Edit Customer",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "sales" => $sales,
            "customer" => Customer::findOrFail($id),
            "allowed" => $this->access
        ];

        return view('admin.customer.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_office' => 'required|exists:offices,id',
            'id_sales' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ], [
            'id_office.required' => 'Kantor Cabang harus dipilih.',
            'id_sales.required' => 'Sales harus dipilih.',
            'name.required' => 'Nama harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.string' => 'Telepon harus berupa string.',
            'address.string' => 'Alamat harus berupa string.',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('customer.index')->with('success', 'Customer berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $customer = Customer::find($id);
            if ($customer) {
                $customer->softDelete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus sales: ' . $e->getMessage());
        }
    }
}
