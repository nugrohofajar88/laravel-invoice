<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        set_parent_url('dashboard');
    }
    public function index()
    {
        $data = array(
            "title" => "Beranda",
        );
        build_menu();
        return view('dashboard', $data);
    }
}
