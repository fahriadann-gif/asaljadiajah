<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Clients</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .clients-section {
      background: #f8fafc;
      text-align: center;
      padding: 60px 20px;
    }
    .clients-section h2 {
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: 0.2px;
      color: #111827;
      margin-bottom: 40px;
    }

    /* Desktop & tablet: flex layout */
    .clients-logos {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      align-items: center;
    }

    .clients-logos img, .clients-logos .more-clients {
      max-height: 120px;
      transition: transform 0.3s ease-in-out;
    }

    .more-clients{
      font-size: 1.5rem !important;
      border:none !important;
      background: transparent !important;
      font-weight: 700 !important;
      text-decoration: none;
      color: #111827;
    }

    .clients-logos img:hover {
      transform: scale(1.1);
    }

    .more-clients {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 10px 20px;
      font-weight: 600;
      color: #111827;
      background: #e5e7eb; /* soft gray */
      border-radius: 8px;
      font-size: 1rem;
    }

    @media (min-width: 768px) {
      .clients-logos img, .clients-logos .more-clients { max-height: 150px; }
    }

    /* Mobile: two-row layout with horizontal scroll */
    @media (max-width: 767px) {
      .clients-logos {
        display: none; /* Hide original layout on mobile */
      }
      
      .mobile-scroll-container {
        display: block;
        overflow: hidden;
        position: relative;
      }
      
      .logo-row {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
        width: max-content;
      }
      
      .logo-row img, .logo-row .more-clients {
        max-height: 100px;
        flex: 0 0 auto;
        font-size: 0.75rem !important;
        font-weight: 500 !important;
      }
      
      /* Animation for the rows */
      .logo-row.top-row {
        animation: scrollLeft 40s linear infinite;
      }
      
      .logo-row.bottom-row {
        animation: scrollRight 35s linear infinite;
      }
      
      /* Pause animation on hover */
      .mobile-scroll-container:hover .logo-row {
        animation-play-state: paused;
      }
      
      /* Keyframes for scrolling */
      @keyframes scrollLeft {
        0% {
          transform: translateX(0);
        }
        100% {
          transform: translateX(-50%);
        }
      }
      
      @keyframes scrollRight {
        0% {
          transform: translateX(-50%);
        }
        100% {
          transform: translateX(0);
        }
      }
    }

    /* Hide mobile container on desktop */
    @media (min-width: 768px) {
      .mobile-scroll-container {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Clients Section -->
  <section id="clients" class="clients-section">
    <div class="container">
      <h2>OUR CLIENTS</h2>
      
      <!-- Original layout for desktop/tablet -->
      <div class="clients-logos">
         <img src="{{ asset('images/clients/9.svg') }}" alt="Danamon" class="img-fluid">
        <img src="{{ asset('images/clients/10.svg') }}" alt="Petrochina" class="img-fluid">
        <img src="{{ asset('images/clients/11.svg') }}" alt="Suzuki-finance" class="img-fluid">
        <img src="{{ asset('images/clients/12.svg') }}" alt="Coca-cola" class="img-fluid">
        <img src="{{ asset('images/clients/13.svg') }}" alt="CCA" class="img-fluid">
        <img src="{{ asset('images/clients/14.svg') }}" alt="Chub-syariah" class="img-fluid">
        <img src="{{ asset('images/clients/15.svg') }}" alt="BNY" class="img-fluid">
        <img src="{{ asset('images/clients/16.svg') }}" alt="Victoria-sekuritas" class="img-fluid">
        <img src="{{ asset('images/clients/17.svg') }}" alt="Victoria-investment" class="img-fluid">
        <img src="{{ asset('images/clients/18.svg') }}" alt="Bank-victoria" class="img-fluid">
        <img src="{{ asset('images/clients/19.svg') }}" alt="Prudent" class="img-fluid">
        <img src="{{ asset('images/clients/20.svg') }}" alt="Commmonwealth" class="img-fluid">
        <img src="{{ asset('images/clients/21.svg') }}" alt="Antam" class="img-fluid">
        <img src="{{ asset('images/clients/22.svg') }}" alt="Bukalapak" class="img-fluid">
        <img src="{{ asset('images/clients/23.svg') }}" alt="Allianz" class="img-fluid">
        <img src="{{ asset('images/clients/24.svg') }}" alt="Allianz-GI" class="img-fluid">
        <img src="{{ asset('images/clients/25.svg') }}" alt="CIMB" class="img-fluid">
        <img src="{{ asset('images/clients/26.svg') }}" alt="GOTO" class="img-fluid">
        <img src="{{ asset('images/clients/27.svg') }}" alt="Seabank" class="img-fluid">
        
        <!-- And Many More -->
        <div class="more-clients">And Many More ...</div>
      </div>
      
      <!-- Mobile layout with two scrolling rows -->
      <div class="mobile-scroll-container">
        <!-- Top row - scrolls to the left -->
        <div class="logo-row top-row">
           <img src="{{ asset('images/clients/9.svg') }}" alt="Danamon" class="img-fluid">
        <img src="{{ asset('images/clients/10.svg') }}" alt="Petrochina" class="img-fluid">
        <img src="{{ asset('images/clients/11.svg') }}" alt="Suzuki-finance" class="img-fluid">
        <img src="{{ asset('images/clients/12.svg') }}" alt="Coca-cola" class="img-fluid">
        <img src="{{ asset('images/clients/13.svg') }}" alt="CCA" class="img-fluid">
        <img src="{{ asset('images/clients/14.svg') }}" alt="Chub-syariah" class="img-fluid">
        <img src="{{ asset('images/clients/15.svg') }}" alt="BNY" class="img-fluid">
        <img src="{{ asset('images/clients/16.svg') }}" alt="Victoria-sekuritas" class="img-fluid">
        <img src="{{ asset('images/clients/17.svg') }}" alt="Victoria-investment" class="img-fluid">
        <img src="{{ asset('images/clients/18.svg') }}" alt="Bank-victoria" class="img-fluid">
          <!-- Duplicate for seamless loop -->
          <img src="{{ asset('images/clients/9.svg') }}" alt="Danamon" class="img-fluid">
        <img src="{{ asset('images/clients/10.svg') }}" alt="Petrochina" class="img-fluid">
        <img src="{{ asset('images/clients/11.svg') }}" alt="Suzuki-finance" class="img-fluid">
        <img src="{{ asset('images/clients/12.svg') }}" alt="Coca-cola" class="img-fluid">
        <img src="{{ asset('images/clients/13.svg') }}" alt="CCA" class="img-fluid">
        <img src="{{ asset('images/clients/14.svg') }}" alt="Chub-syariah" class="img-fluid">
        <img src="{{ asset('images/clients/15.svg') }}" alt="BNY" class="img-fluid">
        <img src="{{ asset('images/clients/16.svg') }}" alt="Victoria-sekuritas" class="img-fluid">
        <img src="{{ asset('images/clients/17.svg') }}" alt="Victoria-investment" class="img-fluid">
        <img src="{{ asset('images/clients/18.svg') }}" alt="Bank-victoria" class="img-fluid">
        </div>
        
        <!-- Bottom row - scrolls to the right -->
        <div class="logo-row bottom-row">
          <img src="{{ asset('images/clients/19.svg') }}" alt="Prudent" class="img-fluid">
        <img src="{{ asset('images/clients/20.svg') }}" alt="Commmonwealth" class="img-fluid">
        <img src="{{ asset('images/clients/21.svg') }}" alt="Antam" class="img-fluid">
        <img src="{{ asset('images/clients/22.svg') }}" alt="Bukalapak" class="img-fluid">
        <img src="{{ asset('images/clients/23.svg') }}" alt="Allianz" class="img-fluid">
        <img src="{{ asset('images/clients/24.svg') }}" alt="Allianz-GI" class="img-fluid">
        <img src="{{ asset('images/clients/25.svg') }}" alt="CIMB" class="img-fluid">
        <img src="{{ asset('images/clients/26.svg') }}" alt="GOTO" class="img-fluid">
        <img src="{{ asset('images/clients/27.svg') }}" alt="Seabank" class="img-fluid">
          <!-- Duplicate for seamless loop -->
          <img src="{{ asset('images/clients/19.svg') }}" alt="Prudent" class="img-fluid">
        <img src="{{ asset('images/clients/20.svg') }}" alt="Commmonwealth" class="img-fluid">
        <img src="{{ asset('images/clients/21.svg') }}" alt="Antam" class="img-fluid">
        <img src="{{ asset('images/clients/22.svg') }}" alt="Bukalapak" class="img-fluid">
        <img src="{{ asset('images/clients/23.svg') }}" alt="Allianz" class="img-fluid">
        <img src="{{ asset('images/clients/24.svg') }}" alt="Allianz-GI" class="img-fluid">
        <img src="{{ asset('images/clients/25.svg') }}" alt="CIMB" class="img-fluid">
        <img src="{{ asset('images/clients/26.svg') }}" alt="GOTO" class="img-fluid">
        <img src="{{ asset('images/clients/27.svg') }}" alt="Seabank" class="img-fluid">
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>