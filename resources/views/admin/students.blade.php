<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students | EduManage</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/students.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">

</head>
<body>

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

    {{-- MAIN --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">
            <h1>Students</h1>
            <button class="btn-primary" onclick="openStudentModal()">
    <i class="fa-solid fa-plus"></i> Add Student
</button>

        </header>

        {{-- SEARCH --}}
        <div class="students-toolbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <form method="GET">
    <input type="text"
           name="search"
           placeholder="Search students..."
           value="{{ request('search') }}">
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
                        <th>Grade</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th class="center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->grade }}</td>
                        <td>{{ $student->class }}</td>
                        <td>
                            <span class="status active">{{ $student->status }}</span>
                        </td>
                        <td class="center">


                            
        {{-- EDIT BUTTON --}}
        <button class="icon-btn edit"
            onclick="openEditModal(
                '{{ $student->id }}',
                '{{ $student->name }}',
                '{{ $student->email }}',
                '{{ $student->grade }}',
                '{{ $student->class }}',
                '{{ $student->status }}'
            )">
            <i class="fa-solid fa-pen"></i>
        </button>


                            <form method="POST"
      action="{{ route('admin.students.destroy', $student->id) }}"
      style="display:inline;">
    @csrf
    @method('DELETE')

    <button class="icon-btn delete"
            onclick="return confirm('Are you sure you want to delete this student?')">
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

    <div id="studentModal" class="modal">
    <div class="modal-content">
        <h2>Add Student</h2>

        <form method="POST" action="{{ route('admin.students.store') }}">
            @csrf

            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="number" name="grade" placeholder="Grade" required>

            <select name="class" required>
                <option value="">Select Class</option>
                <option>A</option>
                <option>B</option>
                <option>C</option>
            </select>

            <div class="modal-actions">
                <button type="button" class= 'btn-cancel' onclick="closeStudentModal()">Cancel</button>
                <button type="submit" class="btn-sa">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function openStudentModal() {
    document.getElementById('studentModal').style.display = 'block';
}

function closeStudentModal() {
    document.getElementById('studentModal').style.display = 'none';
}
</script>

<div id="editStudentModal" class="modal">
    <div class="modal-content">
        <h2>Edit Student</h2>

        <form method="POST" id="editStudentForm">
            @csrf
            @method('PUT')

            <input type="text" name="name" id="editName" required>
            <input type="email" name="email" id="editEmail" required>
            <input type="number" name="grade" id="editGrade" required>

            <select name="class" id="editClass">
                <option>A</option>
                <option>B</option>
                <option>C</option>
            </select>

            <select name="status" id="editStatus">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

            <div class="modal-actions">
                <button type="button" class= 'btn-cancel' onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, email, grade, studentClass, status) {
    document.getElementById('editStudentForm').action =
        `/admin/students/${id}`;

    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editGrade').value = grade;
    document.getElementById('editClass').value = studentClass;
    document.getElementById('editStatus').value = status;

    document.getElementById('editStudentModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editStudentModal').style.display = 'none';
}
</script>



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
