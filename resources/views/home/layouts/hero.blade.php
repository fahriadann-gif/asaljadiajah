<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<style>
  :root {
    --navbar-height: 70px;
  }

  html, body {
    margin: 0 !important;
    padding: 0 !important;
    font-family: 'Montserrat', sans-serif;
   }
  
  .hero-section {
    height: 100vh !important;
    background: url("images/background.jpg") no-repeat center center/cover;
    background-size: cover;
    width: 100%;
    position: relative;
    display: flex;
    align-items: center;
   }

   .hero-section::before{
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Dark overlay */
    z-index: 1;
   }

     .hero-section .container-fluid {
      z-index: 2;
      padding-left: 5%;
      padding-right: 15%;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: calc(100vh - var(--navbar-height));
      padding-top: var(--navbar-height);
    }

    /* Hero content */
    .hero-content {
      position: relative;
      z-index: 2;
      width: 100%;
      color: #fff;
    }

    .company-name {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 1rem;
      opacity: 0.9;
    }

    .hero-title {
      font-size: 4.2rem;
      line-height: 1.1;
      font-weight: 800;
      margin-bottom: 1.5rem;
    }

    .hero-desc {
      font-size: 1.3rem;
      font-weight: 400;
      max-width: 700px;
      line-height: 1.6;
    }

    .text-orange { color: #ff6600; }

    /* CTA Button */
    .btn-orange {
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

    .btn-orange:hover {
      transform: translateY(-2px);
      box-shadow: 0 20px 40px rgba(249, 115, 22, 0.4);
      background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
      color: white;
    }
  
     @keyframes fadeUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .fade-up {
    opacity: 0;
    animation: fadeUp 0.8s ease forwards;
  }

  /* Delay untuk tiap elemen */
  .fade-delay-1 { animation-delay: 0.25s; }
  .fade-delay-2 { animation-delay: 0.5s; }
  .fade-delay-3 { animation-delay: 0.75s; }
  .fade-delay-4 { animation-delay: 1s; }

    /* Button Glow */
    @keyframes pulse-glow {
      0%, 100% {
        box-shadow: 0 8px 32px rgba(255, 102, 0, 0.4);
      }
      50% {
        box-shadow: 0 8px 32px rgba(255, 102, 0, 0.6), 0 0 20px rgba(255, 102, 0, 0.8);
      }
    }

    @media (max-width: 1200px) {
      .hero-section .container-fluid {
        padding-left: 4%;
        padding-right: 10%;
      }
      .hero-title { font-size: 3.5rem; }
    }

    @media (max-width: 991.98px) {
      .hero-section .container-fluid {
        padding-left: 5%;
        padding-right: 5%;
        text-align: center;
      }
      .hero-content { text-align: center; }
      .company-name { font-size: 1rem; }
      .hero-title { font-size: 2.8rem; line-height: 1.2; }
      .hero-desc {
        font-size: 1.1rem;
        max-width: 90%;
        margin-left: auto;
        margin-right: auto;
      }
      .btn-orange {
        font-size: 1.2rem;
        padding: 16px 35px;
        letter-spacing: 0.5px;
      }
        .hero-section {
      height: 80vh !important;
    }

    .hero-section .container-fluid {
      min-height: calc(80vh - var(--navbar-height)) !important;
    }
    }

    @media (max-width: 768px) {
      .hero-section {
        height: 75vh !important;
      }
      
      .hero-section .container-fluid {
        min-height: calc(75vh - var(--navbar-height)) !important;
      }

      .hero-title { font-size: 2.2rem; }
      .hero-desc { font-size: 1rem; }
      .btn-orange {
        font-size: 1rem !important;
        padding: 12px 26px !important;
        border-width: 2px !important;
        box-shadow: 0 6px 20px rgba(255, 102, 0, 0.35) !important;
      }
    }

    @media (max-width: 576px) {
      .hero-section {
        height: 70vh !important;
      }
      
      .hero-section .container-fluid {
        min-height: calc(70vh - var(--navbar-height)) !important;
      }

      .hero-title { font-size: 1.8rem; }
      .btn-orange {
        font-size: 0.95rem !important;
        padding: 10px 20px !important;
        border-width: 2px !important;
        letter-spacing: 0.25px !important;
        box-shadow: 0 4px 14px rgba(255, 102, 0, 0.3) !important;
      }
    }
   
</style>
 <section class="hero-section position-relative text-white">
    <div class="hero-bg"></div>
    <div class="overlay"></div>
    <div class="container-fluid">
      <div class="hero-content">
        <h5 class="company-name fade-up fade-delay-1">PT Anugerah Sakti Lestari</h5>
        <h1 class="hero-title fw-bold fade-up fade-delay-2">
          #1 <span class="text-orange">Place</span> For Your Relocation & <br />
          Document Management Solution
        </h1>
        <p class="hero-desc fade-up fade-delay-3">
          ASL's comprehensive and integrated relocation and document management services
          will help your Team move faster, so they can get settled and get back to business quickly.
        </p>
        <div class="cta-wrapper mt-4 fade-up fade-delay-4">
          <a href="#contact" class="btn-orange">
          <i class="bi bi-chat-dots"></i>
          Free Consult Now
          </a>
        </div>
      </div>
    </div>
  </section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>