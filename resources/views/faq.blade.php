@extends('layouts.app')

@section('title')
<title>FAQ | EduManage</title>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/faq.css') }}">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
@endpush

@section('content')
<section class="faq-section">
    <div class="faq-container">

        <h2 class="section-title">Frequently Asked Questions</h2>

        <div class="faq-list">

            <details class="faq-item">
                <summary>
                    What is the School Management System?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    The School Management System is a comprehensive platform designed to streamline administrative tasks for schools in Pakistan.
                </p>
            </details>

            <details class="faq-item">
                <summary>
                    What features does the system offer?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    Attendance tracking, grade management, timetable scheduling, and online communication between teachers, students, and parents.
                </p>
            </details>

            <details class="faq-item">
                <summary>
                    How can schools benefit from using this system?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    Schools improve efficiency by automating routine tasks, enhancing communication, and accessing real-time data.
                </p>
            </details>

            <details class="faq-item">
                <summary>
                    Is the system customizable for different schools?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    Yes, the system is fully customizable to meet the unique needs of different institutions.
                </p>
            </details>

            <details class="faq-item">
                <summary>
                    What support is available for users in Pakistan?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    We provide training sessions, technical assistance, and ongoing maintenance.
                </p>
            </details>

            <details class="faq-item">
                <summary>
                   Who can use the School Management System?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    The School Management System is designed for use by school administrators, teachers, administrative staff, students, and parents, ensuring efficient communication and effective management of academic and operational processes.
                </p>
            </details>
            <details class="faq-item">
                <summary>
                   What key features are included in the School Management System?
                    <span class="icon">⌄</span>
                </summary>
                <p>
                    The system includes essential features such as student admission management, attendance monitoring, fee and financial records, examination management, staff administration, and detailed academic reporting.
                </p>
            </details>

        </div>
    </div>
</section>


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
@endsection
