<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class AdminUserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }
}
