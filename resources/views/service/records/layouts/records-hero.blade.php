<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hero Section</title>
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root { --navbar-height: 70px; }

    .hero-section {
      min-height: 100vh; /* Memastikan section memenuhi tinggi viewport */
      padding: 155px 0 105px 0 !important;
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 25%, #3b82f6 100%);
      background-attachment: fixed; /* Efek parallax yang halus */
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
    }

    .hero-content { 
      position: relative; 
      z-index: 2; 
      padding-right: 2rem; /* small padding for spacing */
    }

    .badge-text {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #e2e8f0;
      font-size: 0.875rem;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 50px;
      display: inline-block;
      margin-bottom: 1.5rem;
      letter-spacing: 0.5px;
      animation: fadeInUp 0.8s ease-out;
    }

    .hero-title {
      font-size: 5rem !important;
      font-weight: 800;
      color: #ffffff;
      line-height: 1.4;
      margin-bottom: 1.5rem;
      background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    .hero-description {
      font-size: 1.25rem;
      color: #cbd5e1;
      line-height: 1.7;
      margin-bottom: 2.5rem;
      max-width: 700px; /* slightly wider */
      animation: fadeInUp 0.8s ease-out 0.4s both;
    }

    .btn-group {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      animation: fadeInUp 0.8s ease-out 0.6s both;
    }

    .btn-primary {
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      border: none;
      color: white;
      font-weight: 600;
      font-size: 1rem;
      padding: 16px 32px;
      border-radius: 12px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 10px 25px rgba(249, 115, 22, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 20px 40px rgba(249, 115, 22, 0.4);
      background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
      color: white;
    }

    .hero-image {
      position: relative;
      animation: fadeInRight 1s ease-out 0.8s both;
      height: 100%;
    }

    .image-container {
      position: relative;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      height: 100%;
    }

    .image-container img {
      width: 100%;
      height: 100% !important;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }

    .image-container:hover img {
      transform: scale(1.05);
    }

    .stats-section {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 1rem; /* smaller padding */
      margin-top: 2rem; /* reduce space */
      border: 1px solid rgba(255, 255, 255, 0.1);
      animation: fadeInUp 1s ease-out 1s both;
      max-width: 600px; /* smaller width */
    }

    .stat-item { text-align: center; }
    .stat-number {
      font-size: 1.8em; /* smaller number */
      font-weight: 800;
      color: #f97316;
      display: block;
    }
    .stat-label {
      color: #cbd5e1;
      font-size: 0.9rem; /* smaller text */
      font-weight: 500;
      margin-top: 0.5rem;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .hero-section .container-fluid {
      width: 100%;
      height: 100%;
    }

    /* Memastikan row memenuhi tinggi parent */
    .hero-section .row {
      height: 100%;
    }

    @media (min-width: 992px) {
      .hero-section .container-fluid {
        padding-left: 3rem;  /* reduce left blank space */
        padding-right: 3rem; /* reduce right blank space */
      }
    }

    @media (max-width: 992px) {
      .hero-section {
        padding: 120px 1.5rem 80px !important;
        min-height: auto; /* Di perangkat kecil, biarkan tinggi menyesuaikan konten */
      }
      .btn-group { justify-content: center; }
      .hero-image { margin-top: 3rem; height: auto; display: none; }
      .image-container { height: auto; }
      .hero-title {
        font-size: 3.5rem !important;
      }
    }

    @media (max-width: 576px) {
      .btn-group { flex-direction: column; }
      .btn-primary { justify-content: center; }
      .hero-section { padding-bottom: 50px !important; }
      .hero-title {
        font-size: 2.5rem !important;
      }
      .hero-description {
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>
  <section class="hero-section">
    <div class="container-fluid">
      <div class="row align-items-center g-5">
        <!-- Text Content -->
        <div class="col-lg-6 hero-content">
          <div class="badge-text">
            <i class="bi bi-file-earmark-check me-2"></i>ASL Records Management
          </div>
          <h1 class="hero-title">
            Flexible Solutions for Your Archiving Needs
          </h1>
          <p class="hero-description">
            ASL's comprehensive archiving services will help your company manage documents so that your business can run more effectively and efficiently.
          </p>
          <div class="btn-group">
            <a href="#" class="btn-primary">
              <i class="bi bi-chat-dots"></i>
              Free Consult Now
            </a>
          </div>

          <!-- Stats Section -->
          <div class="stats-section">
            <div class="row">
              <div class="col-4">
                <div class="stat-item">
                  <span class="stat-number">500+</span>
                  <div class="stat-label">Happy Clients</div>
                </div>
              </div>
              <div class="col-4">
                <div class="stat-item">
                  <span class="stat-number">15+</span>
                  <div class="stat-label">Years Experience</div>
                </div>
              </div>
              <div class="col-4">
                <div class="stat-item">
                  <span class="stat-number">99%</span>
                  <div class="stat-label">Success Rate</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Image Content -->
        <div class="col-lg-6 hero-image">
          <div class="image-container">
            <img src="{{ asset('images/services/record/record-hero.jpeg') }}" 
                 alt="Professional moving services" 
                 class="img-fluid">
          </div>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
