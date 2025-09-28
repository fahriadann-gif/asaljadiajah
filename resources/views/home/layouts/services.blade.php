<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASL Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
</head>
<body>
    <style>
        /* Main Section Styles */
        /* Offset only by fixed top bar so content doesn't jump on expand */
        
        /* Stabilize text layout under fixed navbar */
        .services-section { margin-top: 0; }
        .services-section .container { transform: translateZ(0); will-change: auto; }
        .services-section {
            background-color: #ffffffff;
            padding: 60px 0;
        }

        /* Section Title */
        .services-section h2 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 0.2px;
            color: #111827;
            margin: 0;
        }

        /* Service Cards */
        .service-card {
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(17, 24, 39, 0.06);
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 34px rgba(0, 0, 0, 0.12);
            border-color: rgba(17, 24, 39, 0.12);
        }

        .service-image-wrapper {
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .service-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-img {
            transform: scale(1.05);
        }

        .service-info {
            padding: 30px 25px;
            text-align: center;
        }

        .service-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
        }

        .service-description {
            font-size: 1rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        /* Read More Button */
        .read-more-btn {
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            color: white;
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            border: none;
        }

        .read-more-btn:hover {
            background: linear-gradient(135deg, #f7931e, #ff6b35);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.3);
            color: white;
            text-decoration: none;
        }

        

        /* Responsive Tweaks */
        @media (max-width: 991.98px) {
            .services-section { padding: 40px 0; }
            .services-section h2 { font-size: 1.8rem; }
            .service-image-wrapper { height: 180px; }
            .service-info { padding: 22px 18px; }
            .service-name { font-size: 1.2rem; }
            .service-description { font-size: 0.95rem; margin-bottom: 16px; }
            .read-more-btn { padding: 9px 20px; font-size: 0.9rem; }
        }

        @media (max-width: 768px) {
            .services-section { padding: 32px 0; }
            .services-section h2 { font-size: 1.6rem; }
            .service-image-wrapper { height: 160px; }
            .service-info { padding: 20px 16px; }
            .service-name { font-size: 1.15rem; }
            .service-description { font-size: 0.92rem; }
        }

        @media (max-width: 576px) {
            .services-section { padding: 28px 0; }
            .services-section h2 { font-size: 1.5rem; }
            .service-image-wrapper { height: 150px; }
            .service-info { padding: 18px 14px; }
            .service-name { font-size: 1.1rem; }
            .service-description { font-size: 0.9rem; }
            .read-more-btn { padding: 8px 18px; font-size: 0.88rem; }
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .services-section {
                padding: 40px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .service-image-wrapper {
                height: 180px;
            }
            
            .service-info {
                padding: 25px 20px;
            }
            
            .service-name {
                font-size: 1.2rem;
            }
            
            .service-description {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 576px) {
            .service-card {
                margin-bottom: 20px;
            }
        }
        
    </style>
    <!-- Services Section -->
<section id="services" class="services-section py-5" style="background-color: #ffffffff;">
    <div class="container">
        <!-- Section Header -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>OUR SERVICES</h2>
            </div>
        </div>

        <!-- Services Cards - Exact Layout Match -->
        <div class="row g-4 mb-5">
            <!-- ASL Records Management -->
            <div class="col-lg-6 col-md-6 col-12">
                <div class="service-card">
                    <div class="service-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Records Management" 
                             class="service-img">
                    </div>
                    <div class="service-info">
                        <h4 class="service-name">ASL Records Management</h4>
                        <p class="service-description">
                            Flexible Solutions<br>
                            for Your <span style="font-style: italic; color: #666;">Archiving Needs</span>
                        </p>
                        <a href="#records" class="read-more-btn">
                            Read More <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ASL Movers -->
            <div class="col-lg-6 col-md-6 col-12">
                <div class="service-card">
                    <div class="service-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Moving Services" 
                             class="service-img">
                    </div>
                    <div class="service-info">
                        <h4 class="service-name">ASL Movers</h4>
                        <p class="service-description">
                            Flexible Solutions<br>
                            for Your <span style="font-style: italic; color: #666;">Relocation Needs</span>
                        </p>
                        <a href="#movers" class="read-more-btn">
                            Read More <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
