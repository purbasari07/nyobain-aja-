<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth - BengkelKu</title>
    
    <!-- FAVICON -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><defs><linearGradient id=%22g%22 x1=%220%%22 y1=%220%%22 x2=%22100%%22 y2=%22100%%22><stop offset=%220%%22 stop-color=%22%231245cc%22/><stop offset=%22100%%22 stop-color=%22%2300cfff%22/></linearGradient></defs><rect width=%22100%22 height=%22100%22 rx=%2225%22 fill=%22url(%23g)%22/><text y=%2250%22 x=%2250%22 font-size=%2260%22 dominant-baseline=%22central%22 text-anchor=%22middle%22>🔧</text></svg>">

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    <!-- MAZER CSS -->
    <link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/app.css') }}">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f2f7ff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .auth-card {
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(67, 94, 190, 0.08);
            border: none;
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            background: #fff;
        }
        .auth-header {
            background: linear-gradient(135deg, #435ebe 0%, #2d4aa8 100%);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .auth-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(67, 94, 190, 0.15);
            border-color: #435ebe;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            background: #435ebe;
            border: none;
        }
        .btn-primary:hover {
            background: #2d4aa8;
        }
        
        /* BRAND LOGO */
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; justify-content: center; }
        .brand-logo {
            width: 48px; height: 48px; border-radius: 12px;
            background: linear-gradient(135deg, #1245cc, #00cfff);
            display: flex; align-items: center; justify-content: center; font-size: 24px;
            box-shadow: 0 4px 16px rgba(0,207,255,.35);
            color: white; margin: 0 auto 12px;
        }
        .brand-name { font-family: 'Syne', sans-serif; font-size: 26px; font-weight: 800; color: #ffffff; }
        .brand-name em { font-style: normal; color: #00cfff; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        @yield('content')
    </div>

</body>
</html>
