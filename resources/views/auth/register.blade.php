@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<style>
    body {
        background: #f0f2f5;
        font-family: 'Roboto', sans-serif;
    }
    .register-bg {
        min-height: 120vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        margin-top: 100px; /* tránh bị header che */
    }
    .register-panel {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        padding: 36px 28px;
        max-width: 500px;
        width: 100%;
    }
    .register-panel h3 {
        margin-bottom: 28px;
        font-weight: 600;
        text-align: center;
        color: #00C4D8; /* xanh navy */
        font-size: 22px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-control {
        border-radius: 8px;
        height: 50px;
        padding: 12px 14px;
        font-size: 15px;
        border: 1px solid #ccc;
    }
    .form-control:focus {
        border-color: #00C4D8;
    }
    .btn-primary {
        margin-top:10px;
        background-color: #00C4D8;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #001f54;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,31,84,0.3);
    }
    .text-center.register-link {
        margin-top: 30px; /* nhích xuống vừa phải */
        font-size: 15px;
    }
    .text-center.register-link a {
        text-decoration: none;
        color: #00C4D8;
        font-weight: 500;
        transition: color 0.2s;
    }
    .text-center.register-link a:hover {
        color: #001f54;
    }
</style>

<div class="register-bg">
    <div class="register-panel">
    <form action="{{ route('register.store') }}" method="post">
        @csrf
        <h3>Register</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="form-group">
            <label for="name">Họ và tên</label>
            <input type="text" name="name" id="name" class="form-control" required
                value="{{ old('name') }}"
                oninvalid="this.setCustomValidity('Vui lòng nhập họ và tên')"
                oninput="this.setCustomValidity('')">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required
                value="{{ old('email') }}"
                oninvalid="this.setCustomValidity('Vui lòng nhập email hợp lệ')"
                oninput="this.setCustomValidity('')">
        </div>

        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" name="username" id="username" class="form-control" required
                value="{{ old('username') }}"
                oninvalid="this.setCustomValidity('Vui lòng nhập tên đăng nhập')"
                oninput="this.setCustomValidity('')">
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" name="password" id="password" class="form-control" required
                oninvalid="this.setCustomValidity('Vui lòng nhập mật khẩu')"
                oninput="this.setCustomValidity('')">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required
                oninvalid="this.setCustomValidity('Vui lòng nhập lại mật khẩu')"
                oninput="this.setCustomValidity('')">
        </div>

        <button type="submit" class="btn btn-primary">Đăng ký</button>

        <div class="text-center register-link">
            <p>Bạn đã có tài khoản?</p>
            <a href="{{ route('login.auth') }}">Đăng nhập</a>
        </div>
    </form>
    </div>
</div>
@endsection
