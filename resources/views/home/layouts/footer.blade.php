<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Section</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>

<!-- Footer Section -->
<footer class="footer-section">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="footer-main py-5">
            <div class="row">
                <!-- Company Info Column -->
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <!-- Company Logo -->
                        <div class="footer-logo mb-4">
                            <div class="logo-container">
                                <div class="logo-wrapper">
                                    <img src="{{ asset('images/asl-logo.png') }}" alt="ASL Movers Logo" class="footer-logo-img">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Company Description -->
                        <div class="company-description">
                            <p class="description-text">
                                Anugerah Sakti Lestari Services offers global relocation and international shipping 
                                services. <strong>Find out more about moving overseas, visa or immigration advice here.</strong>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Us Column -->
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-column">
                        <h4 class="footer-title">Contact Us</h4>
                        <div class="footer-links">
                            <div class="contact-item">
                                <i class="bi bi-envelope footer-icon"></i>
                                <a href="mailto:adm.supports@aslmovers.com" class="footer-link">adm.supports@aslmovers.com</a>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-telephone footer-icon"></i>
                                <a href="tel:021-2239-4067" class="footer-link">021-2239-4067</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Services Column -->
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-column">
                        <h4 class="footer-title">Services</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('service.records') }}" class="footer-link">
                                ASL Records Management
                            </a></li>
                            <li><a href="{{ route('service.movers') }}" class="footer-link">
                                ASL Movers
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-column">
                        <h4 class="footer-title">Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}#about-us" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                About Us
                            </a></li>
                            <li><a href="{{ route('home') }}#services" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                Our Services
                            </a></li>
                            <li><a href="{{ route('home') }}#clients" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                Our Clients
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Legal Column -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-column">
                        <h4 class="footer-title">Legal</h4>
                        <ul class="footer-links">
                            <li><a href="#privacy" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                Privacy Policy
                            </a></li>
                            <li><a href="#terms" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                Terms of Service
                            </a></li>
                            <li><a href="#cookies" class="footer-link">
                                <i class="bi bi-chevron-right footer-arrow"></i>
                                Cookie Policy
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="copyright-text">
                        © NORDVERSE 2025. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="bi bi-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Background Pattern -->
    <div class="footer-pattern"></div>
</footer>

<style>
/* Footer Section */
.footer-section {
    background: #0f172a;
    color: white;
    position: relative;
    overflow: hidden;
}

.footer-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
  
    background-size: 100% 100%;
    pointer-events: none;
}

/* Footer Main Content */
.footer-main {
    position: relative;
    z-index: 2;
}

/* Footer Brand */
.footer-brand {
    padding-right: 2rem;
}

/* Logo Container */
.logo-container {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    margin-bottom: 20px;
}

.logo-wrapper {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.footer-logo-img {
    width: 100%;
    height: 100px;
    object-fit: contain;
    filter: brightness(1.1) contrast(1.1);
}

.company-name {
    font-size: 1.5rem;
    font-weight: 800;
    color: #ff6600;
    margin-bottom: 2px;
    line-height: 1;
}

.company-tagline {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.2;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Company Description */
.description-text {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0;
}

/* Footer Titles */
.footer-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: #ff6600;
    position: relative;
}

/* Update Footer Columns */
.footer-column {
    height: 100%;
    margin-bottom: 2rem;
}

/* Update Footer Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-link {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    padding: 5px 0;
    display: inline-block;
}

.footer-link:hover {
    color: #ff6600;
    text-decoration: none;
    transform: translateX(5px);
}

/* Contact Items */
.contact-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    width: 100%;
}

.contact-item .footer-link {
    word-break: break-word;
    font-size: 0.9rem;
    display: block;
    line-height: 1.4;
}

.footer-icon {
    color: #ff6600;
    font-size: 1.1rem;
    min-width: 20px;
}

/* Remove arrow styles */
.footer-arrow {
    display: none;
}

/* Footer Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 25px 0;
    position: relative;
    z-index: 2;
}

.copyright-text {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.9rem;
    margin: 0;
}

/* Social Links */
.social-links {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
}

.social-link {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.social-link:hover {
    background: rgba(255, 102, 0, 0.2);
    border-color: #ff6600;
    color: #ff6600;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 102, 0, 0.2);
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 991.98px) {
    .footer-brand {
        padding-right: 0;
        margin-bottom: 1.5rem;
    }
    
    .logo-container {
        justify-content: center;
        text-align: center;
    }
    
    .footer-logo-img {
        width: 80px;
        height: 80px;
    }
    
    .logo-wrapper {
        padding: 12px;
    }
    
    .footer-column {
        margin-bottom: 1.5rem;
    }
}

@media (max-width: 768px) {
    .footer-main {
        padding: 2rem 0 !important;
    }
    
    .footer-brand {
        display: none;
    }
    
    .footer-bottom {
        text-align: center;
        padding: 20px 0;
    }
    
    .footer-bottom .row > div {
        margin-bottom: 15px;
    }
    
    .footer-bottom .row > div:last-child {
        margin-bottom: 0;
    }
    
    .social-links {
        justify-content: center;
        gap: 12px;
    }
    
    .social-link {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .footer-title {
        font-size: 1rem;
        margin-bottom: 15px;
    }
    
    .footer-links li {
        margin-bottom: 8px;
    }
    
    .contact-item {
        margin-bottom: 12px;
    }
}

@media (max-width: 576px) {
    .footer-main {
        padding: 1.5rem 0 !important;
    }
    
    .footer-bottom {
        padding: 15px 0;
    }
    
    .footer-brand {
        display: none;
    }
    
    .footer-column {
        margin-bottom: 1.2rem;
    }
    
    .footer-title {
        font-size: 0.95rem;
        margin-bottom: 12px;
    }
    
    .footer-links li {
        margin-bottom: 6px;
    }
    
    .footer-link {
        font-size: 0.85rem;
        padding: 3px 0;
    }
    
    .contact-item {
        margin-bottom: 10px;
    }
    
    .contact-item .footer-link {
        font-size: 0.85rem;
    }
    
    .copyright-text {
        font-size: 0.8rem;
    }
    
    .social-link {
        width: 32px;
        height: 32px;
        font-size: 0.9rem;
    }
    
    .social-links {
        gap: 10px;
    }
}

/* Extra small devices */
@media (max-width: 400px) {
    .footer-main {
        padding: 1.2rem 0 !important;
    }
    
    .footer-brand {
        display: none;
    }
    
    .footer-link,
    .contact-item .footer-link {
        font-size: 0.8rem;
    }
}
</style>

</body>
</html>