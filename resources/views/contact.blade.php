@extends('layouts.app')

@section('title')
    <title>Contact Us | EduManage</title>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
@endpush

@section('content')
<div class="header">
    <div class="overlayss"></div>
    <h1>Contact Us</h1>
    <p>Have questions? We're here to help!</p>
</div>

<div class="container">
    <div class="form-card">
        <h2>Send us a Message</h2>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}">
            @csrf

            <input type="text" name="full_name" placeholder="Full Name *" required>
            <input type="email" name="email" placeholder="Email Address *" required>
            <input type="text" name="phone" placeholder="Phone Number">
            <input type="text" name="institution" placeholder="Institution Name">
            <textarea name="message" placeholder="Tell us how we can help..." required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>

    <div class="info">
        <h2>Get in Touch</h2>
        <p>Our team is ready to answer your questions and help you find the perfect solution for your institution.</p>

        <div class="info-box">
            <div class="icon">@</div>
            <div>
                <strong>Email</strong><br>
                info@edumanage.com<br>
                support@edumanage.com
            </div>
        </div>

        <div class="info-box">
            <div class="icon">☎</div>
            <div>
                <strong>Phone</strong><br>
                (555) 123-4567<br>
                Toll-Free: (800) 555-1234
            </div>
        </div>

        <div class="info-box">
            <div class="icon">📍</div>
            <div>
                <strong>Address</strong><br>
                Pakistan – Education Innovation Hub
            </div>
        </div>
    </div>

</div>


{{-- fOoTer --}}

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