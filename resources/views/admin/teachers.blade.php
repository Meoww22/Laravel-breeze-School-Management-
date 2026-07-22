<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teachers | EduManage</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/students.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
</head>
<body>

<div class="dashboard-container">

    <div class="logo">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-graduation-cap"> EduManage</i>
        </a>
    </div>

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

    {{-- MAIN --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">
            <h1>Teachers</h1>
            <button class="btn-primary" onclick="openTeacherModal()">
                <i class="fa-solid fa-plus"></i> Add Teacher
            </button>
        </header>

        {{-- SEARCH --}}
        <div class="students-toolbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <form method="GET">
                    <input type="text" name="search" placeholder="Search teachers..." value="{{ request('search') }}">
                </form>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-wrapper fade-in">
            <table class="students-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Experience</th>
                        <th>Status</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->subject }}</td>
                        <td>{{ $teacher->experience }} yrs</td>
                        <td>
                            <span class="status active">{{ $teacher->status }}</span>
                        </td>
                        <td class="center">

                            {{-- EDIT --}}
                            <button class="icon-btn edit"
                                onclick="openEditTeacherModal(
                                    '{{ $teacher->id }}',
                                    '{{ $teacher->name }}',
                                    '{{ $teacher->email }}',
                                    '{{ $teacher->subject }}',
                                    '{{ $teacher->experience }}',
                                    '{{ $teacher->status }}'
                                )">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            {{-- DELETE --}}
                            <form method="POST"
                                  action="{{ route('admin.teachers.destroy', $teacher->id) }}"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn delete"
                                    onclick="return confirm('Are you sure you want to delete this teacher?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>

    {{-- ADD TEACHER MODAL --}}
    <div id="teacherModal" class="modal">
        <div class="modal-content">
            <h2>Add Teacher</h2>

            <form method="POST" action="{{ route('admin.teachers.store') }}">
                @csrf

                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="subject" placeholder="Subject" required>
                <input type="number" name="experience" placeholder="Experience (Years)" required>

                <select name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeTeacherModal()">Cancel</button>
                    <button type="submit" class="btn-sa">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDIT TEACHER MODAL --}}
    <div id="editTeacherModal" class="modal">
        <div class="modal-content">
            <h2>Edit Teacher</h2>

            <form method="POST" id="editTeacherForm">
                @csrf
                @method('PUT')

                <input type="text" name="name" id="editName" required>
                <input type="email" name="email" id="editEmail" required>
                <input type="text" name="subject" id="editSubject" required>
                <input type="number" name="experience" id="editExperience" required>

                <select name="status" id="editStatus">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <div class="modal-actions">
                    <button type="button" onclick="closeEditTeacherModal()">Cancel</button>
                    <button type="submit" class="btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- SCRIPTS --}}
<script>
function openTeacherModal() {
    document.getElementById('teacherModal').style.display = 'block';
}
function closeTeacherModal() {
    document.getElementById('teacherModal').style.display = 'none';
}

function openEditTeacherModal(id, name, email, subject, experience, status) {
    document.getElementById('editTeacherForm').action = `/admin/teachers/${id}`;

    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editSubject').value = subject;
    document.getElementById('editExperience').value = experience;
    document.getElementById('editStatus').value = status;

    document.getElementById('editTeacherModal').style.display = 'block';
}
function closeEditTeacherModal() {
    document.getElementById('editTeacherModal').style.display = 'none';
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
