<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Classes | EduManage</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/classes.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/students.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
</head>

<body>

<div class="page-wrapper">

    <div class="dashboard-container">

        <div class="logo">
            <a href="{{ route('staff.dashboard') }}">
                <i class="fa-solid fa-graduation-cap"> EduManage</i>
            </a>
        </div>

        {{-- SIDEBARRRRRRRRRRR --}}
        <aside class="sidebar">
            <ul>
    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('staff.dashboard') }}">Dashboard</a>
    </li>
    <li class="{{ request()->routeIs('admin.students') ? 'active' : '' }}">
        <a href="{{ route('staff.students') }}">Students</a>
    </li>
    <li class="{{ request()->routeIs('admin.teachers') ? 'active' : '' }}">
        <a href="{{ route('staff.teachers') }}">Teachers</a>
    </li>
    <li class="{{ request()->routeIs('admin.attendance') ? 'active' : '' }}">
        <a href="{{ route('staff.attendance') }}">Attendance</a>
    </li>
    <li class="{{ request()->routeIs('admin.classes') ? 'active' : '' }}">
        <a href="{{ route('staff.classes') }}">Classes</a>
    </li>
    <li class="{{ request()->routeIs('admin.contact') ? 'active' : '' }}">
        <a href="{{ route('staff.contact') }}">Contact Us</a>
    </li>
</ul>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="main-content">

            <header class="topbar">
                <h1>Classes</h1>
                
            </header>

            {{-- CARDS --}}
            <div class="cards-grid">
@foreach($classRooms as $class)
    <div class="class-card fade-in">

        <div class="card-header">
            <h3>{{ $class->name }}</h3>
            <span class="badge">
                {{ $class->students_count ?? '—' }} students
            </span>
        </div>

        <p class="sub">Grade {{ $class->grade }} - Section {{ $class->section }}</p>

        <p><strong>Teacher:</strong> {{ $class->teacher }}</p>
        <p><strong>Schedule:</strong> {{ $class->schedule }}</p>

        <div class="card-actions">
            <button class="btn-outline" disabled>
                View Only
            </button>
        </div>

    </div>
@endforeach
</div>


        </main>

    </div> {{-- dashboard-container END --}}

</div> {{-- page-wrapper END --}}


{{-- fOoTerrrrrrrrrrrrrr --}}

<footer class="site-footer scroll-animate">
    <div class="footer-container">

        <div class="footer-brand">
            <h3><i class="fa-solid fa-graduation-cap"> EduManage</i></h3>
            <p>Transforming Education for a Brighter Future</p>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h4>Contact</h4>
            <p>Email: info@edumanage.com</p>
            <p>Phone: +92 300 1234567</p>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 EduManage. All Rights Reserved.</p>
    </div>
</footer>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const scrollElements = document.querySelectorAll(".scroll-animate");

    function checkVisibility() {
        const triggerBottom = window.innerHeight * 0.9;

        scrollElements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;

            if(elementTop < triggerBottom) {
                el.classList.add("active");
            } else {
                el.classList.remove("active");
            }
        });
    }

    window.addEventListener('scroll', checkVisibility);
    window.addEventListener('resize', checkVisibility);
    checkVisibility();
});
</script>

</body>
</html>
