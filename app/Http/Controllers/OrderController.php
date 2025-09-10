<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('orders');
        $this->access = build_access('orders');
    }

    public function create($is_new_transaction = 1)
    {
        if($this->access['create'] != 1){
            return redirect()->back()->with('error', 'You do not have access to this page!');
        }
        
        
    }   
}
