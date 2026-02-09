<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <title>Login - ResvBAR</title>
   
</head>
<body>

    <div class="box">
        <div class="logo-container">
            <div class="logo-text">Resv<span>BAR</span></div>
        </div>

        <h2>Login</h2>
        @if (session('success'))
            <div class="success-msg">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" required> 
            <input type="password" name="password" placeholder="Password" required> 
            
            <button type="submit">Login</button>
        </form>

        <div class="footer-text">
           Don't have an account?<a href="{{ route('register') }}">Create a new account</a>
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