<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance | EduManage</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
<link rel="stylesheet" href="{{ asset('css/students.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
</head>

<body>
<div class="page-wrapper">  
<div class="dashboard-container">

    <div class="logo"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-graduation-cap">  EduManage</i></a></div>

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        

        <ul>
    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="{{ request()->routeIs('admin.students') ? 'active' : '' }}">
        <a href="{{ route('admin.students') }}">Students</a>
    </li>
    <li class="{{ request()->routeIs('admin.teachers') ? 'active' : '' }}">
        <a href="{{ route('admin.teachers') }}">Teachers</a>
    </li>
    <li class="{{ request()->routeIs('admin.attendance') ? 'active' : '' }}">
        <a href="{{ route('admin.attendance') }}">Attendance</a>
    </li>
    <li class="{{ request()->routeIs('admin.classes') ? 'active' : '' }}">
        <a href="{{ route('admin.classes') }}">Classes</a>
    </li>
    <li class="{{ request()->routeIs('admin.contact') ? 'active' : '' }}">
        <a href="{{ route('admin.contact') }}">Contact Us</a>
    </li>
</ul>


    </aside>
<div class="main-content">
    <header class="topbar">
    <h1>Attendance</h1>
</header>
<form method="GET" class="attendance-filters">
    <input type="date" name="date" value="{{ $date }}">
    <select name="grade">
        @for($g=1; $g<=12; $g++)
            <option value="{{ $g }}" @selected($g==$grade)>Grade {{ $g }}</option>
        @endfor
    </select>

    <select name="class">
        <option>A</option>
        <option>B</option>
        <option>C</option>
    </select>

    <button class="btn-load">Load</button>
</form>

<div class="attendance-summary">
    <div>Total Students: <strong>{{ $total }}</strong></div>
    <div class="present">Present: <strong>{{ $presentCount }}</strong></div>
    <div class="percentage">{{ $percentage }}%</div>
</div>

<form method="POST" action="{{ route('admin.attendance.store') }}">
@csrf
<input type="hidden" name="date" value="{{ $date }}">

<table class="students-table">
<thead>
<tr>
    <th>Roll No</th>
    <th>Student Name</th>
    <th class="center">Present</th>
</tr>
</thead>

<tbody>
@foreach($students as $student)
<tr>
    <td>{{ $student->id }}</td>
    <td>{{ $student->name }}</td>
    <td class="center">
        <input type="checkbox"
       name="attendance[{{ $student->id }}]"
       value="1"
       {{ $attendance->get($student->id)?->present ? 'checked' : '' }}>


    </td>
</tr>
@endforeach
</tbody>
</table>

<button class="btn-primary" style="margin-top:20px">
    Save Attendance
</button>

</form>
</div>
</div>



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
</div>
</body>
</html>
