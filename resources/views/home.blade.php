@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="overlay"></div>   

    <div class="hero-content animate scroll-animate">
        <h1>
            Enhance Your School's Efficiency <br>
            with
            Our Website
        </h1>

        <p>
            Streamline your school operations with our cutting-edge management 
            Website, tailored for <br> educational institutions in Pakistan.
        </p>

        <a href="{{ route('about') }}" class="btn-primary">Explore More</a>
    </div>
</section>

{{-- section2 --}}

<section class="about-section">
    <div class="about-container">

        <div class="about-image scroll-animate">
            <img src="{{ asset('images/ok4.jpeg') }}" alt="Education Technology">
            <div class="image-overlay"></div>
        </div>

        <div class="about-content scroll-animate">
            <h2>Empowering Education Through Innovation</h2>

            <p>
                School Management System, based in Pakistan, specializes in optimizing school
                management processes with cutting-edge technology. Our platform streamlines
                administrative tasks, enhances communication, and improves educational
                experiences for students and staff alike.
                <br><br>
                Committed to excellence, we partner with educational institutions to create
                a seamless environment that fosters growth and learning. Join us in
                transforming education for a brighter future.
            </p>

            <a href="{{ route('contact') }}" class="btn-primary">Contact</a>
        </div>

    </div>

    {{-- <div class="curve"></div> --}}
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

