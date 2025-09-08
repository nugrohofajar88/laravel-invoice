<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Offices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('sales');
        $this->access = build_access('sales');
    }

    public function index()
    {

        if (!is_admin() && !is_center_admin()) {
            $sales = Sales::with('customer')->where('deleted', 0)->where('id_office', '=', Auth::user()->id_office)->orderBy('name')->get();
        } else {
            $sales = Sales::with('customer')->where('deleted', 0)->orderBy('name')->get();
        }

        $data = [
            "title" => "Sales",
            "sales" => $sales,
            "allowed" => $this->access
        ];

        return view('admin.sales.index', $data);
    }

    public function create()
    {
        $data = [
            "title" => "Tambah Sales",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "allowed" => $this->access
        ];

        return view('admin.sales.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_office' => 'required|exists:offices,id',
            'nik' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ], [
            'id_office.required' => 'Kantor Cabang harus dipilih.',
            'nik.required' => 'NIK harus diisi.',
            'name.required' => 'Nama harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.string' => 'Telepon harus berupa string.',
            'address.string' => 'Alamat harus berupa string.',
        ]);

        $sales = $request->all();
        $sales['created_on'] = get_current_datetime();
        $sales['created_by'] = Auth::user()->id;

        Sales::create($sales);

        return redirect()->route('sales.index')->with('success', 'Sales berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $data = [
            "title" => "Edit Sales",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "sales" => Sales::findOrFail($id),
            "allowed" => $this->access
        ];

        return view('admin.sales.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_office' => 'required|exists:offices,id',
            'nik' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ], [
            'id_office.required' => 'Kantor Cabang harus dipilih.',
            'nik.required' => 'NIK harus diisi.',
            'name.required' => 'Nama harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.string' => 'Telepon harus berupa string.',
            'address.string' => 'Alamat harus berupa string.',
        ]);

        $sales = Sales::findOrFail($id);
        $sales->update($request->all());

        return redirect()->route('sales.index')->with('success', 'Sales berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $sales = Sales::find($id);
            if ($sales) {
                $sales->softDelete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus sales: ' . $e->getMessage());
        }
    }
}
