@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<style>
    body {
        background: #f0f2f5;
        font-family: 'Roboto', sans-serif;
    }
    .login-bg {
        min-height: 115vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .login-panel {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        padding: 36px 28px;
        max-width: 500px;
        width: 100%;
    }
    .login-panel h3 {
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
        padding: 16px 18px; /* tăng padding để ô dày và cao hơn */
        font-size: 16px;    /* chữ to hơn một chút */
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
        color: #ffffffff;
    }
</style>

<div class="login-bg">
    <div class="login-panel">
        <form action="{{ route('login.auth') }}" method="post">
            @csrf
            <h3>Login</h3>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username"
                    class="form-control" required autofocus
                    value="{{ old('username') }}"
                    oninvalid="this.setCustomValidity('Vui lòng nhập tên đăng nhập')"
                    oninput="this.setCustomValidity('')">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password"
                    class="form-control" required
                    oninvalid="this.setCustomValidity('Vui lòng nhập mật khẩu')"
                    oninput="this.setCustomValidity('')">
            </div>
            <div class="text-right mb-3">
                <a href="{{ route('recover-password')}}" class="forgot-password">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary">Sign in</button>

            <div class="text-center register-link">
                <p>Do you have account?</p><a href="{{ route('register') }}">Register here</a>
            </div>
        </form>
    </div>
</div>
@endsection
