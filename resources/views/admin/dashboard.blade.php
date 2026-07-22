<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | EduManage</title>

<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>

<div class="dashboard-container">

    <div class="logo"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-graduation-cap">  EduManage</i></a></div>

    <!-- SIDEBAR -->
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

    <!-- MAIN -->
    <main class="main-content">

        <header class="topbar">
    <div class="welcome">
        <h3>Welcome, {{ auth()->user()->name }}</h3>
        <span class="role">{{ ucfirst(auth()->user()->role) }}</span>
    </div>

    <button class="logout-top-btn" onclick="openLogoutModal()">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </button>
</header>


        <header class="topbar">
            <h1>Admin Panel</h1>
        </header>

        <section class="cards">
            <div class="card blue">
                <h4>Total Students</h4>
                <h2>{{ $totalStudents }}</h2>
                <span>+12% from last month</span>
            </div>

            <div class="card green">
                <h4>Total Teachers</h4>
                <h2>{{ $totalTeachers }}</h2>
                <span>+3% from last month</span>
            </div>

            <div class="card purple">
                <h4>Active Classes</h4>
                <h2>{{ $activeClasses }}</h2>
                <span>+5% from last month</span>
            </div>

            <div class="card gold">
                <h4>Avg Attendance</h4>
                <h2>{{ number_format($attendanceAvg,1) }}%</h2>
                <span>+2% from last month</span>
            </div>
        </section>

        <section class="charts">
            <div class="chart-box">
                <h3>Student Enrollment Trend</h3>
                <canvas id="enrollmentChart"></canvas>
            </div>

            <div class="chart-box">
                <h3>Grade Distribution</h3>
                <canvas id="gradeChart"></canvas>
            </div>
        </section>
        

    </main>
</div>

<script>
new Chart(document.getElementById('enrollmentChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun'],
        datasets: [{
            label: 'Students',
            data: {{ json_encode($enrollmentData) }},
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.2)',
            tension: 0.4,
            fill: true
        }]
    }
});

new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels: ['A','B','C','D','F'],
        datasets: [{
            label: 'Count',
            data: [450,680,520,180,60],
            backgroundColor: '#8b5cf6'
        }]
    }
});
</script>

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

<!-- LOGOUT MODAL -->

<div id="logoutModal" class="modal">
    <div class="modal-content">
        <h2>Confirm Logout</h2>
        <p>Are you sure you want to logout?</p>

        <div class="modal-actions">
            <button onclick="closeLogoutModal()" class="btn-cancel">Cancel</button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Yes, Logout</button>
            </form>
        </div>
    </div>
</div>

<script>
function openLogoutModal() {
    document.getElementById('logoutModal').style.display = 'block';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}
</script>


</body>
</html>
