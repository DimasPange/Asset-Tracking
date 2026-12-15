<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SirkulasiQrController extends Controller
{
    function index()
    {
        return view('admin.scan');
    }
    //
}
