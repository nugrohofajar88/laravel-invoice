<?php

namespace App\Http\Controllers;

use App\Models\Offices;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\OfficeSettings;
use PhpParser\Node\Stmt\TryCatch;
use App\Models\OfficeBankAccounts;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class OfficeController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('offices');
        $this->access = build_access('offices');
    }

    public function index()
    {
        $data = [
            "title" => "Kantor Cabang",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "allowed" => $this->access
        ];

        if (!is_admin() && !is_center_admin()) {
            return redirect()->route('officeEdit', Auth::user()->office->id)->with('success', 'Kantor Cabang berhasil ditambahkan.');
        } else {
            return view('admin.office.index', $data);
        }
    }

    public function create()
    {
        $data = [
            "title" => "Tambah Kantor Cabang",
        ];
        return view('admin.office.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'min_stock' => 'nullable|integer',
            'sales_compensation_percentage' => 'nullable|numeric',
            'invoice_person_name' => 'nullable|string|max:255',
            'invoice_person_position' => 'nullable|string|max:255',
            'active' => 'boolean',
        ], [
            'name.required' => 'Nama kantor cabang harus diisi.',
            'address.required' => 'Alamat kantor cabang harus diisi.',
            'city.required' => 'Kota kantor cabang harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'min_stock.integer' => 'Stok reminder harus berupa angka.',
            'sales_compensation_percentage.numeric' => 'Komisi sales harus berupa angka.',
        ]);

        $officeData = $request->only(['name', 'address', 'city', 'phone', 'website', 'email', 'active']);
        if (!isset($officeData['active'])) {
            $officeData['active'] = 0; // Default to inactive if not set
        }

        try {
            $officeData['created_on'] = get_current_datetime();
            $officeData['created_by'] = Auth::user()->id;

            $office = Offices::create($officeData);

            $officeSettings = $request->only(['min_stock', 'sales_compensation_percentage', 'invoice_person_name', 'invoice_person_position']);
            foreach ($officeSettings as $key => $value) {
                OfficeSettings::create([
                    'id_office' => $office->id,
                    'code' => Str::upper($key),
                    'value' => $value
                ]);
            }

            $bank_name = $request->only(['nama_bank']);
            $bank_no = $request->only(['norek']);
            $bank_owner = $request->only(['nama_pemilik']);

            for ($i = 0; $i < count($bank_name['nama_bank']); $i++) {
                if (!empty($bank_name['nama_bank'][$i])) {
                    OfficeBankAccounts::create([
                        'id_office' => $office->id,
                        'name' => $bank_name['nama_bank'][$i],
                        'number_account' => $bank_no['norek'][$i],
                        'owner_name' => $bank_owner['nama_pemilik'][$i]
                    ]);
                }
            }

            return redirect()->route('office.index')->with('success', 'Kantor Cabang berhasil ditambahkan.');
        } catch (\Exception  $e) {
            Log::error('Gagal menambah kantor cabang: ' . $e->getMessage());
            return back()->with('error', 'Gagal menambah kantor cabang. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $office_settings = array();
        foreach (OfficeSettings::where('id_office', $id)->get() as $setting) {
            $office_settings[$setting->code] = $setting->value;
        }

        $data = [
            "title" => ($this->access['update']) ? "Edit Kantor Cabang" : "Detil Kantor Cabang",
            "office" => Offices::findOrFail($id),
            "office_settings" => (object) $office_settings,
            "office_banks" => OfficeBankAccounts::where('id_office', $id)->get(),
            "allowed" => $this->access
        ];

        return view('admin.office.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'min_stock' => 'nullable|integer',
            'sales_compensation_percentage' => 'nullable|numeric',
            'invoice_person_name' => 'nullable|string|max:255',
            'invoice_person_position' => 'nullable|string|max:255',
            'active' => 'boolean',
        ], [
            'name.required' => 'Nama kantor cabang harus diisi.',
            'address.required' => 'Alamat kantor cabang harus diisi.',
            'city.required' => 'Kota kantor cabang harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'min_stock.integer' => 'Stok reminder harus berupa angka.',
            'sales_compensation_percentage.numeric' => 'Komisi sales harus berupa angka.',
        ]);

        $officeData = $request->only(['name', 'address', 'city', 'phone', 'website', 'email', 'active']);
        if (!isset($officeData['active'])) {
            $officeData['active'] = 0; // Default to inactive if not set
        }

        try {
            $office = Offices::findOrFail($id);
            $office->update($officeData);

            $officeSettings = $request->only(['min_stock', 'sales_compensation_percentage', 'invoice_person_name', 'invoice_person_position']);

            foreach ($officeSettings as $key => $value) {
                $setting = OfficeSettings::where("id_office", $id)->where("code", "=", Str::upper($key))->first();
                if ($setting) {
                    $setting->update(['value' => $value]);
                }
            }

            $bank_name = $request->only(['nama_bank']);
            $bank_no = $request->only(['norek']);
            $bank_owner = $request->only(['nama_pemilik']);

            OfficeBankAccounts::where('id_office', $id)->delete(); // Clear existing bank accounts 
            for ($i = 0; $i < count($bank_name['nama_bank']); $i++) {
                if (!empty($bank_name['nama_bank'][$i])) {
                    OfficeBankAccounts::create([
                        'id_office' => $office->id,
                        'name' => $bank_name['nama_bank'][$i],
                        'number_account' => $bank_no['norek'][$i],
                        'owner_name' => $bank_owner['nama_pemilik'][$i]
                    ]);
                }
            }

            return redirect()->route('office.index')->with('success', 'Kantor Cabang berhasil diperbarui.');
        } catch (\Exception  $e) {
            Log::error('Gagal menyimpan kantor cabang: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan kantor cabang. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            $office = Offices::find($id);
            if ($office) {
                $office->softDelete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus kantor cabang: ' . $e->getMessage());
        }
    }
}
