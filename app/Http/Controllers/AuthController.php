<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function tampilkanLogin()    { return view('auth.login'); }
    public function tampilkanDaftar()   { return view('auth.daftar'); }
    public function tampilkanLupaSandi(){ return view('auth.lupasandi'); }
    public function tampilkanVerifikasi(){ return view('auth.verifikasiotp'); }
    public function tampilkanReset()    { return view('auth.resetsandi'); }
    public function tampilkanSukses()   { return view('auth.sukses'); }
    public function dashboard()         { return view('admin.dashboard'); }
}