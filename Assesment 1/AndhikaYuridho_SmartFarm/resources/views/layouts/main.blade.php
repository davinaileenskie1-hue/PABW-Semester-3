<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: black;
            color: white;
        }

        a {
            color: white;
        }

        a:hover {
            color: aqua;
        }
    </style>
</head>
<body>
    <h1>SmartFarm Kabupaten Tasikmalaya</h1>
    @include('partials.navbar')
    @yield('content')
    <footer>2026 SmartFarm - Kelompok Tani Maju Bersama Kabupaten Tasikmalaya</footer>
</body>
</html>