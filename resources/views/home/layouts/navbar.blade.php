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
  html, body {
    margin: 0 !important;
    padding: 0 !important;
    font-family: 'Montserrat', sans-serif;
   }
    .navbar {
      background-color: #ffffff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      padding: 10px 10px !important;
      height: 70px; /* Default height */
     
    }

    /* Logo styling */
    .navbar-brand img {
      height: 60px;
      width: auto;
    }

   .btn-whatsapp {
    background-color: #25D366;
    color: rgb(255, 255, 255);
    border-radius: 50px;
    padding: 8px 20px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
   }
   
   .btn-whatsapp:hover {
    background-color: #128C7E;
    color: white !important;
    text-decoration: none;
   }

   .whatsapp-icon {
    width: 20px;
    height: 20px;
    fill: currentColor;
   }

   .navbar-toggler {
    border: none !important;
    font-size: 1.25rem !important;
   }

   .navbar-toggler:focus, .btn-close:focus{
    box-shadow: none !important;
    outline: none !important;
   }

   .nav-link {
    font-weight: 500 !important;
    color: #000 !important;
    transition: all 0.3s ease color;
    position: relative !important;
   }

   .offcanvas-top{
    height: auto !important;
    max-height: 55vh !important; /* Limit height to 70% of viewport height */
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
   }
   
    /* Desktop nav alignment */
    @media (min-width: 992px) {
     .container-fluid {
    display: flex;
    justify-content: center;   /* horizontal center */
    align-items: center;       /* vertical center */
  }

  .navbar-nav {
    flex-grow: 0 !important;   /* supaya gak melebar penuh */
    justify-content: center !important;
    align-items: center !important;
  }

  .navbar-brand,
  .desktop-whatsapp {
    position: absolute;
    top: 50%;
    transform: translateY(-50%); /* tetap vertikal center */
  }

  .navbar-brand {
    left: 20px;
  }

  .desktop-whatsapp {
    right: 20px;
  }
    }
    
    .nav-link:hover, .nav-link.active {
      color: #db6a00ff !important;
    }

    /* Desktop dropdown hover functionality */
    @media (min-width: 992px) {
      .dropdown:hover .dropdown-menu {
        display: block !important;
      }
      
      .dropdown:hover .dropdown-toggle::after {
        transform: rotate(180deg);
      }
      
      .dropdown-menu {
        margin-top: 0;
      }
    }
    .offcanvas-body {
      position: relative;
    }

    /* Mobile WhatsApp button in offcanvas */
    .mobile-whatsapp {
      display: none;
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid #e0e0e0;
    }
    
    /* Desktop WhatsApp button */
    .desktop-whatsapp {
      display: inline-flex;
    }

    /* Dropdown arrow animation */
    .dropdown-toggle::after {
      transition: transform 0.3s ease;
    }
    
    .dropdown-toggle[aria-expanded="true"]::after {
      transform: rotate(180deg);
    }

    /* Mobile nav alignment fix */
    @media (max-width: 991.98px) {
       .navbar-brand img {
      height: 40px;
      width: auto;
    }
    .offcanvas-header {
        margin-right: 10px !important;
      }
      .offcanvas-body {
        padding-top: 0 !important;

      }

      .mobile-nav-list {
        margin-top: 15px; /* space antara logo dan nav list */
        padding-left: 10px !important; /* biar ga nempel ke tepi layar */
        display: flex;
        flex-direction: column;
        align-items: flex-start !important; /* nav list rata kiri */
      }
      
      .mobile-nav-list .nav-item {
        width: 100%;
      }
      
      .mobile-nav-list .nav-link {
        text-align: left !important;
        justify-content: flex-start !important;
        width: 100%;
      }

      .desktop-whatsapp {
        display: none;
      }
      
      .mobile-whatsapp {
        display: block;
        order: 2;
      }
       .dropdown-item{
      font-weight: 500 !important;
    }
      .dropdown-menu{
      border: none !important;
      box-shadow: none !important;
    }
  }
    
  
  @media (min-width: 992px) {
   .nav-link::before {
      content: '';
      position: absolute !important;
      bottom: 0 !important;
      left: 50% !important;
      transform: translateX(-50%);
      background-color: #db6a00ff;
      height: 2px;
      width: 0;
      visibility: hidden;
      transition: all 0.3s ease-in-out;
    }
    .nav-link:hover::before, .nav-link.active::before {
      width: 100% !important;
      visibility: visible !important;
    }
   
  }
</style>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand me-auto" href="{{ route('home') }}">
      <img src="{{ asset('images/asl-logo.png') }}" alt="ASL Logo">

    </a>
    <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
          <img src="{{ asset('images/asl-logo.png') }}" alt="ASL Logo" style="height: 30px;" />
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav flex-grow-1 pe-3 mobile-nav-list">
          <li class="nav-item">
            <a class="nav-link mx-lg-2" aria-current="page" href="{{ route('home') }}">Home</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{ route('home') }}#services" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Services
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('service.records') }}">ASL Record Management</a></li>
              <li><a class="dropdown-item" href="{{ route('service.movers') }}">ASL Movers</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-lg-2" href="{{ route('home') }}#about-us">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-lg-2" href="{{ route('home') }}#clients">Clients</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-lg-2" href="{{ route('home') }}#contact">Contact Us</a>
          </li>
        </ul>
        <!-- Mobile WhatsApp Button -->
        <div class="mobile-whatsapp">
          <a href="https://wa.me/1234567890" class="btn-whatsapp w-100 justify-content-center">
            <svg class="whatsapp-icon" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.525 3.488"/>
            </svg>
            WhatsApp
          </a>
        </div>
      </div>
    </div>
    <!-- Desktop WhatsApp Button -->
    <a href="https://wa.me/1234567890" class="btn-whatsapp desktop-whatsapp">
      <svg class="whatsapp-icon" viewBox="0 0 24 24">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.525 3.488"/>
      </svg>
      WhatsApp
    </a>
    <button class="navbar-toggler pe-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const dropdowns = document.querySelectorAll('.offcanvas .dropdown-toggle');
  dropdowns.forEach(function(dd) {
    dd.addEventListener('click', function(e) {
      e.preventDefault();
      const parent = dd.parentElement;
      parent.classList.toggle('show');
      const menu = parent.querySelector('.dropdown-menu');
      if(parent.classList.contains('show')){
        menu.style.display = 'block';
      } else {
        menu.style.display = 'none';
      }
    });
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
