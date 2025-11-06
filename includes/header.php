<?php
// Header include: responsive black & gold Bootstrap navbar

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
  :root{ --ggk-gold: #ffcc00; }
  .navbar-ggk{
    background: #000;
    border-bottom: 1px solid rgba(255,204,0,0.08);
  }
  .navbar-ggk .navbar-brand{
    color: var(--ggk-gold) !important;
    font-weight: 700;
    letter-spacing: .4px;
  }
  .navbar-ggk .nav-link{
    color: rgba(255,204,0,0.9) !important;
    margin-right: .25rem;
    position: relative;
  }
  /* Active link styling */
  .navbar-ggk .nav-link.active,
  .navbar-ggk .nav-link.active:hover {
    color: #fff !important;
    background: rgba(255,204,0,0.25) !important;
    border-radius: 6px;
    font-weight: 600;
  }
  .navbar-ggk .nav-link:hover,
  .navbar-ggk .nav-link:focus{
    color: #fff !important;
    background: rgba(255,204,0,0.08);
    border-radius: 6px;
  }
  .navbar-ggk .btn-cta{
    background: linear-gradient(90deg,var(--ggk-gold),#e6c84a);
    color: #000;
    font-weight:600;
    border-radius: 6px;
    border: none;
  }
  .navbar-toggler{
    border-color: rgba(255,204,0,0.15);
  }
  .navbar-toggler-icon{
    filter: invert(1) sepia(1) saturate(5) hue-rotate(10deg);
  }
  @media (max-width:575.98px){
    .navbar-ggk .nav-link{ color: #fff !important; }
    .navbar-ggk .nav-link.active {
      background: rgba(255,204,0,0.3) !important;
    }
  }
</style>

<nav class="navbar navbar-expand-lg navbar-ggk">
  <div class="container">
    <a class="navbar-brand" href="/Hackahton/index.php">GGK Hotel &amp; Suites</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ggkNavbar" aria-controls="ggkNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="ggkNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="/Hackahton/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'about.php' ? 'active' : '' ?>" href="/Hackahton/about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'rooms.php' ? 'active' : '' ?>" href="/Hackahton/rooms.php">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'services.php' ? 'active' : '' ?>" href="/Hackahton/services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="/Hackahton/contact.php">Contact</a>
        </li>
        <li class="nav-item ms-2 d-lg-block">
          <a class="btn btn-cta btn-sm" href="/Hackahton/rooms.php">Book Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>