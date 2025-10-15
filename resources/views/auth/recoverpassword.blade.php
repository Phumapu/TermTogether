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
        <form action="{{ route('recover-password.send') }}" method="post">
            @csrf
            <h3>Recover Password</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autofocus value="{{ old('email') }}">
            </div>
            <button type="submit" class="btn btn-primary">Send new password</button>
            <div class="text-center register-link">
                <a href="{{ route('login.auth') }}">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
