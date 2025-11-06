<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GGK Hotel And Suites</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>

  <style>
    :root {
      --gold: #ffcc00;
      --deep-black: #0a0a0a;
      --gray: #dcdcdc;
    }
    body {
      background: var(--deep-black);
      color: white;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* HERO CAROUSEL */
    .carousel-item {
      height: 100vh;
      min-height: 600px;
      background-size: cover;
      background-position: center;
      position: relative;
    }
    .carousel-item::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      z-index: 1;
    }
    .carousel-caption {
      position: absolute;
      top: 45%;
      transform: translateY(-50%);
      z-index: 2;
    }
    .carousel-caption h1 {
      font-size: 3rem;
      color: var(--gold);
      text-shadow: 0 0 15px #000;
      font-weight: 700;
      animation: fadeInDown 1.5s;
    }
    .carousel-caption p {
      color: #f5f5f5;
      font-size: 1.2rem;
      margin-top: 1rem;
      animation: fadeInUp 1.5s;
    }
    .carousel-caption .btn {
      margin-top: 20px;
      font-weight: 600;
      background: var(--gold);
      color: #000;
      border: none;
      transition: 0.3s;
    }
    .carousel-caption .btn:hover {
      background: #f7e08f;
      color: #000;
    }

    /* ROOM SECTION */
    .rooms-section {
      background: linear-gradient(135deg, #0a0a0a, #1b1b1b);
      padding: 60px 0;
      border-radius: 12px;
    }
    .room-card {
      background: rgba(0, 0, 0, 0.85);
      border: none;
      width: 18rem;
      border-radius: 15px;
      transition: transform 0.4s ease;
      overflow: hidden;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.5);
    }
    .room-card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.7);
    }
    .room-card img {
      transition: transform 0.6s ease;
    }
    .room-card:hover img {
      transform: scale(1.15);
    }
    .price {
      color: var(--gold);
      font-weight: bold;
      margin-bottom: 1rem;
    }

    /* SERVICES */
    .services-section {
      background: linear-gradient(135deg, #101010, #1c1c1c);
      padding: 60px 0;
      border-radius: 12px;
    }

    .service-card {
      background: rgba(0, 0, 0, 0.85);
      border: none;
      width: 18rem;
      border-radius: 15px;
      transition: transform 0.4s ease;
      overflow: hidden;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.5);
    }
    .service-card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.7);
    }
    .service-card img {
      transition: transform 0.6s ease;
    }
    .service-card:hover img {
      transform: scale(1.15);
    }

    /* TITLES */
    .section-title {
      color: var(--gold);
      text-transform: uppercase;
      font-weight: 700;
      text-align: center;
      margin-bottom: 40px;
    }

    /* ANIMATIONS */
    .slide-up {
      opacity: 0;
      transform: translateY(60px);
      transition: all 0.8s ease-out;
    }
    .slide-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>

<body class="text-white bg-dark">

<!-- HERO CAROUSEL -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('assets/images/Background1.jpg');">
      <div class="carousel-caption animate__animated animate__fadeIn">
        <h1>Welcome to GGK Hotels And Suites</h1>
        <p>Experience Comfort, Luxury, and Class.<br>Your comfort is our priority.</p>
        <a href="rooms.php" class="btn btn-lg">Book Now!</a>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('assets/images/room006.jpg');">
      <div class="carousel-caption animate__animated animate__fadeIn">
        <h1>Where Elegance Meets Hospitality</h1>
        <p>We redefine luxury through world-class service and unforgettable moments.</p>
        <a href="about.php" class="btn btn-lg">Learn More</a>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('assets/images/conf.jpg');">
      <div class="carousel-caption animate__animated animate__fadeIn">
        <h1>Events. Dining. Relaxation.</h1>
        <p>GGK Suites — the perfect venue for every occasion.</p>
        <a href="services.php" class="btn btn-lg">Explore Services</a>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- ABOUT SECTION -->
<div class="container py-5" data-aos="fade-up">
  <h2 class="section-title">About Us</h2>
  <p class="text-center col-md-10 mx-auto">
    GGK Hotels and Suites is a premier hospitality establishment located in the heart of Otukpo city. 
    We combine sophistication with comfort, offering modern rooms, fine dining, and personalized service. 
    Our guests enjoy a seamless experience built around excellence and satisfaction.
  </p>
</div>

<!-- ROOMS SECTION -->
<section class="rooms-section text-center" data-aos="fade-up">
  <h2 class="section-title">Our Rooms</h2>
  <div class="row g-4 justify-content-center">

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card room-card slide-up">
        <img src="assets/images/room001.jpg" alt="Standard Room" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Standard Room</h5>
          <p class="card-text">Perfect for solo travelers, equipped with modern comfort and elegance.</p>
          <p class="price">₦25,000 / night</p>
          <a href="rooms.php" class="btn btn-outline-light">View More</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card room-card slide-up">
        <img src="assets/images/room003.jpg" alt="Deluxe Room" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Deluxe Room</h5>
          <p class="card-text">Spacious and elegant, ideal for couples or business travelers.</p>
          <p class="price">₦40,000 / night</p>
          <a href="rooms.php" class="btn btn-outline-light">View More</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card room-card slide-up">
        <img src="assets/images/room006.jpg" alt="Suite" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Suites</h5>
          <p class="card-text">Luxury suites with breathtaking ambiance, ideal for premium comfort.</p>
          <p class="price">₦60,000 / night</p>
          <a href="rooms.php" class="btn btn-outline-light">View More</a>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- SERVICES SECTION -->
<section class="services-section text-center" data-aos="fade-up">
  <h2 class="section-title">Our Services</h2>
  <div class="row g-4 justify-content-center">

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card service-card slide-up">
        <img src="assets/images/res.jpg" alt="Restaurant" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Restaurant & Cafeteria</h5>
          <p class="card-text">Enjoy world-class cuisine prepared by our seasoned chefs in a serene atmosphere.</p>
          <a href="services.php" class="btn btn-outline-light mt-2">View More</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card service-card slide-up">
        <img src="assets/images/gym-img.jpg" alt="Gym" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Gym & Fitness</h5>
          <p class="card-text">Fully equipped gym for a healthy, balanced, and energizing experience.</p>
          <a href="services.php" class="btn btn-outline-light mt-2">View More</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center">
      <div class="card service-card slide-up">
        <img src="assets/images/conf.jpg" alt="Conference Hall" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">Conference Hall</h5>
          <p class="card-text">Host events, meetings, and conferences in a sophisticated environment.</p>
          <a href="services.php" class="btn btn-outline-light mt-2">View More</a>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });

  // Slide-up reveal
  const elements = document.querySelectorAll('.slide-up');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  }, { threshold: 0.2 });
  elements.forEach(el => observer.observe(el));
</script>

</body>
</html>
