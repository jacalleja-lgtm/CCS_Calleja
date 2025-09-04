<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College of Computer Studies</title>

    <link href="https://fonts.googleapis.com/css2?family=Trends+Sans+One&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family:  'Orbitron', sans-serif;  
        }

        body {
            background: linear-gradient(90deg, #000000, #3533cd);
            color: white;
        }
        
        .top-bar {
            background: #004aad;
            height: 15px;
            width: 100%;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 50px;
        }

        header h2 {
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 4px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #00c3ff;
        }

        nav a.active {
            color: white;
        }

        .content {
            padding: 40px 60px;
        }

        .content h1 {
            font-size: 45px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #ffffff;
            text-shadow: 0 0 15px #fff;
        }

        .content p {
            margin: 20px 0;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.6;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="top-bar"></div>

    <header>
        <h2>COLLEGE OF COMPUTER STUDIES</h2>
        <nav>
            <a href="{{ url('/home') }}" class="{{ request()->is('/') ? 'active' : '' }}">HOME</a>
            <a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">ABOUT US</a>
            <a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">CONTACT</a>
        </nav>
    </header>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
