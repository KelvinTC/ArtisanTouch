@extends('layouts.auth', ['title' => 'Sign In'])
@section('content')
<style>
.form-group {
    margin-bottom: 20px;
}
.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}
.btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    margin-bottom: 15px;
}
.btn:hover {
    opacity: 0.9;
}
.text-center {
    text-align: center;
}
.register-link {
    color: #667eea;
    text-decoration: none;
}
.register-link:hover {
    text-decoration: underline;
}
.alert {
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 5px;
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>

<form method="POST" action="/login">
    @csrf
    
    @if(session('message'))
        <div class="alert">{{ session('message') }}</div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif
    
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}" placeholder="Enter your email">
    </div>
    
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="Enter your password">
    </div>
    
    <button type="submit" class="btn">Sign In</button>
    
    <div class="text-center">
        <p>Don't have an account? <a href="/register" class="register-link">Sign Up</a></p>
    </div>
</form>
@endsection