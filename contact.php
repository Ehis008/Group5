<?php
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        :root{ --ggk-gold: #ffcc00; --ggk-gold-dark: #e6c84a; }
        body {
            background: linear-gradient(180deg,#0b0b0b,#1a1a1a);
            min-height: 100vh;
            color: #f7f3e6;
        }
        .glass-card {
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            border: 1px solid rgba(255,204,0,0.08);
            box-shadow: 0 8px 24px rgba(0,0,0,0.6);
        }
        .glass-card h1{ color: var(--ggk-gold); }
        .form-label { color: #f3eddc; }
        .form-control {
            background: rgba(255,255,255,0.02) !important;
            border: 1px solid rgba(255,204,0,0.12) !important;
            color: #fff !important;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(255,204,0,0.12) !important;
            border-color: var(--ggk-gold) !important;
            background: rgba(255,255,255,0.03) !important;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.5) !important; }
        .btn-glass, .btn-gold {
            background: linear-gradient(90deg,var(--ggk-gold),var(--ggk-gold-dark));
            color: #000;
            border: none;
            font-weight: 700;
        }
        .btn-glass:hover, .btn-gold:hover { transform: translateY(-2px); }
        .contact-info h3{ color: var(--ggk-gold); }
        .contact-info p{ color: #efe9d6; }
        a.link-gold{ color: var(--ggk-gold); text-decoration: none; }
        a.link-gold:hover{ color: var(--ggk-gold-dark); }
        .map-container {
            height: 300px;
            width: 100%;
            border: none;
            border-radius: 8px;
        }
        .contact-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,204,0,0.08);
            border-radius: 12px;
        }
        @media (max-width:576px){ 
            .glass-card{ padding: 20px !important; }
            .map-container { height: 250px; }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="glass-card p-4">
                    <h1 class="text-center mb-4">Contact Us</h1>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="fullname" class="form-label text-white">Full Name</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter Your Fullname Here" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email Here" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label text-white">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Your Phone Number" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label text-white">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="6" placeholder="Enter Your Message Here" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-gold btn-lg">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Info with Map -->
    <div class="container mb-5">
        <div class="row g-4">
            <!-- Contact Info Card -->
            <div class="col-lg-5">
                <div class="contact-card p-4 h-100">
                    <h3 class="mb-4">Contact Information</h3>
                    <p><strong>Location:</strong> GGK avenue, Otukpo, Benue State</p>
                    <p><strong>Email:</strong> 
                        <a class="link-gold" href="mailto:muhammedtahirukamil27@gmail.com">muhammedtahirukamil27@gmail.com</a>
                    </p>
                    <p><strong>Phone Numbers:</strong><br>
                        <a class="link-gold d-inline-block my-1" href="tel:+2348059743320"> 08059743320</a><br>
                        <a class="link-gold d-inline-block my-1" href="tel:+2349162160712"> 09162160712</a><br>
                        <a class="link-gold d-inline-block my-1" href="tel:+2348067348989"> 08067348989</a>
                    </p>
                </div>
            </div>
            
            <!-- Google Map Card -->
            <div class="col-lg-7">
                <div class="contact-card p-0">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.9524777539716!2d3.2067300747440385!3d6.465422024086738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b2ae8e977c1%3A0xdc9f9bc37810a8c4!2sLagos!5e0!3m2!1sen!2sng!4v1715000000000!5m2!1sen!2sng" 
                            width="100%" 
                            height="300" 
                            style="border:0; border-radius: 12px;" 
                            allowfullscreen="" 
                            
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>