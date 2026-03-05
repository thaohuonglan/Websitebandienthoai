<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    /* ================== THÊM USER ================== */
    public function insert_form(){
        return view('admin/user_insert_form');
    }

    public function action_insert(Request $request){
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'fullname' => 'required',
            'address'  => 'required'
        ]);

        Users::insert([
            'user_username' => $request->username,
            'user_password' => $request->password,
            'user_fullname' => $request->fullname,
            'user_address'  => $request->address,
            'user_role'     => 0
        ]);

        return redirect()->to('admin/danh-sach-nguoi-dung');
    }

    /* ================== CẬP NHẬT USER ================== */
    public function action_update(Request $request){
        $request->validate([
            'id'       => 'required',
            'username' => 'required',
            'fullname' => 'required',
            'address'  => 'required'
        ]);

        Users::where('user_id', $request->id)->update([
            'user_username' => $request->username,
            'user_fullname' => $request->fullname,
            'user_address'  => $request->address
        ]);

        return redirect()->to('admin/danh-sach-nguoi-dung');
    }

    /* ================== DANH SÁCH ================== */
    public function get_all(){
        $users = Users::all();
        return view('admin/user_list', compact('users'));
    }

    /* ================== XOÁ ================== */
    public function del($id){
        Users::where('user_id', $id)->delete();
        return redirect()->to('admin/danh-sach-nguoi-dung');
    }

    /* ================== FORM SỬA ================== */
    public function show($id){
        $user = Users::where('user_id', $id)->first();
        return view('admin/user_info_form', compact('user'));
    }

    /* ================== LOGIN ================== */
    public function login(){
        return view('admin/login');
    }

    public function action_login(Request $request){
        $request->validate([
            'username' => 'required',
            'pswd' => 'required'
        ]);

        $user = Users::where('user_username', $request->username)
                     ->where('user_password', $request->pswd)
                     ->first();

        if ($user) {
            Session::put('user', [
                'id' => $user->user_id,
                'username' => $user->user_username,
                'role' => $user->user_role
            ]);

            return $user->user_role == 1
                ? redirect()->to('admin/danh-sach-nguoi-dung')
                : redirect('/');
        }

        return back()->with('error', 'Sai tài khoản hoặc mật khẩu!');
    }

    public function logout(){
        Session::forget('user');
        return redirect()->to('admin/dang-nhap');
    }
}
