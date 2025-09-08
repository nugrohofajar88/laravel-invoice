<?php

namespace App\Http\Controllers;

use App\Models\Plat;
use App\Models\Offices;
use App\Models\PlatSizes;
use App\Models\PlatTypes;
use App\Models\PlatOrders;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PlatController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('price_plat');
        $this->access = build_access('price_plat');
    }

    public function index()
    {
        $id_office = session('userdata')['id_office'];
        if (!is_admin() && !is_center_admin()) {
            $plats = Plat::with('office')->where('plat_prices.deleted', 0)->where('plat_prices.id_office', $id_office)
                ->join('plat_types', 'plat_prices.id_plat', '=', 'plat_types.id')
                ->orderBy('plat_types.name')
                ->select('plat_prices.*', 'plat_types.name as name_plat')
                ->selectRaw("IF(plat_prices.discount > 0, plat_prices.price - (plat_prices.discount/100*plat_prices.price) , plat_prices.price) as price_end")
                ->get();
        } else {
            $plats = Plat::with('office')->where('plat_prices.deleted', 0)
                ->join('plat_types', 'plat_prices.id_plat', '=', 'plat_types.id')
                ->orderBy('plat_types.name')
                ->select('plat_prices.*', 'plat_types.name as name_plat')
                ->selectRaw("IF(plat_prices.discount > 0, plat_prices.price - (plat_prices.discount/100*plat_prices.price) , plat_prices.price) as price_end")
                ->get();
        }
        $data = [
            "title" => "Plat",
            "plats" => $plats,
            "plat_types" => PlatTypes::notDeleted()->orderBy('name', 'asc')->get(),
            "plat_sizes" => PlatSizes::orderBy('size', 'asc')->get(),
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "id_office" => is_admin() ? "" : $id_office,
            "allowed" => $this->access
        ];

        return view('admin.plat.index', $data);
    }

    public function get_registered_plat()
    {
        $plats = Plat::where('id_office', request('id_office'))
            ->where('id_plat', request('id_plat'))
            ->where('size', request('size'))
            ->where('deleted', 0)
            ->orderBy('id', 'desc')
            ->first();

        if ($plats != null) {
            return response()->json([
                'status' => 'success',
                'price' => format_money($plats->price)
            ]);
        } else {
            return response()->json([
                'status' => 'success',
                'price' => null
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_office' => 'required',
            'id_plat' => 'required',
            'size' => 'required',
            'qty' => 'required|integer|min:1',
            'price_purchase' => 'required|numeric|min:1',
            'price_sale' => 'required|numeric|min:1'
        ], [
            'id_office.required' => 'Kantor cabang harus diisi.',
            'id_plat.required' => 'Jenis plat harus diisi.',
            'size.required' => 'Ukuran plat harus diisi.',
            'qty.required' => 'Jumlah harus diisi.',
            'qty.integer' => 'Jumlah harus berupa angka bulat.',
            'qty.min' => 'Jumlah minimal 1.',
            'price_purchase.required' => 'Harga beli harus diisi.',
            'price_purchase.numeric' => 'Harga beli harus berupa angka.',
            'price_purchase.min' => 'Harga beli minimal 1.',
            'price_sale.required' => 'Harga jual harus diisi.',
            'price_sale.numeric' => 'Harga jual harus berupa angka.',
            'price_sale.min' => 'Harga jual minimal 1.'
        ]);

        try {
            DB::transaction(function () use ($request) {
                // Insert to office_plat_order table
                // and update to plat_prices table
                // or insert to plat_prices table if not exist
                $order = new PlatOrders();
                $order->id_office = $request->id_office;
                $order->id_plat = $request->id_plat;
                $order->size = $request->size;
                $order->qty = $request->qty;
                $order->price_purchase = unformat_money($request->price_purchase);
                $order->price_sale = unformat_money($request->price_sale);
                $order->handle_by_id = Auth::user()->id;
                $order->transacted_on = date('Y-m-d H:i:s');
                $order->save();

                // Update price_prices data if any
                $existingPlat = Plat::where('id_office', $request->id_office)
                    ->where('id_plat', $request->id_plat)
                    ->where('size', $request->size)
                    ->where('deleted', 0)
                    ->first();
                if ($existingPlat) {
                    $existingPlat->price = unformat_money($request->price_sale);
                    $existingPlat->qty = $existingPlat->qty + $request->qty;
                    $existingPlat->updated_on = get_current_datetime();
                    $existingPlat->updated_by = Auth::user()->id;
                    $existingPlat->save();
                } else {
                    $newPlat = new Plat();
                    $newPlat->id_office = $request->id_office;
                    $newPlat->id_plat = $request->id_plat;
                    $newPlat->size = $request->size;
                    $newPlat->price = unformat_money($request->price_sale);
                    $newPlat->discount = 0;
                    $newPlat->qty = $request->qty;
                    $newPlat->deleted = 0;
                    $newPlat->created_on = get_current_datetime();
                    $newPlat->created_by = Auth::user()->id;
                    $newPlat->save();
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => "Data pembelian plat berhasil disimpan.",
                'redirect' => route('plat.index')
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menambah pembelian plat: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data plat.'
            ]);
        }
    }

    public function edit($id)
    {
        try {
            $plat = Plat::with('office')->findOrFail($id);
            $plats = Plat::where('id_office', $plat->id_office)
                ->where('id_plat', $plat->id_plat)
                ->where('deleted', 0)
                ->orderBy('size', 'asc')
                ->get();

            $data = [
                "title" => ($this->access['update']) ? "Edit Harga Plat" : "Detil Plat",
                "plat" => $plat,
                "plat_types" => PlatTypes::notDeleted()->orderBy('name', 'asc')->get(),
                "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
                "existing_plat" => $plats,
                "allowed" => $this->access
            ];

            return view('admin.plat.edit', $data);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('plat.index')->with('error', 'Data plat tidak ditemukan.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::transaction(function () use ($request) {
                $ids = $request->id_price;
                $prices = $request->price;
                $discounts = $request->discount;
                $qtys = $request->qty;

                for ($i = 0; $i < count($ids); $i++) {
                    $plat = Plat::find($ids[$i]);
                    if ($plat->price != unformat_money($prices[$i]) || $plat->discount != floatval($discounts[$i]) || $plat->qty != floatval($qtys[$i])) {
                        // Log price change
                        $plat->price = unformat_money($prices[$i]);
                        $plat->discount = floatval($discounts[$i]);
                        $plat->qty = floatval($qtys[$i]);

                        $plat->updated_on = get_current_datetime();
                        $plat->updated_by = Auth::user()->id;
                        $plat->save();
                    }
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => "Data pembelian plat berhasil disimpan.",
                'redirect' => route('plat.index')
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menambah pembelian plat: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data plat.'
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $plat = Plat::findOrFail($id);
            $plat->deleted = 1;
            $plat->updated_on = get_current_datetime();
            $plat->updated_by = Auth::user()->id;
            $plat->save();

            return redirect()->route('plat.index')->with('success', 'Data plat berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('plat.index')->with('error', 'Data plat tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus data plat: ' . $e->getMessage());
            return redirect()->route('plat.index')->with('error', 'Terjadi kesalahan saat menghapus data plat.');
        }
    }
}
