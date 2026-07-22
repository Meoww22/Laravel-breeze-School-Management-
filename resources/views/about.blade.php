@extends('layouts.app')

@section('title')
<title>About Us | EduManage</title>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
@endpush

@section('content')
{{-- sect 1 --}}

<div class="header">
    <div class="overlayss"></div>
    <h1>About Us</h1>
    <p>Simplifying school administration with modern technology!</p>
</div>

<section class="why-section">
    <div class="why-grid">

        <div class="why-content fade-left scroll-animate">
            <h2>Why Choose EduManage?</h2>
            <p>
                Designed by educators, for educators. We understand the real challenges of managing institutions.
            </p>

            <ul>
                <li>✔ Streamlined administration</li>
                <li>✔ Improved communication</li>
                <li>✔ Reduced paperwork</li>
                <li>✔ Real-time data access</li>
                <li>✔ Enhanced student outcomes</li>
                <li>✔ Comprehensive reporting</li>
            </ul>
        </div>

        <div class="cta-box fade-right scroll-animate">
            <h3>Ready to get started?</h3>
            <p>
                Join hundreds of schools already using EduManage.
            </p>
            <a href="{{ route('contact') }}" class="cta-btn">Contact Us Today</a>
        </div>

    </div>
<div class="stats stagger scroll-animate">
    <div class="stat-card" data-value="500">
        <h3><span class="counter">0</span>+</h3>
        <p>Schools</p>
    </div>

    <div class="stat-card" data-value="100000">
        <h3><span class="counter">0</span>+</h3>
        <p>Students</p>
    </div>

    <div class="stat-card" data-value="10000">
        <h3><span class="counter">0</span>+</h3>
        <p>Teachers</p>
    </div>

    <div class="stat-card" data-value="99">
        <h3><span class="counter">0</span>%</h3>
        <p>Satisfaction</p>
    </div>
</div>

{{-- JS --}}

<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".stat-card");

    const animateCounters = () => {
        counters.forEach(card => {
            const counter = card.querySelector(".counter");
            const target = +card.getAttribute("data-value");
            let current = 0;
            const increment = Math.ceil(target / 80);

            const update = () => {
                current += increment;
                if (current >= target) {
                    counter.innerText = target.toLocaleString();
                } else {
                    counter.innerText = current.toLocaleString();
                    requestAnimationFrame(update);
                }
            };
            update();
        });
    };

    let triggered = false;
    window.addEventListener("scroll", () => {
        const stats = document.querySelector(".stats");
        if (!stats) return;

        const top = stats.getBoundingClientRect().top;
        if (top < window.innerHeight && !triggered) {
            triggered = true;
            animateCounters();
        }
    });
});
</script>

</section>

{{-- sect 2 --}}
<section class="about-hero">
    <div class="about-container">
        <div class="about-text fade-left scroll-animate">
            <h1>Empowering Education Through Innovation</h1>
            <p>
                EduManage is a modern School Management System based in Pakistan,
                designed to simplify academic administration and enhance collaboration
                between institutions, educators, students, and parents.
            </p>
        </div>

<div class="about-image fade-right scroll-animate">
            <img src="{{ asset('images/education.jpg') }}" alt="Education Innovation">
        </div>
    </div>

    <div class="about-values">
<div class="values-container stagger scroll-animate">
        <div class="value-card">
            <h3>🎓 Our Mission</h3>
            <p>
                To transform educational management through secure, efficient,
                and intelligent digital solutions.
            </p>
        </div>

        <div class="value-card">
            <h3>🚀 Our Vision</h3>
            <p>
                To become a trusted technology partner for educational institutions
                across the region and beyond.
            </p>
        </div>

        <div class="value-card">
            <h3>🛡️ Our Values</h3>
            <p>
                Integrity, innovation, transparency, and excellence in every solution
                we deliver.
            </p>
        </div>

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
