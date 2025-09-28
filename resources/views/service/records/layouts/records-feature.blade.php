<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASL Movers - Professional Relocation Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #3498db;  /* Blue */
            --secondary-color: #ff7f00; /* Orange */
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #f8f9fa;
            padding: 20px 0;
        }
        
        .services-container {
            max-width: 1400px;
            margin: 0 auto;
            margin-bottom: 60px;
            padding: 0 30px;
            padding-bottom: 60px;
        }
        
        .services-header {
            background: white;
            color: var(--dark-color);
            padding-top: 40px;
            padding-bottom: 20px;
            border:none;
            margin-top: 60px;
            margin-bottom: 30px;
            text-align: left;
            border-bottom: 4px solid #f38014ff;
        }
        
        .service-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            height: 100%;
            overflow: visible;
            position: relative;
            border: 1px solid #eee;
            margin-bottom: 20px;
            will-change: transform, box-shadow;
        }
        
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            z-index: 10;
        }
        
        .service-card .card-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
            display: block;
        }
        
        .service-card .card-body {
            padding: 30px 25px;
            text-align: center;
            position: relative;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            will-change: transform;
            background: white;
            border-radius: 10px;
            z-index: 2;
        }
        
        .service-card .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .service-card .card-text {
            color: #666;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        .service-card .card-details {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            color: white;
            padding: 20px 25px;
            transform: translateY(-10px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            text-align: center;
            will-change: transform, opacity;
            backface-visibility: hidden;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            z-index: 1;
            pointer-events: none;
        }
        
        .service-card:hover .card-details {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        
        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
        }
        
        .header-subtitle {
            font-size: 1.1rem;
            opacity: 0.8;
            margin-bottom: 0;
            line-height: 1.6;
            max-width: none;
            margin-left: 0;
            margin-right: 0;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 25px;
            align-items: stretch;
        }
        
        @media (max-width: 768px) {
            .header-title {
                font-size: 2rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .header-icon {
                font-size: 2.2rem;
            }
            
            .header-subtitle {
                font-size: 1rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .service-card .card-body {
                padding: 25px 20px;
                min-height: 180px;
            }
            
            .service-card .card-details {
                display: none; /* Hide details on mobile */
            }
            
            .services-container {
                padding: 0 20px;
            }
            
            .service-card .card-icon {
                font-size: 2.2rem;
            }
            
            .services-container {
                padding: 0 15px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px 0;
            }
            
            .services-header {
                padding: 30px 20px;
                margin-bottom: 20px;
            }
            
            .service-card .card-body {
                padding: 20px 15px;
                min-height: 160px;
            }
            
            .service-card .card-details {
                display: none; /* Hide details on small mobile */
            }
        }
    </style>
</head>
<body>
    <div class="services-container">
        <!-- Services Header -->
        <div class="services-header">
            <h1 class="header-title">
                <i class="bi bi-file-earmark-check"></i>
                ARCHIVING SERVICES
            </h1>
            <p class="header-subtitle">ASL Records Management provides a comprehensive archive management solution tailored to your company's archiving needs. With more professional third-party document management, operations are expected to run more efficiently and systematically.</p>
        </div>

        <!-- Services Cards -->
        <div class="services-grid">
            <!-- Office Furniture Relocation -->
            <div class="service-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="bi bi-lamp"></i>
                    </div>
                    <h5 class="card-title">Document Sorting & Indexing</h5>
                    <p class="card-text">We carefully sort and index your documents for easy retrieval and management.</p>
                </div>
                <div class="card-details">
                    <p>Our team uses specialized equipment to protect your furniture during transit. We provide protective wrapping and secure loading to prevent damage.</p>
                </div>
            </div>

            <!-- Safe Deposit Box Relocation -->
            <div class="service-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="bi bi-safe"></i>
                    </div>
                    <h5 class="card-title">Document Scanning</h5>
                    <p class="card-text">We provide secure and efficient document scanning services to digitize your records.</p>
                </div>
                <div class="card-details">
                    <p>Our armored transport vehicles and trained security personnel ensure the safe relocation of your most valuable assets with complete confidentiality.</p>
                </div>
            </div>

            <!-- Household Relocation -->
            <div class="service-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="bi bi-house-door"></i>
                    </div>
                    <h5 class="card-title">Document Storage Facilities</h5>
                    <p class="card-text">Secure and climate-controlled storage solutions for your important documents.</p>
                </div>
                <div class="card-details">
                    <p>Our state-of-the-art facilities provide 24/7 security, climate control, and easy access to your stored items when needed.</p>
                </div>
            </div>

            <!-- Document & Compactor Relocation -->
            <div class="service-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="bi bi-files"></i>
                    </div>
                    <h5 class="card-title">Document Destruction</h5>
                    <p class="card-text">Secure transportation of sensitive documents and compact storage systems.</p>
                </div>
                <div class="card-details">
                    <p>We use secure, climate-controlled vehicles for document transport and have specialized equipment for moving heavy compactors safely.</p>
                </div>
            </div>

            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>