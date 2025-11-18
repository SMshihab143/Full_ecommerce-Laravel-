<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;
session_start();
class AdminController extends Controller
{
    //
    public function login()
    {
        return view('admins.adminlogin');
    }


     public function show_dashboard(Request $request)
    {
        $admin_email = $request->email;
        $admin_password =md5($request->password);
        $result = Admin::where('email',$admin_email)->where('password',$admin_password)->first();

        if($result)
        {
            session::put('id',$result->id);
             session::put('name',$result->name);
            return Redirect::to('/admins/dashboard');
        }
        else {
            session::put('massage','Email or password invalid');
            return Redirect::to('/admins/login');
        }
    }
}
