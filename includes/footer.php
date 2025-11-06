<?php
// Site footer: black & gold theme with quick links and icons
?>

<style>
	.site-footer{
		background: #050505;
		color: #e9e2c9;
		border-top: 1px solid rgba(255,204,0,0.06);
		padding: 40px 0;
	}
	.site-footer a{ color: #f7e39a; text-decoration: none; }
	.site-footer a:hover{ color: #fff; text-decoration: underline; }
	.site-footer .footer-title{ 
		color: #d4af37; 
		font-weight:700; 
		margin-bottom:12px; 
		display:flex; 
		align-items:center; 
		gap:10px; 
		font-size:1.1rem;
	}
	.site-footer .footer-title .footer-title-icon{ 
		width:22px; 
		height:22px; 
		display:inline-flex; 
		align-items:center; 
		justify-content:center; 
	}
	.site-footer .list-unstyled li{
		display: flex;
		align-items: center;
		gap: 10px;
		margin-bottom: 8px;
		padding-left: 8px;
		position: relative;
	}
	.site-footer .list-unstyled li::before {
		content: '';
		position: absolute;
		left: 0;
		top: 50%;
		transform: translateY(-50%);
		width: 4px;
		height: 4px;
		border-radius: 50%;
		background: #d4af37;
		opacity: 0.7;
	}
	.site-footer .list-unstyled li svg{
		width: 18px;
		height: 18px;
		fill: #d4af37;
		flex-shrink: 0;
		opacity: 0.8;
		transition: all 0.2s ease;
	}
	.site-footer .list-unstyled li:hover svg {
		opacity: 1;
		transform: translateX(2px);
	}
	.social-icons{ 
		display:flex; 
		gap:12px; 
		align-items:center; 
		margin-top: 8px;
	}
	.social-icons a{ 
		display:inline-flex; 
		align-items:center; 
		justify-content:center; 
		width:42px; 
		height:42px; 
		border-radius:10px; 
		background:rgba(212, 175, 55, 0.08); 
		border:1px solid transparent; 
		color:var(--gold, #d4af37); 
		text-decoration:none; 
		transition: all 200ms ease; 
	}
	.social-icons a svg{ 
		width:20px; 
		height:20px; 
		display:block; 
		fill:var(--gold, #d4af37); 
		transition: transform 200ms ease, fill 200ms ease; 
	}
	.social-icons a:hover{ 
		background:var(--gold, #d4af37); 
		color:#000;
		border-color: rgba(212, 175, 55, 0.3);
		transform:translateY(-3px); 
		box-shadow:0 6px 18px rgba(212, 175, 55, 0.25); 
	}
	.social-icons a:hover svg{ 
		fill:#000; 
		transform:scale(1.1); 
	}
	.small-muted{ color: #cfc7a7; }
	.contact-item {
		display: flex;
		align-items: flex-start;
		gap: 12px;
		margin-bottom: 10px;
	}
	.contact-item svg {
		width: 18px;
		height: 18px;
		fill: #d4af37;
		flex-shrink: 0;
		margin-top: 3px;
	}
	.copyright {
		margin-top: 20px;
		padding-top: 20px;
		border-top: 1px solid rgba(255,204,0,0.08);
	}
	@media (max-width:576px){ 
		.site-footer{ padding: 24px 0; } 
		.footer-title {
			gap: 8px;
			font-size: 1rem;
		}
		.footer-title-icon {
			width: 20px;
			height: 20px;
		}
		.contact-item {
			gap: 10px;
		}
		.social-icons a {
			width: 38px;
			height: 38px;
		}
	}
</style>

<footer class="site-footer">
	<div class="container">
		<div class="row">
			<!-- About Column -->
			<div class="col-md-4 mb-3">
				<h5 class="footer-title">
					<span class="footer-title-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 2L2 12h3v8h14v-8h3L12 2z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="16" r="1.5" fill="#d4af37"/>
						</svg>
					</span>
					GGK Hotel &amp; Suites
				</h5>
				<p class="small-muted">Refined hospitality &amp; modern comfort. Visit us for a memorable stay.</p>
			</div>

			<!-- Quick Links -->
			<div class="col-md-3 mb-3">
				<h6 class="footer-title">
					<span class="footer-title-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2Z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M9 7h6" stroke="#d4af37" stroke-width="1.8" stroke-linecap="round"/>
							<path d="M9 11h3" stroke="#d4af37" stroke-width="1.8" stroke-linecap="round"/>
						</svg>
					</span>
					Quick Links
				</h6>
				<ul class="list-unstyled">
					<li><a href="/Hackahton/index.php">Home</a></li>
					<li><a href="/Hackahton/about.php">About</a></li>
					<li><a href="/Hackahton/rooms.php">Rooms</a></li>
					<li><a href="/Hackahton/services.php">Services</a></li>
					<li><a href="/Hackahton/contact.php">Contact</a></li>
				</ul>
			</div>

			<!-- Contact -->
			<div class="col-md-3 mb-3">
				<h6 class="footer-title">
					<span class="footer-title-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="13" r="2" fill="#d4af37"/>
						</svg>
					</span>
					Contact
				</h6>
				<div class="contact-item">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 2a10 10 0 0 1 10 10c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12 8v4l2 2" stroke="#d4af37" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<p class="small-muted mb-0">GGK avenue, Otukpo, Benue State</p>
				</div>
				<div class="contact-item">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M22 6l-10 7L2 6" stroke="#d4af37" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<p class="small-muted mb-0">Email: <a href="mailto:muhammedtahirukamil27@gmail.com">muhammedtahirukamil27@gmail.com</a></p>
				</div>
				<div class="contact-item">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="#d4af37" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
						<circle cx="12" cy="13" r="2" fill="#d4af37"/>
					</svg>
					<p class="small-muted mb-0">Phone: <a href="tel:+2348059743320">08059743320</a></p>
				</div>
			</div>

			<!-- Social Follow -->
			<div class="col-md-2 mb-3">
				<h6 class="footer-title">
					<span class="footer-title-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M18 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM6 20a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM18 20a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" stroke="#d4af37" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="18" cy="8" r="1" fill="#d4af37"/>
							<circle cx="6" cy="20" r="1" fill="#d4af37"/>
							<circle cx="18" cy="20" r="1" fill="#d4af37"/>
						</svg>
					</span>
					Follow
				</h6>
				<div class="social-icons">
					<a href="#" aria-label="Facebook">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M18 2h4v4h-2a2 2 0 0 0 0 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2V4h-2a2 2 0 0 0-2 2v12a4 4 0 0 0 4 4h12a4 4 0 0 0 4-4V6a2 2 0 0 0-2-2h-4V2z" fill="currentColor"/>
							<path d="M17 14h-2v-6h2v6z" fill="currentColor"/>
						</svg>
					</a>
					<a href="#" aria-label="Twitter">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M23.954 4.569a10 10 0 0 1-2.825.775 4.958 4.958 0 0 0 2.163-2.723 10.054 10.054 0 0 1-3.127 1.195 4.92 4.92 0 0 0-8.384 4.482C7.691 8.094 4.066 6.13 1.64 3.161a4.822 4.822 0 0 0-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 0 1-2.228-.616v.061a4.923 4.923 0 0 0 3.946 4.827 4.996 4.996 0 0 1-2.212.085 4.937 4.937 0 0 0 4.604 3.417 9.868 9.868 0 0 1-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 0 0 7.557 2.209c9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63a9.936 9.936 0 0 0 2.46-2.548l-.047-.02z" fill="currentColor"/>
						</svg>
					</a>
					<a href="#" aria-label="Instagram">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="currentColor"/>
						</svg>
					</a>
				</div>
			</div>
		</div>

		<div class="row copyright">
			<div class="col-12 text-center small-muted">
				<small>&copy; <?= date('Y') ?> GGK Hotel And Suites. All rights reserved.</small>
			</div>
		</div>
	</div>
</footer>