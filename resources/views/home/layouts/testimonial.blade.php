<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Testimonials</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .testimonial-section {
      background: #ffffffff;
      padding: 32px 0 24px; /* tighter spacing above, smallest at bottom */
      text-align: center;
      position: relative;
      min-height: 380px; /* Reduced minimum height */
      overflow: hidden; /* Add this to prevent scrolling */
    }

    .testimonial-section h2 {
      font-size: 2rem; /* Match maps header */
      font-weight: 800;
      letter-spacing: 0.2px;
      color: #111827;
      margin-bottom: 24px;
    }
    .testimonial-card {
      background: linear-gradient(180deg, #ffffff 0%, #fbfbfb 100%);
      border-radius: 16px;
      padding: 22px; /* Reduced padding */
      border: 1px solid rgba(17, 24, 39, 0.08);
      box-shadow: 0 10px 26px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      min-height: 250px; /* Reduced minimum height */
      position: relative;
      overflow: hidden;
    }
    .testimonial-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(0,0,0,0.12);
      border-color: rgba(17, 24, 39, 0.12);
    }

    /* Decorative quote mark */
    .testimonial-card::after {
      content: "\201C"; /* opening quote */
      position: absolute;
      top: -10px;
      right: 12px;
      font-size: 80px;
      line-height: 1;
      color: rgba(17, 24, 39, 0.06);
      font-weight: 800;
      pointer-events: none;
    }

    /* Accent bar on the left */
    .testimonial-card::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(180deg, #ff6600, #ff3300);
      opacity: 0.9;
    }
    .testimonial-author {
      display: flex;
      align-items: flex-start;
      margin-bottom: 12px; /* Reduced margin */
    }
    .testimonial-author img {
      width: 50px; /* Smaller image */
      height: 50px; /* Smaller image */
      border-radius: 50%;
      object-fit: cover;
      margin-right: 12px; /* Reduced margin */
      border: 2px solid #eee; /* Thinner border */
    }
    .testimonial-author > div {
      text-align: left; /* Align text to left */
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .testimonial-author h5 {
      margin: 0 0 2px 0;
      font-weight: 700;
      color: #111827;
    }

    .testimonial-author p {
      margin: 0;
      font-size: 0.85rem;
      color: #6b7280;
      line-height: 1.3;
    }
    .testimonial-content {
      display: flex;
      flex-direction: column;
      height: 100%;
      justify-content: flex-start; /* Align content to top */
    }
    .testimonial-card p {
      font-size: 0.95rem; /* Slightly larger for readability */
      line-height: 1.6;
      color: #374151;
      margin-bottom: 0;
      flex-grow: 1;
      text-align: left;
      font-style: italic;
    }
    .carousel-inner { min-height: 280px; }
    .carousel-item {
      padding-bottom: 0; /* Remove padding since we removed indicators */
    }
    .carousel-item.active,
    .carousel-item-next,
    .carousel-item-prev {
      display: flex;
    }
    @media (max-width: 767.98px) {
      .testimonial-section {
        padding: 30px 15px;
      }
      
      .testimonial-card {
        min-height: 220px; /* Fixed height for mobile */
        height: 220px; /* Fixed height for mobile */
        margin-bottom: 15px;
        overflow-y: auto; /* Allow scrolling if content is too long */
      }
      
      .carousel-inner {
        min-height: auto;
      }
      
      .carousel-item {
        padding-bottom: 0;
      }
      
      .row.g-4 {
        margin: 0 -10px;
      }
      
      .col-md-4 {
        padding: 0 10px;
      }
      
      .testimonial-author {
        margin-bottom: 10px;
      }
      
      .testimonial-author img {
        width: 40px; /* Even smaller for mobile */
        height: 40px;
      }
      
      .testimonial-card p {
        font-size: 0.85rem;
        line-height: 1.4;
      }
    }

    /* Add these new styles for better alignment */
    .row.g-4 {
      align-items: stretch;
    }

    .col-md-4.d-flex {
      margin-bottom: 0;
    }
  </style>
</head>
<body>

  <!-- Testimonial Section -->
  <section class="testimonial-section">
    <div class="container-lg">
      <h2>WHAT OUR CLIENTS SAY</h2>

      <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" aria-label="Testimonials Carousel">
        <div class="carousel-inner">

          <!-- Slide 1 -->
          <div class="carousel-item active">
            <div class="row g-4">
              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Photo of Ega Dwi Maresthy">
                      <div>
                        <h5>Ega Dwi Maresthy</h5>
                        <p>Chief of Human Capital<br>& Corporate Secretary Batumbu</p>
                      </div>
                    </div>
                    <p>
                      ASL Movers provide good service and are such a great source of support during our relocation activities.
                      They have skilled, professional, and experienced manpower. Our relocation finished earlier than expected
                      and created a huge satisfaction for our company.
                    </p>
                  </div>
                </div>
              </div>

              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Photo of John Doe">
                      <div>
                        <h5>John Doe</h5>
                        <p>Operations Manager<br>Tech Solutions</p>
                      </div>
                    </div>
                    <p>
                      The professionalism of ASL Movers exceeded our expectations. Their dedication and efficiency allowed us
                      to smoothly transition offices without any downtime. Highly recommended!
                    </p>
                  </div>
                </div>
              </div>

              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/women/47.jpg" alt="Photo of Sarah Johnson">
                      <div>
                        <h5>Sarah Johnson</h5>
                        <p>HR Director<br>Global Corp</p>
                      </div>
                    </div>
                    <p>
                      From planning to execution, ASL Movers made everything seamless. Their expertise and experience really
                      showed throughout the relocation process. Truly a reliable partner.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-item">
            <div class="row g-4">
              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/men/54.jpg" alt="Photo of Michael Lee">
                      <div>
                        <h5>Michael Lee</h5>
                        <p>CEO<br>Startup Hub</p>
                      </div>
                    </div>
                    <p>
                      We were impressed by the speed and professionalism. ASL Movers made our office relocation stress-free
                      and on time. Their team was proactive and very supportive.
                    </p>
                  </div>
                </div>
              </div>

              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/women/60.jpg" alt="Photo of Emily Wong">
                      <div>
                        <h5>Emily Wong</h5>
                        <p>Finance Manager<br>Bright Ventures</p>
                      </div>
                    </div>
                    <p>
                      The entire team worked with precision and care. We had zero damages during the move and the project
                      was completed well ahead of schedule. Excellent job!
                    </p>
                  </div>
                </div>
              </div>

              <div class="col-md-4 d-flex">
                <div class="testimonial-card h-100">
                  <div class="testimonial-content">
                    <div class="testimonial-author">
                      <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Photo of David Smith">
                      <div>
                        <h5>David Smith</h5>
                        <p>IT Director<br>NextGen Systems</p>
                      </div>
                    </div>
                    <p>
                      Smooth process from start to finish. Their highly skilled staff ensured everything went according
                      to plan. Definitely a company we would hire again in the future.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
document.addEventListener('DOMContentLoaded', function() {
  function equalizeCardHeights() {
    const activeSlide = document.querySelector('.carousel-item.active');
    if (!activeSlide) return;
    
    const cards = activeSlide.querySelectorAll('.testimonial-card');
    
    // For mobile view - set fixed height
    if (window.innerWidth < 768) {
      cards.forEach(card => {
        card.style.height = '220px';
      });
      return;
    }
    
    // For desktop view - equalize heights
    let maxHeight = 0;
    
    // Reset heights first
    cards.forEach(card => card.style.height = 'auto');
    
    // Find maximum height
    cards.forEach(card => {
      const cardHeight = card.offsetHeight;
      maxHeight = Math.max(maxHeight, cardHeight);
    });
    
    // Set all cards to maximum height
    cards.forEach(card => {
      card.style.height = `${maxHeight}px`;
    });
  }

  // Run on load
  equalizeCardHeights();

  // Run on window resize with debounce
  let resizeTimeout;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(equalizeCardHeights, 250);
  });

  // Run when carousel slides
  const carousel = document.getElementById('testimonialCarousel');
  carousel.addEventListener('slid.bs.carousel', equalizeCardHeights);
  carousel.addEventListener('slide.bs.carousel', function() {
    // Maintain scroll position
    const scrollY = window.scrollY;
    setTimeout(() => window.scrollTo(0, scrollY), 50);
  });
});
</script>
</body>
</html>
