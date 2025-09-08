<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\PlatSizes;
use App\Models\PlatTypes;
use App\Models\CuttingTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class JasaController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('price_service');
        $this->access = build_access('price_service');
    }

    public function index()
    {
        $data = [
            "title" => "Jasa Potong",
            "services" => Jasa::where('service_prices.deleted', 0)
                ->join('plat_types', 'service_prices.id_plat', '=', 'plat_types.id')
                ->join('cutting_types', 'service_prices.id_cutting_type', '=', 'cutting_types.id')
                ->select('service_prices.*', 'plat_types.name as name_plat', 'cutting_types.name as name_machine')
                ->orderBy('cutting_types.name', 'asc')
                ->orderBy('plat_types.name', 'asc')
                ->orderByRaw('CAST(service_prices.size AS UNSIGNED) ASC')
                ->get(),
            "allowed" => $this->access
        ];
        return view('admin.jasa.index', $data);
    }

    public function create()
    {
        $data = [
            "title" => "Daftar Harga Jasa Potong",
            "plat_types" => PlatTypes::notDeleted()->orderBy('name', 'asc')->get(),
            "plat_sizes" => PlatSizes::orderBy('size', 'asc')->get(),
            "cutting_types" => CuttingTypes::orderBy('name', 'asc')->get(),
            "allowed" => $this->access
        ];

        return view('admin.jasa.create', $data);
    }

    public function serviceGeneratePrice(Request $request)
    {
        $id_plat = $request->id_plat;
        $id_cutting = $request->id_cutting_type;
        $plat_sizes = PlatSizes::orderBy('size', 'asc')->get();

        $result = Jasa::where('id_plat', $id_plat)
            ->where('id_cutting_type', $id_cutting)
            ->where('deleted', 0)
            ->orderByRaw('CAST(size AS UNSIGNED) ASC')
            ->get();

        $html = '';
        if ($result->count() > 0) {
            // Generate price logic here
            foreach ($result as $row) {
                $id = $row->id;
                $size = $row->size;
                $easy = format_money($row->easy);
                $medium = format_money($row->medium);
                $difficult = format_money($row->difficult);
                $perminute = format_money($row->perminute);
                $discount = $row->discount;

                $selectOptionSize = '<select class="custom-select name_size" name="name_size[]" onchange="checkSize(this)" >';
                foreach ($plat_sizes as $plat_size) {
                    $selected = ($plat_size->size == $size) ? 'selected' : '';
                    $selectOptionSize .= '<option value="' . $plat_size->size . '" ' . $selected . '>' . $plat_size->size . '</option>';
                }
                $selectOptionSize .= '<option value="0">Custom</option>';
                $selectOptionSize .= '</select>';

                $html .= '' .
                    '<tr>' .
                    '    <td class="text-center">' .
                    '        <input type="hidden" class="form-control input-sm" name="id_price[]" value="' . $id . '">' .
                    $selectOptionSize .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <input type="text" class="form-control input-sm money text-right" name="easy[]" value="' . $easy . '">' .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <input type="text" class="form-control input-sm money text-right" name="medium[]" value="' . $medium . '">' .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <input type="text" class="form-control input-sm money text-right" name="difficult[]" value="' . $difficult . '">' .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <input type="text" class="form-control input-sm money text-right" name="perminute[]" value="' . $perminute . '">' .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <input type="text" class="form-control input-sm disc text-center" name="discount[]" value="' . $discount . '">' .
                    '    </td>' .
                    '    <td class="text-center">' .
                    '        <div>' .
                    '            <button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button>' .
                    '            <button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>' .
                    '        </div>' .
                    '    </td>' .
                    '</tr>';
            }
        }

        // Provide empty row
        $selectOptionSize = '<select class="custom-select name_size" name="name_size[]" onchange="checkSize(this)">';
        foreach ($plat_sizes as $plat_size) {
            $selectOptionSize .= '<option value="' . $plat_size->size . '">' . $plat_size->size . '</option>';
        }
        $selectOptionSize .= '<option value="0">Custom</option>';
        $selectOptionSize .= '</select>';

        $html .= '' .
            '<tr>' .
            '    <td class="text-center">' .
            '        <input type="hidden" class="form-control input-sm" name="id_price[]" value="">' .
            $selectOptionSize .
            '    </td>' .
            '    <td class="text-center">' .
            '        <input type="text" class="form-control input-sm money text-right" name="easy[]" value="">' .
            '    </td>' .
            '    <td class="text-center">' .
            '        <input type="text" class="form-control input-sm money text-right" name="medium[]" value="">' .
            '    </td>' .
            '    <td class="text-center">' .
            '        <input type="text" class="form-control input-sm money text-right" name="difficult[]" value="">' .
            '    </td>' .
            '    <td class="text-center">' .
            '        <input type="text" class="form-control input-sm money text-right" name="perminute[]" value="">' .
            '    </td>' .
            '    <td class="text-center">' .
            '        <input type="text" class="form-control input-sm disc text-center" name="discount[]" value="">' .
            '    </td>' .
            '    <td class="text-center">' .
            '        <div>' .
            '            <button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button>' .
            '            <button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>' .
            '        </div>' .
            '    </td>' .
            '</tr>';


        echo $html;
    }

    public function store(Request $request)
    {
        if (!$this->access['create']) {
            return redirect()->route('service.index')->with('error', 'Anda tidak memiliki akses untuk menambah data.');
        }

        try {
            DB::transaction(function () use ($request) {
                $id_plat    = $request->id_plat;
                $id_cutting = $request->id_cutting;

                $id_price   = $request->id_price;
                $nama_size  = $request->name_size;
                $easy       = $request->easy;
                $medium     = $request->medium;
                $difficult  = $request->difficult;
                $perminute  = $request->perminute;
                $discount   = $request->discount;

                $item_new          = array();
                $item_update       = array();
                $item_update_ids   = array();

                for ($i = 0; $i < count($id_price); $i++) {
                    if ($easy[$i] == '' && $medium[$i] == '' && $difficult[$i] == '' && $perminute[$i] == '') {
                        continue;
                    }

                    if (isset($id_price[$i]) && !empty($id_price[$i])) {
                        $item_update[] = array(
                            "id" => $id_price[$i],
                            "id_plat" => $id_plat,
                            "id_cutting_type" => $id_cutting,
                            "size" => $nama_size[$i],
                            "easy" => unformat_money($easy[$i] ?? 0),
                            "medium" => unformat_money($medium[$i] ?? 0),
                            "difficult" => unformat_money($difficult[$i] ?? 0),
                            "per_minute" => unformat_money($perminute[$i] ?? 0),
                            "discount" => unformat_money($discount[$i] ?? 0),
                        );
                        $item_update_ids[] = $id_price[$i];
                    } else {
                        $item_new[] = array(
                            "id_plat" => $id_plat,
                            "id_cutting_type" => $id_cutting,
                            "size" => $nama_size[$i],
                            "easy" => unformat_money($easy[$i] ?? 0),
                            "medium" => unformat_money($medium[$i] ?? 0),
                            "difficult" => unformat_money($difficult[$i] ?? 0),
                            "per_minute" => unformat_money($perminute[$i] ?? 0),
                            "discount" => unformat_money($discount[$i] ?? 0),
                        );
                    }
                }

                $all_items = Jasa::where('id_plat', $id_plat)
                    ->where('id_cutting_type', $id_cutting)
                    ->where('deleted', 0)
                    ->get();

                // Insert new prices
                if (count($item_new) > 0) {
                    foreach ($item_new as $item) {
                        $item['deleted'] = 0;
                        Jasa::insert($item);
                    }
                }

                // Update existing prices 
                if (count($item_update) > 0) {
                    foreach ($item_update as $item) {
                        Jasa::where('id', $item['id'])->update($item);
                    }
                }

                // Mark deleted prices
                foreach ($all_items as $row) {
                    if (!in_array($row->id, $item_update_ids)) {
                        $row->deleted = 1;
                        $row->save();
                    }
                }
            });

            return redirect()->route('service.index')->with('success', 'Data jasa potong berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Gagal menambah harga jasa potong: ' . $e->getMessage());
            return redirect()->route('service.index')->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }
    public function edit($id)
    {
        try {
            $jasa = Jasa::with('plat_type', 'cutting')->findOrFail($id);
            // Add your edit logic here, for example:
            $data = [
                "title" => "Daftar Harga Jasa Potong",
                "jasa" => $jasa,
                "plat_types" => PlatTypes::notDeleted()->orderBy('name', 'asc')->get(),
                "plat_sizes" => PlatSizes::orderBy('size', 'asc')->get(),
                "cutting_types" => CuttingTypes::orderBy('name', 'asc')->get(),
                "allowed" => $this->access
            ];

            return view('admin.jasa.create', $data);
        } catch (ModelNotFoundException $e) {
            // Tangkap exception jika jasa tidak ditemukan
            // Alihkan pengguna kembali dengan pesan error
            return redirect()->back()->with('error', 'Maaf, data yang Anda cari tidak ditemukan.');
        }
    }

    function saveCustomSize(Request $request)
    {
        $size = $request->size;
        $size = trim($size);

        $start = ($size - 0.00001);
        $end = ($size + 0.00001);
        $exist = PlatSizes::whereBetween('size', [$start, $end])->first();

        if ($exist) {
            return response()->json(array("success" => 0, "msg" => "Size/ukuran telah terdaftar"));
        } else {
            PlatSizes::create(array("size" => $size));
            $sizes = PlatSizes::orderBy('size', 'asc')->get();

            $index = count($sizes) - 1;
            for ($i = 0; $i < count($sizes); $i++) {
                if ($sizes[$i]->size > $size) {
                    $index = $i - 1;

                    break;
                }
            }

            return response()->json(array("success" => 1, "msg" => "Size/ukuran berhasil disimpan", "size" => $size, "index" => $index));
        }
    }

    public function destroy($id)
    {
        try {
            $price = Jasa::find($id);
            if ($price) {
                $price->softDelete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus harga jasa potong: ' . $e->getMessage());
        }
    }
}
