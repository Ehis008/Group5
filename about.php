<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - GGK Hotel And Suites</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>

  <style>
    :root {
      --gold: #ffcc00;
      --muted-gold: #e6c84a;
      --deep-black: #000;
    }
    body {
      background: var(--deep-black);
      color: #f5f1da;
      -webkit-font-smoothing: antialiased;
      font-family: 'Poppins', sans-serif;
    }
    .hero {
      background: linear-gradient(180deg, rgba(0,0,0,0.6), rgba(0,0,0,0.85)), 
                  url('assets/images/Background1.jpg') center/cover no-repeat fixed;
      border-radius: 12px;
      padding: 80px 30px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.7);
      text-align: center;
    }
    .hero h1 {
      color: var(--gold);
      font-weight: 700;
      text-shadow: 0 2px 8px rgba(0,0,0,0.6);
    }
    .hero p {
      color: #fff;
      font-size: 1.1rem;
      opacity: 0.9;
    }
    .accent-line {
      width: 90px;
      height: 4px;
      background: var(--gold);
      border-radius: 5px;
      margin: 15px auto;
    }
    .content-card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.5);
    }
    .section-title {
      color: var(--gold);
      font-weight: 600;
    }
    .btn-gold {
      background: linear-gradient(90deg, var(--gold), var(--muted-gold));
      border: none;
      color: #000;
      font-weight: 600;
      border-radius: 8px;
      padding: 10px 25px;
    }
    .why-choose {
      background: linear-gradient(90deg, rgba(0,0,0,0.85), rgba(0,0,0,0.9)), url('assets/images/interior.jpg') center/cover;
      padding: 60px 20px;
      border-radius: 10px;
    }
    .why-choose .card {
      background: rgba(255,255,255,0.05);
      border: none;
      color: #fff;
      transition: transform 0.3s;
    }
    .why-choose .card:hover {
      transform: translateY(-8px);
    }
    .testimonial-card {
      background: rgba(255,255,255,0.03);
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.08);
      padding: 20px;
      color: #eee;
    }
    .testimonial-card p {
      font-style: italic;
    }
    .carousel-item img {
      height: 450px;
      object-fit: cover;
      border-radius: 12px;
    }
  </style>
</head>
<body>

<div class="container py-5">

  <!-- HERO SECTION -->
  <section class="hero animate__animated animate__fadeIn">
    <h1>About GGK Hotel And Suites</h1>
    <div class="accent-line"></div>
    <p>Experience luxury, elegance, and unforgettable moments. Our legacy speaks of excellence and hospitality.</p>
    <a href="rooms.php" class="btn btn-gold mt-3">Explore Our Rooms</a>
  </section>

  <!-- ABOUT CONTENT -->
  <section class="my-5" data-aos="fade-up">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="content-card h-100">
          <h2 class="section-title">Who We Are</h2>
          <p>GGK Hotels and Suites is a premier hospitality destination dedicated to luxury and comfort. Nestled in the heart of the city, we bring you elegance, convenience, and world-class service tailored for every guest.</p>
          <p>Our mission is to provide excellence in hospitality while offering memorable experiences that last a lifetime.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="content-card h-100">
          <h2 class="section-title">Our Story</h2>
          <p>Founded in 2010, we’ve evolved from a boutique lodge into one of the city’s finest hotels. With years of dedication and passion, we’ve built a legacy of trust and sophistication.</p>
          <ul>
            <li>2010 — 20-room boutique opening</li>
            <li>2015 — Added restaurant & lounge</li>
            <li>2020 — Introduced event & conference halls</li>
            <li>2025 — Full smart room upgrades</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section class="why-choose my-5" data-aos="fade-up">
    <h2 class="text-center section-title mb-4">Why Choose GGK Hotel?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-stars display-5 text-warning"></i>
          <h5 class="mt-3">Luxury Comfort</h5>
          <p>Relax in stylish rooms with premium amenities for your satisfaction.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-wifi display-5 text-warning"></i>
          <h5 class="mt-3">Free Wi-Fi & Smart Rooms</h5>
          <p>Enjoy uninterrupted connectivity and smart automation in every suite.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-shield-check display-5 text-warning"></i>
          <h5 class="mt-3">Safe & Secure</h5>
          <p>Our 24/7 security ensures your peace of mind throughout your stay.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="my-5 text-center" data-aos="fade-up">
    <h2 class="section-title mb-4">Guest Reviews</h2>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="testimonial-card mx-auto col-md-8">
            <p>"The hospitality was beyond amazing! I felt at home the moment I stepped in."</p>
            <h6 class="text-warning">– Aisha, Business Traveller</h6>
          </div>
        </div>
        <div class="carousel-item">
          <div class="testimonial-card mx-auto col-md-8">
            <p>"GGK Hotel is truly a gem. The rooms are elegant and the staff are so friendly!"</p>
            <h6 class="text-warning">– David, Tourist</h6>
          </div>
        </div>
        <div class="carousel-item">
          <div class="testimonial-card mx-auto col-md-8">
            <p>"Best hotel in town. Excellent service and top-notch dining experience."</p>
            <h6 class="text-warning">– Chinedu, Event Planner</h6>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </section>

  <!-- CONTACT PROMPT -->
  <div class="text-center mt-5 mb-5">
    <a href="contact.php" class="btn btn-gold btn-lg animate__animated animate__pulse animate__infinite">Get in Touch</a>
  </div>

  <?php include 'includes/footer.php'; ?>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>


