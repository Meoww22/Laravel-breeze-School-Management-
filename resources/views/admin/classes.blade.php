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
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-graduation-cap"> EduManage</i>
            </a>
        </div>

        {{-- SIDEBARRRRRRRRRRR --}}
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

        {{-- MAIN CONTENT --}}
        <main class="main-content">

            <header class="topbar">
                <h1>Classes</h1>
                <button class="btn-primary" onclick="openModal()">
    <i class="fa-solid fa-plus"></i> Create Class
</button>

            </header>

            {{-- CARDS --}}
            <div class="cards-grid">
                @foreach($classRooms as $class)
                <div class="class-card fade-in">

                    <div class="card-header">
                        <h3>{{ $class->name }}</h3>
                        <span class="badge">{{ $class->students_count ?? '—' }} students</span>
                    </div>

                    <p class="sub">Grade {{ $class->grade }} - Section {{ $class->section }}</p>

                    <p><strong>Teacher:</strong> {{ $class->teacher }}</p>
                    <p><strong>Schedule:</strong> {{ $class->schedule }}</p>

                    <div class="card-actions">
                        <button class="btn-outline"
                                onclick="editClass(
                                {{ $class->id }},
                                '{{ $class->name }}',
                                '{{ $class->grade }}',
                                '{{ $class->section }}',
                                '{{ $class->teacher }}',
                                '{{ $class->schedule }}'
                                    )">
                                        Edit
                                            </button>

                        <button class="btn-outline">View Details</button>
                    </div>

                </div>
                @endforeach
            </div>

        </main>

    </div> {{-- dashboard-container END --}}

</div> {{-- page-wrapper END --}}

<!-- MODAL -->
<div class="modal" id="classModal">
    <div class="modal-box">

        <h2 id="modalTitle">Create Class</h2>

        <form method="POST" id="classForm">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <input type="text" name="name" id="name" placeholder="Class Name" required>
            <input type="number" name="grade" id="grade" placeholder="Grade" required>
            <input type="text" name="section" id="section" placeholder="Section" required>
            <input type="text" name="teacher" id="teacher" placeholder="Teacher" required>
            <input type="text" name="schedule" id="schedule" placeholder="Schedule" required>

            <div class="modal-actions">
                <button type="submit" class="btn-sa">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
</div>
    </div>
</div>
<script>
function openModal(){
    document.getElementById('classForm').action =
        "{{ route('admin.classes.store') }}";

    document.getElementById('modalTitle').innerText = 'Create Class';
    document.getElementById('classForm').reset();
    document.getElementById('classModal').style.display = 'flex';
}

function editClass(id, name, grade, section, teacher, schedule){
    document.getElementById('modalTitle').innerText = 'Edit Class';

    document.getElementById('classForm').action =
        "{{ url('admin/classes/update') }}/" + id;

    document.getElementById('name').value = name;
    document.getElementById('grade').value = grade;
    document.getElementById('section').value = section;
    document.getElementById('teacher').value = teacher;
    document.getElementById('schedule').value = schedule;

    document.getElementById('classModal').style.display = 'flex';
}

function closeModal(){
    document.getElementById('classModal').style.display = 'none';
}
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
