<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <title>Register - ResvBAR</title>

</head>
<body>

    <div class="box">
        <div class="logo-container">
            <div class="logo-text">Resv<span>BAR</span></div>
        </div>        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Full Name" required> 
            <input type="email" name="email" placeholder="Email" required> 
            <input type="password" name="password" placeholder="Password" required> 
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required> 
            
            <button type="submit">Register </button>
        </form>

        <div class="footer-text">
           Already have an account?<a href="{{ route('login') }}">Login </a>
        </div>

        @if ($errors->any())
            <div class="error-msg">
                <ul style="margin: 0; padding-right: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

</body>
</html>