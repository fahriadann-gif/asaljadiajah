<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ASL Movers Solution</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1a3a5f;
      --secondary: #4a6fa5;
      --accent: #e67e22;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
    }
    
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      color: #333;
      line-height: 1.6;
    }

    .section-title {
      text-align: center;
      margin: 80px 0 60px;
      position: relative;
    }

    .section-title h2 {
      font-weight: 700;
      font-size: 2.8rem;
      line-height: 1.2;
      color: var(--primary);
      margin-bottom: 20px;
    }

   

    .service-card {
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      background: white;
      height: 100%;
    }

    .service-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    .service-card:hover img {
      transform: scale(1.05);
    }

    .service-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #1e3a8a 25%, #3b82f6 100%);
      color: white;
      font-weight: 600;
      padding: 12px 30px;
      border-radius: 30px;
      margin-bottom: 25px;
      font-size: 1.1rem;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(26, 58, 95, 0.2);
      width: 100%;
      text-align: center;
    }

    .service-badge i {
      margin-right: 10px;
      font-size: 1.2rem;
    }

    .service-text {
      font-size: 1.05rem;
      line-height: 1.8;
      color: var(--gray);
      margin-bottom: 25px;
      text-align: center;
    }

    .service-content {
      padding: 30px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .service-feature {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      width: 100%;
      justify-content: flex-start;
    }

    .service-feature i {
      color: var(--accent);
      margin-right: 12px;
      font-size: 1.1rem;
    }

    .service-feature span {
      font-size: 0.95rem;
      color: var(--dark);
    }

    @media (max-width: 991px) {
      .section-title {
        margin: 60px 0 40px;
      }
      
      .section-title h2 {
        font-size: 2.3rem;
      }
      
      .service-card img {
        height: 280px;
      }
    }

    @media (max-width: 767px) {
      .section-title h2 {
        font-size: 2rem;
      }
      
      .service-card img {
        height: 240px;
      }
      
      .service-content {
        padding: 25px 20px;
      }
      
      .service-badge {
        padding: 10px 20px;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Section Title -->
    <div class="section-title">
      <h2>ASL Records Management is the best Document Management Solution</h2>
    </div>

    <!-- Services Row -->
    <div class="row g-5 align-items-center mb-5">
      <!-- Personal Moving -->
      <div class="col-lg-6 order-lg-1 order-2">
        <div class="service-content">
          <span class="service-badge"><i class="fas fa-home"></i> Personal Moving</span>
          <p class="service-text">
            We ensure your personal move is seamless from start to finish. Our team handles your belongings with care, making sure your relocation is stress-free and efficient, no matter the destination.
          </p>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>Professional packing and unpacking services</span>
          </div>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>Careful handling of fragile items</span>
          </div>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>Flexible scheduling to suit your needs</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6 order-lg-2 order-1">
        <div class="service-card">
          <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Personal Moving">
        </div>
      </div>

      <!-- Office Moving -->
      <div class="col-lg-6">
        <div class="service-card">
          <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Office Moving">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="service-content">
          <span class="service-badge"><i class="fas fa-building"></i> Office Moving</span>
          <p class="service-text">
            Our office moving solutions are designed for efficiency and minimal downtime. We offer strategic planning and expert execution for businesses of all sizes, ensuring a smooth transition.
          </p>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>After-hours and weekend moves available</span>
          </div>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>IT equipment and furniture disassembly/reassembly</span>
          </div>
          <div class="service-feature">
            <i class="fas fa-check-circle"></i>
            <span>Minimal business disruption</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>