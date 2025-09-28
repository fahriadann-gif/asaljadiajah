<!-- Contact Us Section -->
<section id="contact" class="contact-section">
    <div class="contact-header text-center mb-5">
        <h2 class="main-title">GET IN TOUCH WITH US</h2>
        <p class="description">For any inquiries about our services, feel free to reach out to us through the following channels</p>
    </div>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Map Column - Now Full Width -->
            <div class="col-12">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5591046571167!2d106.83749619999999!3d-6.189702999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f43911340001%3A0xd29fc9263346f157!2sAnugerah%20Sakti%20Lestari!5e0!3m2!1sen!2sid!4v1759079647631!5m2!1sen!2sid"
                        class="google-map"
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Contact Info Cards -->
            <div class="col-12">
                <div class="contact-cards-wrapper">
                    <div class="contact-cards">
                        <!-- Address Card -->
                        <div class="info-card">
                            <div class="card-icon address-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="card-content">
                                <h4>Visit Our Office</h4>
                                <p>Jl. Wahid Hasyim No.12A<br>Kebon Sirih, Menteng<br>Jakarta Pusat</p>
                            </div>
                        </div>

                        <!-- Contact Card -->
                        <div class="info-card">
                            <div class="card-icon contact-icon">
                                <i class="bi bi-headset"></i>
                            </div>
                            <div class="card-content">
                                <h4>Contact Info</h4>
                                <div class="contact-links">
                                    <a href="tel:021-2239-4087" class="contact-link">
                                        <i class="bi bi-telephone"></i>
                                        021-2239-4087
                                    </a>
                                    <a href="mailto:busdev@aslmovers.com" class="contact-link">
                                        <i class="bi bi-envelope"></i>
                                        busdev@aslmovers.com
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.contact-section {
    position: relative;
    background: #f8fafc;
    padding: 60px 0 80px;
    overflow: hidden;
}

/* Header Styles */
.contact-header {
    max-width: 700px;
    margin: 0 auto 40px;
    padding: 0 20px;
}

.main-title {
    color: #111827;
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: 0.2px;
    margin-bottom: 14px;
}

.description {
    color: #6b7280;
    font-size: 1rem;
    line-height: 1.7;
}

/* Map Styles - Desktop tetap sama */
.map-container {
    position: relative;
    height: 460px;
    width: 1200px;
    margin: 0 auto;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 16px 36px rgba(0,0,0,0.1);
}

.google-map {
    width: 100%;
    height: 100%;
    border: 0;
    filter: grayscale(20%);
    transition: filter 0.3s ease;
}

.google-map:hover {
    filter: grayscale(0%);
}

/* Contact Cards Styles */
.contact-cards-wrapper {
    max-width: 1000px;
    margin: -50px auto 0;
    padding: 0 20px;
    position: relative;
    z-index: 2;
}

.contact-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 10px 20px 0;
}

.info-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid rgba(17, 24, 39, 0.06);
    display: flex;
    align-items: flex-start;
    gap: 20px;
    transition: transform 0.3s ease;
    box-shadow: 0 10px 26px rgba(0,0,0,0.1);
}

.info-card:hover {
    transform: translateY(-5px);
}

.card-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.address-icon {
    background: linear-gradient(135deg, #f97316, #ea580c);
}

.contact-icon {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
}

.card-content h4 {
    color: #1e293b;
    font-size: 1.25rem;
    margin: 0 0 10px;
    font-weight: 600;
}

.card-content p {
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

.contact-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.contact-link {
    color: #64748b;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.contact-link:hover {
    color: #2563eb;
    transform: translateX(5px);
}

/* Responsive Styles */
@media (max-width: 991.98px) {
    .contact-section {
        padding: 60px 0;
    }
    
    .map-container {
        height: 400px;
        margin: 0 20px;
    }
    
    .main-title {
        font-size: 2rem;
    }
}

/* PERBAIKAN KHUSUS UNTUK MOBILE VIEW */
@media (max-width: 767.98px) {
    .contact-section {
        padding: 30px 0;
    }
    
    .contact-header {
        margin-bottom: 30px;
        padding: 0 15px;
    }
    
    .main-title {
        font-size: 1.75rem;
        margin-bottom: 15px;
    }
    
    .description {
        font-size: 0.95rem;
        line-height: 1.5;
    }
    
    /* PERBAIKAN UTAMA: Map container untuk mobile */
    .map-container {
        height: 250px;
        width: 100%; /* Ganti width fixed dengan 100% */
        max-width: calc(100% - 30px); /* Pastikan tidak melebihi container */
        margin: 0 auto; /* Center the map */
        border-radius: 12px;
        overflow: hidden;
        box-sizing: border-box; /* Include padding and border in element's total width and height */
    }
    
    /* Tambahan untuk memastikan iframe tidak melebihi container */
    .google-map {
        max-width: 100%;
        display: block;
    }
    
    .contact-cards-wrapper {
        margin-top: 30px;
        padding: 0 15px;
    }
    
    .contact-cards {
        grid-template-columns: 1fr;
        gap: 15px;
        padding: 0;
    }
    
    .info-card {
        padding: 20px;
        margin: 0;
        border-radius: 12px;
    }
    
    .card-icon {
        width: 48px;
        height: 48px;
        font-size: 1.25rem;
        border-radius: 12px;
    }
    
    .card-content h4 {
        font-size: 1.1rem;
    }
    
    .card-content p,
    .contact-link {
        font-size: 0.9rem;
    }
    
    .contact-links {
        gap: 8px;
    }
}

/* Add small mobile styles */
@media (max-width: 375px) {
    .info-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 15px;
    }
    
    .contact-links {
        align-items: center;
    }
    
    .contact-link {
        justify-content: center;
    }
}
</style>