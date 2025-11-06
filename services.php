<?php
require __DIR__ . "/config/db-connect.php";

// Fetch all services from the database
$services = [];

try {
    $query = "SELECT id, service_name, description, cost, featured_image FROM services";
    $result = $pdo->query($query);
    $services = $result->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error loading services: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <script>
        // Open service items modal and load items via AJAX
        function openServiceItems(serviceId) {
            const modalEl = document.getElementById('serviceItemsModal');
            const modalLabel = document.getElementById('serviceItemsModalLabel');
            const container = document.getElementById('serviceItemsContainer');
            container.innerHTML = '<div class="col-12 text-center py-5">Loading…</div>';
            var modal = new bootstrap.Modal(modalEl);
            modal.show();

            fetch('service-items.php?service_id=' + encodeURIComponent(serviceId))
                .then(r => r.json())
                .then(json => {
                    if (!json.success) {
                        container.innerHTML = '<div class="col-12 alert alert-danger">Unable to load items</div>';
                        return;
                    }
                    const items = json.items || [];
                    if (items.length === 0) {
                        container.innerHTML = '<div class="col-12 text-center py-4">No items found.</div>';
                        return;
                    }
                    let html = '';
                    items.forEach(it => {
                        html += `
                            <div class="col-md-4">
                                <div class="card service-card h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">${escapeHtml(it.title)}</h5>
                                        <p class="card-text flex-grow-1">${escapeHtml(it.description || '')}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price-badge">₦${Number(it.price||0).toFixed(2)}</div>
                                            <button class="btn btn-warning btn-sm" onclick='openItemBooking(${serviceId}, ${JSON.stringify(addSlashes(it.title))}, ${Number(it.price||0)})'>Book</button>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                    });
                    container.innerHTML = html;
                }).catch(err => {
                    console.error(err);
                    container.innerHTML = '<div class="col-12 alert alert-danger">Error loading items</div>';
                });
        }

        // helper: escape HTML
        function escapeHtml(s){ return String(s).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]; }); }

        // helper for passing strings into onclick JSON safely
        function addSlashes(s){ return String(s).replace(/\\/g,'\\\\').replace(/'/g, "\\'").replace(/\"/g, '\\"'); }

        // open booking modal for a specific item
        function openItemBooking(serviceId, title, price){
            const modal = new bootstrap.Modal(document.getElementById('itemBookingModal'));
            document.getElementById('ib_service_id').value = serviceId;
            document.getElementById('ib_service_name').value = title;
            document.getElementById('ib_service_cost').value = price;
            document.getElementById('itemBookingModalLabel').innerText = 'Book: ' + title;
            modal.show();
        }

        // submit booking for an item
        document.addEventListener('DOMContentLoaded', function(){
            const form = document.getElementById('itemBookingForm');
            form.addEventListener('submit', function(e){
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true; btn.innerText = 'Saving...';
                const fd = new FormData(form);
                fetch('service-booking-save.php', { method: 'POST', body: fd })
                    .then(r => r.json())
                    .then(json => {
                        if (json && json.success) {
                            btn.innerText = 'Sent';
                            // show small toast or alert
                            alert('Booking sent — we will contact you shortly.');
                            var modal = bootstrap.Modal.getInstance(document.getElementById('itemBookingModal'));
                            modal.hide();
                        } else {
                            alert('Booking failed: ' + (json.error || 'Unknown'));
                            btn.disabled = false; btn.innerText = 'Send Booking';
                        }
                    }).catch(err => { console.error(err); alert('Network error'); btn.disabled = false; btn.innerText = 'Send Booking'; });
            });
        });
        </script>
    <style>
        /* Mature Black & Gold theme - preserves layout/structure */
        :root{
            --bg: #000000;
            --card: #0b0b0b;
            --gold: #d4af37;
            --muted: #dcd6bf;
            --accent: rgba(212,175,55,0.12);
        }

        html,body{ height:100%; }
        body {
            background: radial-gradient(circle at 10% 10%, rgba(212,175,55,0.02), transparent 20%),
                        linear-gradient(180deg, #000 0%, #050505 100%);
            color: var(--muted);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            line-height:1.5;
        }

        .container h1 {
            color: var(--gold);
            font-weight:700;
            letter-spacing:1px;
            text-shadow: 0 1px 0 rgba(0,0,0,0.6);
            margin-bottom:1.5rem;
        }

        .service-card {
            transition: transform 0.36s cubic-bezier(.2,.9,.3,1), box-shadow 0.36s;
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border-radius:14px;
            border: 1px solid var(--accent);
            overflow: hidden;
            color: var(--muted);
            display:flex;
            flex-direction:column;
        }

        .service-card:hover{
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.6), 0 6px 12px rgba(212,175,55,0.06);
        }

        /* Improved crop for service images */
        .card-img-top{
            width:100%;
            aspect-ratio: 16 / 9; /* consistent ratio for all cards */
            object-fit: cover;   /* crop to fill */
            object-position: center top; /* favor top-center composition */
            display:block;
            transition: transform 0.6s ease, filter 0.4s ease;
            will-change: transform;
            backface-visibility: hidden;
        }

        .service-card:hover .card-img-top{
            transform: scale(1.04) translateZ(0);
            filter: brightness(1.02) contrast(1.02);
        }

        .card-body{ padding:1.25rem 1.25rem 1.5rem; }

        .card-title{
            color:var(--gold);
            font-size:1.125rem;
            margin-bottom:0.5rem;
            font-weight:600;
            letter-spacing:0.6px;
        }

        .card-text{ color: #cfc6ae; font-size:0.95rem; }

        .price-badge{
            display:inline-block;
            padding:6px 10px;
            border-radius:999px;
            background:rgba(212,175,55,0.12);
            color:var(--gold);
            font-weight:700;
            font-size:0.95rem;
            margin-top:0.6rem;
        }

        .container .text-warning{ color: var(--gold) !important; }

        .container .btn-outline-warning{
            color:var(--gold) !important;
            border-color:var(--gold) !important;
            background:transparent;
            transition:all .22s ease;
        }

        .container .btn-outline-warning:hover{
            background:var(--gold) !important;
            color:#000 !important;
            box-shadow:0 6px 18px rgba(212,175,55,0.12);
        }

        .container .alert-warning{
            background:#0f0f0f;
            color:var(--gold);
            border-color: rgba(212,175,55,0.08);
        }

        /* Responsive polish */
        @media (max-width:767px){
            .card-img-top{ height:160px; }
            .card-title{ font-size:1rem; }
        }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <h1 class="text-center mb-5">Our Services</h1>

        <div class="row g-4">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                    <?php
                        $imgPath = !empty($service['featured_image']) ? 'assets/images/' . htmlspecialchars($service['featured_image']) : 'https://via.placeholder.com/400x200?text=No+Image';
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card service-card shadow-sm h-100" data-service-id="<?= $service['id'] ?>">
                            <img src="<?= $imgPath ?>" class="card-img-top" alt="<?= htmlspecialchars($service['service_name']) ?>">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($service['service_name']) ?></h5>
                                <p class="card-text flex-grow-1"><?= htmlspecialchars($service['description']) ?></p>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="price-badge">₦<?= number_format($service['cost'], 2) ?></span>
                                    <div>
                                        <button class="btn btn-outline-warning btn-sm me-2" type="button" onclick="openServiceItems(<?= $service['id'] ?>)">Explore</button>
                                        <a href="service.php?id=<?= $service['id'] ?>" class="btn btn-outline-light btn-sm">Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">No services available at the moment.</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal: service items -->
        <div class="modal fade" id="serviceItemsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content bg-dark text-white">
                    <div class="modal-header border-bottom border-secondary">
                        <h5 class="modal-title text-warning" id="serviceItemsModalLabel">Service</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="serviceItemsContainer" class="row g-4"></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal: item booking -->
        <div class="modal fade" id="itemBookingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white">
                    <div class="modal-header border-bottom border-secondary">
                        <h5 class="modal-title text-warning" id="itemBookingModalLabel">Book Service</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="itemBookingForm">
                            <input type="hidden" name="service_id" id="ib_service_id">
                            <input type="hidden" name="service_name" id="ib_service_name">
                            <input type="hidden" name="service_cost" id="ib_service_cost">
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input class="form-control bg-dark text-white" name="name" id="ib_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control bg-dark text-white" name="email" id="ib_email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input class="form-control bg-dark text-white" name="phone" id="ib_phone" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message / Details</label>
                                <textarea class="form-control bg-dark text-white" name="message" id="ib_message" rows="3"></textarea>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Send Booking</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
