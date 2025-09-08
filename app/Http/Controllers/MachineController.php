<?php

namespace App\Http\Controllers;

use App\Models\Offices;
use App\Models\Machines;
use App\Models\CuttingTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class MachineController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('machines');
        $this->access = build_access('machines');
    }

    public function index()
    {
        $id_office = session('userdata')['id_office'];
        if (is_admin() || is_center_admin())
            $machines = Machines::with('cuttingType', 'office')->where('deleted', 0)->orderBy('id_office')->orderBy('no_machine');
        else
            $machines = Machines::with('cuttingType', 'office')->where('deleted', 0)->where('id_office', $id_office)->orderBy('no_machine');

        $data = [
            "title" => "Mesin",
            "machines" => $machines->get(),
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "id_office" => is_admin() ? "" : $id_office,
            "cutting_types" => CuttingTypes::notDeleted()->orderBy('name', 'asc')->get(),
            "allowed" => $this->access
        ];

        return view('admin.machine.index', $data);
    }

    public function edit(Request $request)
    {
        $machine = Machines::with('cuttingType', 'office')->find($request->id);
        if ($machine) {
            return response()->json($machine);
        }
        return response()->json(['error' => 'Machine not found'], 404);
    }

    public function store(Request $request)
    {
        // Check unique combination id_office-id_cuttiing_type-no_machine
        $is_unique = Machines::where('id_office', $request->id_office)
            ->where('id_cutting_type', $request->id_cutting_type)
            ->where('no_machine', $request->prefix_machine . $request->no_machine)
            ->where('deleted', 0);

        if ($request->has('id') && $request->id != "") {
            // Exclude current record in edit mode
            $is_unique->where('id', '!=', $request->id);
        }

        if ($is_unique->count()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode mesin telah terdaftar!'
            ], 422);
        } else {
            // Save the machine data
            $machine = Machines::updateOrCreate(
                ['id' => $request->id],
                [
                    'id_office' => $request->id_office,
                    'id_cutting_type' => $request->id_cutting_type,
                    'no_machine' => $request->prefix_machine . $request->no_machine
                ]
            );

            return response()->json(['status' => 'success', 'data' => $machine]);
        }
    }

    public function destroy($id)
    {
        try {
            $machine = Machines::find($id);
            if ($machine) {
                $machine->softDelete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus mesin: ' . $e->getMessage());
        }
    }
}
