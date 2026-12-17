<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // ==================== QUẢN LÝ USER (ADMIN) ====================

    public function getDanhSach()
    {
        $danhsach = User::all();
        return view('admin.user.user_list', ['user' => $danhsach]);
    }

    public function getThem()
    {
        $danhsach = Role::all();
        return view('admin.user.user_add', ['role' => $danhsach]);
    }

    public function postThem(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|min:5|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'ma_nv' => 'required|unique:users,ma_nv'
        ], [
            "name.required" => "Hãy nhập tên",
            "name.min" => "Tên phải dài hơn 5 ký tự",
            "name.max" => "Tên quá dài",
            "email.required" => "Hãy nhập email",
            "email.unique" => "Email đã tồn tại",
            "password.required" => "Hãy nhập mật khẩu",
            "ma_nv.required" => "Hãy nhập mã nhân viên",
            "ma_nv.unique" => "Mã nhân viên đã tồn tại"
        ]);

        $user = new User;
        $user->role_id = $request->role_id;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->ma_nv = $request->ma_nv;
        $user->save();

        return redirect()->route('admin.user.danhsach')->with('thongbao', 'Đã thêm thành công User');
    }

    public function getSua($id)
    {
        $user = User::find($id);
        $role = Role::all();
        return view('admin.user.sua_user', compact('user', 'role'));
    }

    public function postSua(Request $request, $id)
    {
        $user = User::find($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:5|max:50',
            'email' => 'required|email',
            'ma_nv' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user->role_id = $request->role_id;
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->ma_nv = $request->ma_nv;
        $user->save();

        return redirect()->route('admin.user.danhsach')->with('thongbao', 'SỬA THÀNH CÔNG!');
    }

    public function getXoa($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('admin.user.danhsach')->with('thongbao', 'Đã xoá thành công: ' . $user->name);
    }

    // ==================== LOGIN ADMIN ====================

    public function getLoginAdmin()
    {
        return view('layouts.dangnhap');
    }

    public function postLoginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Bạn chưa nhập email',
            'password.required' => 'Bạn chưa nhập mật khẩu'
        ]);

        // Dùng guard admin thay vì guard web
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            // Chỉ cho admin (role_id == 1) đăng nhập được
            if (Auth::guard('admin')->user()->role_id == 1) {
                return redirect()->route('admin.index');
            } else {
                Auth::guard('admin')->logout();
                return back()->with('thongbao', 'Bạn không có quyền truy cập!');
            }
        } else {
            return back()->with('thongbao', 'Đăng nhập thất bại!');
        }
    }

    public function getLogoutAdmin()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.dangnhap');
    }

    // ==================== RESET PASSWORD ====================

    public function postResetPassword($id)
    {
        $user = User::find($id);
        $user->password = bcrypt("123456");
        $user->save();

        return back()->with('thongbao', 'Đặt lại mật khẩu về mặc định thành công!');
    }
}
