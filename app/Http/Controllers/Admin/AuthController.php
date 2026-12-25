<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function create()
    {
        return view('admin.auth.login');
    }
}
