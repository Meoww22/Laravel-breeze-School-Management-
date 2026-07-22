<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Management System</title>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
    
    @stack('styles')


</head>
<body>

<nav class="navbar">
    
   <div class="logo"><a href="{{ route('home') }}"><i class="fa-solid fa-graduation-cap">  EduManage</i></a></div>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
        <li><a href="{{ route('faq') }}">FAQ</a></li>
        <li><a href="{{ route('login') }}" class="btn-outline">Login</a></li>
        <li><a href="{{ route('register') }}" class="btn-fill">Register</a></li>
    </ul>
</nav>

@yield('content')

</body>
</html>
