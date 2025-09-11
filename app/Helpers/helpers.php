<?php

use App\Models\Offices;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (!function_exists('set_parent_url')) {
    function set_parent_url($url)
    {
        $data = DB::table('menu')->whereIn('id', function ($query) use ($url) {
            $query->select('parent_id')
                ->from('menu')
                ->where('url', $url);
        })->first();

        $data2 = DB::table('menu')->where('url', $url)->select('id AS active_menu_id', 'parent_id AS active_menu_parent_id')->first();

        $userdata = session('userdata', []);
        $userdata = !empty($data) ? array_merge($userdata, (array)$data) : $userdata;
        $userdata = !empty($data2) ? array_merge($userdata, (array)$data2) : $userdata;
        // echo "<pre>";
        // print_r($userdata);
        // die();
        session(['userdata' => $userdata]);
    }
}

if (!function_exists('logged_in')) {
    function logged_in()
    {
        if (Auth::check()) {
            return true;
        }

        return false;
    }
}

if (!function_exists('build_menu')) {
    function build_menu()
    {
        $html = "";

        $group_id = session('userdata')['group_id'];

        $raw = DB::table('groups_access AS ga')
            ->leftJoin('menu AS mm', 'mm.id', '=', 'ga.menu_id')
            ->whereRaw('ga.group_id = ? AND ga.active = ? AND ga.read = ? AND mm.publish = ?', [$group_id, 1, 1, 1])
            ->select('mm.*', 'ga.create', 'ga.read', 'ga.update', 'ga.delete')
            ->orderBy('mm.parent_id')
            ->orderBy('mm.sort')
            ->get()->toArray();


        $html = '<div class="sidebar-heading">Main Menu</div>';

        $html .= html_ordered_menu(object_to_array($raw));

        return $html;
    }
}

if (!function_exists('html_ordered_menu')) {
    function html_ordered_menu($array, $parent_id = 0, $already_opened = 0)
    {
        $userdata = session('userdata');

        $menu_html = '';

        if ($parent_id == 0) {
        } else {
            if (has_child_menu($array, $parent_id) > 0) {
                $show = ($parent_id == $userdata['active_menu_parent_id']) ? "show" : "";

                $menu_html = '
                <div id="collapse' . $parent_id . '" class="collapse ' . $show . '" aria-labelledby="heading' . $parent_id . '"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">';
            }
        }

        foreach ($array as $element) {
            if ($element['parent_id'] == $parent_id) {
                $url = (empty($element['url'])) ? '#' : url($element['url']);

                if (has_child_menu($array, $element['id']) > 0) {
                    $active = ($element['id'] == $userdata['active_menu_parent_id']) ? "active" : "";

                    $menu_html .= '
                        <li class="nav-item ' . $active . '" >
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse' . $element['id'] . '" aria-expanded="true"
                    aria-controls="collapse' . $element['id'] . '">
                                <i class="fas fa-fw ' . $element['icon'] . '"></i>
                                <span>' . $element['name'] . '</span>
                            </a>
                        
                        ';
                    $menu_html .= html_ordered_menu($array, $element['id'], $already_opened);
                    $menu_html .= '</li>';
                } else {
                    if ($parent_id == 0) {
                        $active = ($element['id'] == $userdata['active_menu_id']) ? "active" : "";
                        $menu_html .= '
                        <li class="nav-item ' . $active . '">
                            <a class="nav-link" href="' . url($element['url']) . '">
                                <i class="fas fa-fw ' . $element['icon'] . '"></i>
                                <span>' . $element['name'] . '</span>
                            </a>
                        
                        ';
                        $menu_html .= html_ordered_menu($array, $element['id'], $already_opened);
                        $menu_html .= '</li>';
                    } else {
                        $active = ($element['id'] == $userdata['active_menu_id']) ? "active" : "";
                        $badge = "";
                        if(in_array($element['url'], ['invoices_confirm', 'invoices_requesttoken', 'invoices_waitinglist', 'invoices_processing'])){
                            $stylebadge = "style='absolute; transform: scale(.98); transform-origin: top right; margin-top: -.25rem;'";

                            if($element['url'] == 'invoices_confirm'){
                                $badge = '<sup id="total-invoice-confirm" class="badge badge-secondary" '.$stylebadge.'>100</sup>';
                            }
                            else if($element['url'] == 'invoices_requesttoken'){
                                $badge = '<sup id="total-invoice-requesttoken" class="badge badge-secondary" '.$stylebadge.'>7</sup>';
                            }
                            else if($element['url'] == 'invoices_waitinglist'){
                                $badge = '<sup id="total-invoice-waitinglist" class="badge badge-secondary" '.$stylebadge.'>7</sup>';
                            }
                            else if($element['url'] == 'invoices_processing'){
                                $badge = '<sup id="total-invoice-processing" class="badge badge-secondary" '.$stylebadge.'>7</sup>';
                            }
                        }
                        $menu_html .= '<a  class="collapse-item ' . $active . '" href="' .  url($element['url']) . '">' . $element['name'].$badge.'</a>';
                    }
                }
            }
        }

        if ($parent_id == 0) {
        } else {
            if (has_child_menu($array, $parent_id) > 0) {
                $menu_html .= '</div></div>';
            }
        }

        return $menu_html;
    }
}

if (!function_exists('get_child_ids')) {
    function get_childs_id($id)
    {
        $data = DB::table('menu')
            ->where('parent_id', $id)
            ->select('id')
            ->get();

        $array = array();
        foreach (object_to_array($data) as $row) {
            $array[] = $row['id'];
        }

        return $array;
    }
}

if (!function_exists('has_child_menu')) {
    function has_child_menu($array, $id)
    {
        $child = 0;
        foreach ($array as $element) {
            if ($element['parent_id'] == $id) {
                $child++;
            }
        }

        return $child;
    }
}

if (!function_exists('build_access')) {
    function build_access($menu_name)
    {
        $html = "";

        $userdata = session('userdata');
        $group_id = isset($userdata['group_id']) ? $userdata['group_id'] : 0;

        $data = DB::table('groups_access AS ga')
            ->leftJoin('menu AS mm', 'mm.id', '=', 'ga.menu_id')
            ->where('ga.group_id', $group_id)
            ->where('ga.active', 1)
            ->where('mm.url', '!=', '')
            ->select('mm.url', 'ga.create', 'ga.read', 'ga.update', 'ga.delete')
            ->get();

        $access = array();
        foreach (object_to_array($data) as $key => $value) {
            $temp = explode("/", $value['url']);

            $menu = $temp[(count($temp) - 1)];
            $access[$menu] = array(
                "create" => $value['create'],
                "read" => $value['read'],
                "update" => $value['update'],
                "delete" => $value['delete']
            );
        }

        if (count($access) > 0 && isset($access[$menu_name]))
            return $access[$menu_name];
        else {
            $access[$menu_name] = array(
                "create" => 0,
                "read" => 0,
                "update" => 0,
                "delete" => 0
            );

            return $access[$menu_name];
        }
    }
}

if (!function_exists('has_right_access')) {
    function has_right_access($permission, $destination = "all")
    {
        if ($destination == "crud" && $permission["read"] == 1 && $permission["create"] == 1 && $permission["update"] == 1 && $permission["delete"] == 1) {
            return true;
        } else if ($destination == "cud" && $permission["create"] == 1 && $permission["update"] == 1 && $permission["delete"] == 1) {
            return true;
        } else if ($destination == "r" && $permission["read"] == 1) {
            return true;
        } else if ($destination == "c" && $permission["create"] == 1) {
            return true;
        } else if ($destination == "u" && $permission["update"] == 1) {
            return true;
        } else if ($destination == "d" && $permission["delete"] == 1) {
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('get_current_datetime')) {
    function get_current_datetime()
    {
        $date = Carbon::now()->setTimezone('Asia/Jakarta');

        return $date->toDateTimeString();
    }
}

if (!function_exists('get_long_current_date')) {
    function get_long_current_date()
    {
        $date = Carbon::now('Asia/Jakarta')->translatedFormat('l d F Y');

        $temp = explode(" ", $date);

        return Str::title(to_indonesian_day($temp[0])) . ", " . $temp[1] . " " . to_indonesian_month($temp[2]) . " " . $temp[3];
    }
}

if (!function_exists('get_short_current_date')) {
    function get_short_current_date()
    {
        $date = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y');

        $temp = explode(" ", $date);

        return $temp[0] . " " . Str::title(to_indonesian_month($temp[1])) . " " . $temp[2];
    }
}

if (!function_exists('to_indonesian_day')) {
    function to_indonesian_day($day = "")
    {
        switch (strtolower($day)) {
            case "sunday":
                return "minggu";
                break;
            case "monday":
                return "senin";
                break;
            case "tuesday":
                return "selasa";
                break;
            case "wednesday":
                return "rabu";
                break;
            case "thursday":
                return "kamis";
                break;
            case "friday":
                return "jumat";
                break;
            case "saturday":
                return "sabtu";
                break;
            default:
                return "";
                break;
        }
    }
}

if (!function_exists('to_indonesian_month')) {
    function to_indonesian_month($month = "")
    {
        switch (strtolower($month)) {
            case "january":
                return "januari";
                break;
            case "february":
                return "februari";
                break;
            case "march":
                return "maret";
                break;
            case "april":
                return "april";
                break;
            case "may":
                return "mei";
                break;
            case "june":
                return "juni";
                break;
            case "july":
                return "juli";
                break;
            case "august":
                return "agustus";
                break;
            case "september":
                return "september";
                break;
            case "october":
                return "oktober";
                break;
            case "november":
                return "november";
                break;
            case "december":
                return "desember";
                break;
            default:
                return "";
                break;
        }
    }
}

if (!function_exists('to_romawi')) {
    function to_romawi($month = 0)
    {
        switch (strtolower($month)) {
            case 1:
                return "I";
                break;
            case 2:
                return "II";
                break;
            case 3:
                return "III";
                break;
            case 4:
                return "IV";
                break;
            case 5:
                return "V";
                break;
            case 6:
                return "VI";
                break;
            case 7:
                return "VII";
                break;
            case 8:
                return "VIII";
                break;
            case 9:
                return "IX";
                break;
            case 10:
                return "X";
                break;
            case 11:
                return "XI";
                break;
            case 12:
                return "XII";
                break;
            default:
                return "";
                break;
        }
    }
}

if (!function_exists('to_digit')) {
    function to_digit($romawi = "I")
    {
        switch ($romawi) {
            case "I":
                return 1;
                break;
            case "II":
                return 2;
                break;
            case "III":
                return 3;
                break;
            case "IV":
                return 4;
                break;
            case "V":
                return 5;
                break;
            case "VI":
                return 6;
                break;
            case "VII":
                return 7;
                break;
            case "VIII":
                return 8;
                break;
            case "IX":
                return 9;
                break;
            case "X":
                return 10;
                break;
            case "XI":
                return 11;
                break;
            case "XII":
                return 12;
                break;
            default:
                return "";
                break;
        }
    }
}

if (!function_exists('format_invoice')) {
    function format_invoice($invoice_number)
    {
        // INV/01/001/8/2021
        $temp = explode("/", $invoice_number);
        if (count($temp) == 5) {
            $month = to_romawi($temp[3]);

            return $temp[0] . "/" . $temp[1] . "/" . $temp[2] . "/" . $month . "/" . $temp[4];
        }

        return $invoice_number;
    }
}

if (!function_exists('unformat_invoice')) {
    function unformat_invoice($invoice_number)
    {
        // INV/01/001/VIII/2021
        $temp = explode("/", $invoice_number);
        if (count($temp) == 5) {
            $month = to_digit($temp[3]);
            $month = str_pad($month, 2, "0", STR_PAD_LEFT);

            return $temp[0] . "/" . $temp[1] . "/" . $temp[2] . "/" . $month . "/" . $temp[4];
        }

        return $invoice_number;
    }
}

if (!function_exists('format_money')) {
    function format_money($number)
    {
        return number_format($number, 0, ',', '.');
    }
}

if (!function_exists('unformat_money')) {
    function unformat_money($money)
    {
        return str_replace(".", "", $money);
    }
}

if (!function_exists('number_to_text')) {
    function number_to_text($nilai)
    {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        if ($nilai < 12) {
            $temp = " " . $huruf[$nilai];
        } else if ($nilai < 20) {
            $temp = number_to_text($nilai - 10) . " belas";
        } else if ($nilai < 100) {
            $temp = number_to_text($nilai / 10) . " puluh" . number_to_text($nilai % 10);
        } else if ($nilai < 200) {
            $temp = " seratus" . number_to_text($nilai - 100);
        } else if ($nilai < 1000) {
            $temp = number_to_text($nilai / 100) . " ratus" . number_to_text($nilai % 100);
        } else if ($nilai < 2000) {
            $temp = " seribu" . number_to_text($nilai - 1000);
        } else if ($nilai < 1000000) {
            $temp = number_to_text($nilai / 1000) . " ribu" . number_to_text($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $temp = number_to_text($nilai / 1000000) . " juta" . number_to_text($nilai % 1000000);
        } else if ($nilai < 1000000000000) {
            $temp = number_to_text($nilai / 1000000000) . " milyar" . number_to_text(fmod($nilai, 1000000000));
        } else if ($nilai < 1000000000000000) {
            $temp = number_to_text($nilai / 1000000000000) . " trilyun" . number_to_text(fmod($nilai, 1000000000000));
        }
        return $temp;
    }
}

if (!function_exists('is_admin')) {
    function is_admin()
    {
        $group_name = session('userdata')['group_name'];

        if (strtolower($group_name) == 'administrator') {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_center_admin')) {
    function is_center_admin()
    {
        $group_name = session('userdata')['group_name'];

        if (strtolower($group_name) == 'admin pusat') {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_branch_admin')) {
    function is_branch_admin()
    {
        $group_name = session('userdata')['group_name'];

        if (strtolower($group_name) == 'admin cabang') {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_customer_services')) {
    function is_customer_services()
    {
        $group_name = session('userdata')['group_name'];

        if (strtolower($group_name) == 'customer service (cs)') {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_operator')) {
    function is_operator()
    {
        $group_name = session('userdata')['group_name'];

        if (strtolower($group_name) == 'operator alat') {
            return true;
        }

        return false;
    }
}

if (!function_exists('get_current_office')) {
    function get_current_office()
    {
        $id_office = session('userdata')['id_office'];

        $data  = Offices::find($id_office);

        return $data;
    }
}

if (!function_exists('parse_size')) {
    function parse_size($size)
    {
        $unit = preg_replace('/[^bkmgtpezy]/i', '', $size); // Remove the non-unit characters from the size.
        $size = preg_replace('/[^0-9\.]/', '', $size); // Remove the non-numeric characters from the size.
        if ($unit) {
            // Find the position of the unit in the ordered string which is the power of magnitude to multiply a kilobyte by.
            return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
        } else {
            return round($size);
        }
    }
}

if (!function_exists('formatSizeUnits')) {
    function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }

        return $bytes;
    }
}

if (!function_exists('is_valid_image')) {
    function is_valid_image($image_url)
    {
        $filename = $image_url;
        $error = '';
        $valid = true;
        $type = exif_imagetype($filename);
        switch ($type) {
            case 1:
                $isimage = @imagecreatefromgif($filename);
                $error .= (!$isimage) ? "extn - gif, but not a valid gif" : '  valid gif';
                $valid  = (!$isimage) ? false : true;
                break;
            case 2:
                $isimage = @imagecreatefromjpeg($filename);
                $error .= (!$isimage) ? "extn - jpg, but not a valid jpg" : '  valid jpg';
                $valid  = (!$isimage) ? false : true;
                break;
            case 3:
                echo "png : ";
                $isimage = @imagecreatefrompng($filename);
                $error .= (!$isimage) ? "extn - png, but not a valid png" : ' valid png';
                $valid  = (!$isimage) ? false : true;
                break;
            default: //if there is no exif data
                $error .= "Not an image";
                $valid  = false;
        }

        return $valid;
    }
}

if (!function_exists('generate_token')) {
    function generate_token($invoice_number, $no_machine, $no_order, $minutes)
    {
        $result = "";

        if (!empty($invoice_number) && !empty($no_machine) && !empty($no_order) && !empty($minutes)) {

            /*
                format plaintext: INV_KODE CABANG_TANGGAL_BULAN_TAHUN_#_NO.TOKEN_MENIT
                format key: J_KODE MESIN_KODE CABANG_12345ABCDEFGHI

                contoh (1):
                $invoice_number = "INV/01/001/VIII/2021";
                $no_order = "1";
                $minutes = 999;
                $no_machine = "B01";

                format plaintext: NV01001VIII2021#1999 --> I pada INV dihilangkan
                format key: JB010112345ABCDEFGHI

                contoh (2):
                $invoice_number = "INV/01/001/V/2021";
                $no_order = "1";
                $minutes = 999;
                $no_machine = "B01";

                format plaintext: NV01001V0002021#1999 --> sisa digit dari bulan isi sebelah kanan dengan 0 (nol) --> I pada INV dihilangkan
                format key: JB010112345ABCDEFGHI
                */

            $temp = explode("/", $invoice_number);
            $month = $temp[3];
            $month = str_pad($month, 4, "0", STR_PAD_RIGHT);
            $invoice_number = "V" . $temp[1] . $temp[2] . $month . $temp[4];
            $plaintext = str_replace("/", "", $invoice_number) . "#" . $no_order . str_pad($minutes, 4, "0", STR_PAD_LEFT);
            $key = "J" . $no_machine . $temp[1] . "12345ABCDEFGHI";

            $result = array(
                "plaintext" => $plaintext,
                "key_token" => $key,
                "token" => strtoupper(bin2hex(venkrip($key, $plaintext)))
            );
        }


        return $result;
    }
}

if (!function_exists('venkrip')) {
    function venkrip($key, $plaintext)
    {
        $j = $i = $shift = $offset = 0;
        $hasil = "";

        $shift_arr = array();
        for ($i = 0; $i < strlen($plaintext); $i++) {
            $shift = ord($key[$j]) - 47;

            $offset = (ord($plaintext[$i]) + $shift) % 256;
            $hasil .= chr($offset);

            $j++;
        }

        return $hasil;
    }
}

if (!function_exists('vcdecrypt')) {
    function vcdecrypt($key, $encryptedtext)
    {
        $j = $i = $shift = $offset = 0;
        $hasil = "";

        $shift_arr = array();
        for ($i = 0; $i < strlen($encryptedtext); $i++) {
            $shift = ord($key[$j]) - 47;

            $offset = (ord($encryptedtext[$i]) - $shift) % 256;
            if ($offset < 0) {
                $offset += 256;
            }
            $hasil .= chr($offset);

            $j++;
        }

        return $hasil;
    }
}

// change array of object to associative array
if (!function_exists('object_to_array')) {
    function object_to_array($objects)
    {
        $result = array();

        foreach ($objects as $obj) {

            foreach ($obj as $key => $val) {
                $temp[$key] = $val;
            }
            $result[] = $temp;
        }

        return $result;
    }
}

if (!function_exists('unset_session')) {
    /**
     * Hapus key tertentu dari array session
     */
    function unset_session(string $sessionKey, string|array $keys): void
    {
        $data = session($sessionKey, []);

        if (!is_array($data)) {
            return;
        }

        foreach ((array) $keys as $key) {
            unset($data[$key]);
        }

        session([$sessionKey => $data]);
    }
}
