<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/map.css') }}">
    <title>Interactive Map - ResvBAR</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

    <div class="container">

       
        <div class="header-box">
            <div class="header-left">
                <div class="logo-container-small">
                    <div class="logo-text">Resv<span>BAR</span></div>
                </div>
                <div class="user-info">
                    <i class="fas fa-user"></i>
                    <span>Hello, {{ auth()->user()->name }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="header-right">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>    
            </form>
        </div>

        <div id="msg"></div>
        <div id="map"></div> 

    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="{{ asset('js/map.js') }}"></script>

</body>
</html>
