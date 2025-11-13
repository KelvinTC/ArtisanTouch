@extends('layouts.auth', ['title' => 'Sign Up'])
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
.login-link {
    color: #667eea;
    text-decoration: none;
}
.login-link:hover {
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
.role-selection {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}
.role-option {
    flex: 1;
    padding: 15px;
    border: 2px solid #ddd;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}
.role-option:hover {
    border-color: #667eea;
}
.role-option.selected {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}
.role-option input {
    display: none;
}
</style>

<form method="POST" action="/register">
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
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}" placeholder="Enter your full name">
    </div>
    
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}" placeholder="Enter your email">
    </div>
    
    <div class="form-group">
        <label>I want to join as:</label>
        <div class="role-selection">
            <label class="role-option" onclick="selectRole('client')">
                <input type="radio" name="role" value="client" {{ old('role') == 'client' ? 'checked' : '' }}>
                <div><strong>Client</strong></div>
                <div>Find artisans for projects</div>
            </label>
            <label class="role-option" onclick="selectRole('artisan')">
                <input type="radio" name="role" value="artisan" {{ old('role') == 'artisan' ? 'checked' : '' }}>
                <div><strong>Artisan</strong></div>
                <div>Offer your craft services</div>
            </label>
        </div>
    </div>
    
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="Choose a password (min. 8 characters)">
    </div>
    
    <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirm your password">
    </div>
    
    <button type="submit" class="btn">Create Account</button>
    
    <div class="text-center">
        <p>Already have an account? <a href="/login" class="login-link">Sign In</a></p>
    </div>
</form>

<script>
function selectRole(role) {
    // Remove selected class from all options
    document.querySelectorAll('.role-option').forEach(option => {
        option.classList.remove('selected');
    });
    
    // Add selected class to clicked option
    event.currentTarget.classList.add('selected');
    
    // Set the radio button
    document.querySelector(`input[value="${role}"]`).checked = true;
}

// Initialize selection if there's an old value
document.addEventListener('DOMContentLoaded', function() {
    const checkedInput = document.querySelector('input[name="role"]:checked');
    if (checkedInput) {
        checkedInput.closest('.role-option').classList.add('selected');
    }
});
</script>
@endsection