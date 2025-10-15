<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Hiển thị form khôi phục mật khẩu
    public function showRecoverPasswordForm()
    {
        return view('auth.recoverpassword');
    }

    // Xử lý khôi phục mật khẩu
    public function recoverPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        $user = \App\Models\User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email không tồn tại trong hệ thống!'])->withInput();
        }
        $newPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        $user->password = \Hash::make($newPassword);
        $user->save();

        // Gửi email mật khẩu mới
        \Mail::raw('Mật khẩu mới của bạn là: ' . $newPassword, function($message) use ($user) {
            $message->to($user->email)->subject('Khôi phục mật khẩu');
        });

        return back()->with('success', 'Mật khẩu mới đã được gửi tới email của bạn.');
    }
    // Hiển thị form đổi mật khẩu
    public function changePasswordForm()
    {
        return view('auth.changepass');
    }

    // Xử lý đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);
        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }
        $user->password = Hash::make($request->new_password);
        $user->save();
        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
    public function editProfile()
    {
        $user = Auth::user();
        return view('auth.editprofile', compact('user'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
    
        // Validate dữ liệu
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'birthday' => 'nullable|date',
            'gender' => 'nullable|in:0,1,2', // 0: Female, 1: Male, 2: Other
            'phone' => 'nullable|string|max:20',
            'about' => 'nullable|string|max:1000',
        ]);
    
        // Ép kiểu integer cho gender
        $validated['gender'] = isset($validated['gender']) ? (int)$validated['gender'] : null;
    
        $user->fill($validated);
        $user->save();
    
        return redirect()->route('edit-profile')->with('success', 'Cập nhật thành công!');
    }
    // Hiển thị form đăng nhập
    public function showLogin()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        // Đăng nhập bằng username (nếu dùng email thì đổi lại)
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            // Đăng nhập thành công, lưu thông tin user vào session
            $user = Auth::user();
            session(['user_id' => $user->id, 'username' => $user->username, 'full_name' => $user->full_name, 'avatar' => $user->avatar]);
            return redirect('/');
        }

        // Đăng nhập thất bại
        return back()->withErrors(['login' => 'Tên đăng nhập hoặc mật khẩu không đúng'])->withInput();
    }
    // Hiển thị trang profile với dữ liệu user
    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }
}