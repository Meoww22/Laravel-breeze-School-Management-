<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students | EduManage</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/staff.css') }}">
<link rel="stylesheet" href="{{ asset('css/students.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
</head>

<body>

<div class="dashboard-container">

    <!-- LOGO -->
    <div class="logo">
        <a href="{{ route('staff.dashboard') }}">
            <i class="fa-solid fa-graduation-cap"> EduManage</i>
        </a>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <ul>
            <li class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <a href="{{ route('staff.dashboard') }}">Dashboard</a>
            </li>

            <li class="{{ request()->routeIs('staff.students') ? 'active' : '' }}">
                <a href="{{ route('staff.students') }}">Students</a>
            </li>

            <li class="{{ request()->routeIs('staff.teachers') ? 'active' : '' }}">
                <a href="{{ route('staff.teachers') }}">Teachers</a>
            </li>

            <li class="{{ request()->routeIs('staff.attendance') ? 'active' : '' }}">
                <a href="{{ route('staff.attendance') }}">Attendance</a>
            </li>

            <li class="{{ request()->routeIs('staff.classes') ? 'active' : '' }}">
                <a href="{{ route('staff.classes') }}">Classes</a>
            </li>

            <li class="{{ request()->routeIs('staff.contact') ? 'active' : '' }}">
                <a href="{{ route('staff.contact') }}">Contact Us</a>
            </li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <header class="topbar">
            <h1>Students</h1>

        </header>

        <!-- SEARCH -->
        <div class="students-toolbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <form method="GET">
                    <input type="text" name="search" placeholder="Search students..."
                           value="{{ request('search') }}">
                </form>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-wrapper fade-in">
            <table class="students-table ">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Grade</th>
                        <th>Class</th>
                        <th class="status-column">Status</th>
                        
                    </tr>
                </thead>

                <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->grade }}</td>
                        <td>{{ $student->class }}</td>
                        <td class="status-column">
                            <span class="status {{ $student->status }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        
                        <td class="center">

                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </main>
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
</body>
</html>
