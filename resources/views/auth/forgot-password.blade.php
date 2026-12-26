<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password? | WriteSmart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { min-height: 100vh; font-family: 'Poppins', Arial, sans-serif; background: #9b70f5 url('{{ asset("images/background.png") }}') center / cover no-repeat fixed; display: flex; align-items: center; justify-content: center; padding: 24px; color: #111; }
.card { width: 100%; max-width: 490px; background: rgba(255,255,255,.97); border-radius: 16px; padding: 25px 40px 32px; box-shadow: 0 5px 18px rgba(0,0,0,.12); }
.back { display: inline-flex; align-items: center; gap: 8px; color: #111; text-decoration: none; font-size: 14px; font-weight: 600; }
.back:hover { color: #6d28d9; }
.logo { display: block; width: 100px; height: 100px; object-fit: contain; margin: 8px auto; }
h1 { text-align: center; font-size: 28px; font-weight: 800; margin-bottom: 8px; }
.description { text-align: center; font-size: 14px; color: #555; line-height: 1.5; margin-bottom: 25px; }
.form-group { margin-bottom: 16px; }
label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 7px; }
.input-wrapper { position: relative; display: flex; align-items: center; }
.icon-left { position: absolute; left: 18px; color: #7b7b7b; pointer-events: none; }
.input-wrapper input { width: 100%; padding: 13px 45px; border: 2px solid #a855f7; border-radius: 50px; background: white; font-size: 14px; outline: none; }
.input-wrapper input:focus { border-color: #6d28d9; box-shadow: 0 0 0 3px rgba(168,85,247,.15); }
.eye { position: absolute; right: 16px; color: #8b5cf6; border: 0; background: transparent; cursor: pointer; padding: 4px; }
.submit { display: block; width: 80%; margin: 24px auto 0; padding: 13px; border: 0; border-radius: 50px; background: linear-gradient(135deg,#7c3aed,#6d28d9); color: white; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 10px rgba(109,40,217,.2); }
.submit:hover { background: #5b21b6; }
.error { color: #dc2626; font-size: 12px; margin: 6px 12px 0; }
.status { color: #15803d; font-size: 13px; margin-bottom: 16px; }
@media (max-width: 480px) { .card { padding: 22px; } h1 { font-size: 24px; } .submit { width: 100%; } }
    </style>
</head>
<body>
<main class="card">
    <a href="{{ route('login') }}" class="back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Login</a>
    <img class="logo" src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
    <h1>Forgot Password?</h1>
    <p class="description">Enter your registered email address to receive a password reset link.</p>
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        
        <div class="form-group">
            <label for="email">Email address</label>
            <div class="input-wrapper">
                <i class="fa-regular fa-envelope icon-left" aria-hidden="true"></i>
                <input id="email" name="email" type="email" placeholder="Enter your email address" value="{{ old('email') }}" required autofocus autocomplete="username">
                
            </div>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <button class="submit" type="submit">Send Reset Link</button>
    </form>
</main>

</body>
</html>
