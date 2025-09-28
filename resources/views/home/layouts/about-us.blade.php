<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us Section</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>

<!-- About Us Section -->
<section id="about-us" class="about-us-section py-5" style="background-color: #f8fafc;">
  <div class="container">
    <div class="row">
      <!-- Left Column -->
      <div class="col-lg-7 col-md-12 mb-4 mb-lg-0">
        <div class="about-content">
          <h2 class="section-title mb-4">PT Anugerah Sakti Lestari</h2>
          <div class="about-text">
            <p class="about-paragraph">
              PT Anugerah Sakti Lestari (ASL Movers) started its business in 
              2012 in Jakarta. Over time, the trust from our consumers has 
              resulted in a good reputation allowing us to expand our wings 
              and add more services in the form of office moving services in 
              2016 and document archival management services in 2019.
            </p>
            <p class="about-paragraph-2">
              ASL Movers is supported by a professional and experienced 
              team in their field. We create a dynamic work environment so 
              that every individual can be the best version of themselves in 
              carrying out their work. This makes ASL Movers a reliable office 
              moving service provider in various situations and conditions. 
              Currently, ASL Movers has collaborated with various companies 
              and institutions as a trusted partner to meet office moving and 
              document archiving needs in Indonesia.
            </p>
          </div>
        </div>
      </div>
      
      <!-- Right Column -->
      <div class="col-lg-5 col-md-12">
        <div class="vision-mission-container">
          <!-- Vision -->
          <div class="vm-card vision-card mb-4">
            <div class="vm-content">
              <div class="vm-header">
                <div class="vm-icon-inline">
                  <i class="bi bi-bookmark-fill"></i>
                </div>
                <h3 class="vm-title">Vision</h3>
              </div>
              <p class="vm-text">
                To become a trusted and valuable partner for each of our customers
              </p>
            </div>
          </div>
          <!-- Mission -->
          <div class="vm-card mission-card">
            <div class="vm-content">
              <div class="vm-header">
                <div class="vm-icon-inline">
                  <i class="bi bi-bookmark-fill"></i>
                </div>
                <h3 class="vm-title">Mission</h3>
              </div>
              <p class="vm-text">
                To exceed our customers' expectations in terms of quality, delivery and cost 
                through continuous quality improvement.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* General Section */
.about-us-section {
  background-color: #f8fafc;
  padding: 80px 0;
}


.section-title {
  font-size: 2.8rem;
  font-weight: 800;
  color: #2d3436;
  line-height: 1.2;
  margin-bottom: 2rem;
}

/* Text */
.about-content {
  padding-right: 2rem;
}

.about-text {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #555;
}

.about-paragraph {
  margin-bottom: 1.5rem;
  text-align: justify;
}
.about-paragraph-2 {
  margin-bottom: 1.5rem;
  text-align: justify;
}

/* Vision & Mission Container */
.vision-mission-container {
  padding-left: 2rem;
  margin-left: auto;
  max-width: 420px;
}

/* Cards */
.vm-card {
  background: #fff;
  border-radius: 25px;
  padding: 35px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.08);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
  margin-left: auto;
  border: 2px solid transparent;
}

.vm-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 6px;
  background: linear-gradient(90deg, #ff7e5f, #feb47b);
  transition: all 0.3s ease;
}

.vm-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 20px 50px rgba(0,0,0,0.15);
  border-color: rgba(255,138,0,0.2);
}

.vm-card:hover::before { height: 8px; }

/* Vision */
.vision-card::before {
  background: linear-gradient(135deg, #ff6a00, #ff9800);
}
.vision-card:hover { border-color: rgba(255,152,0,0.3); }

/* Mission */
.mission-card::before {
  background: linear-gradient(135deg, #ff8c00, #ffb347);
}
.mission-card:hover { border-color: rgba(255,140,0,0.3); }

/* Header with Icon */
.vm-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 15px;
}

/* Icons */
.vm-icon-inline {
  width: 45px; height: 45px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.4rem;
  color: #fff;
  transition: all 0.3s ease;
}

.vision-card .vm-icon-inline {
  background: linear-gradient(135deg, #ff6a00, #ff9800);
}
.mission-card .vm-icon-inline {
  background: linear-gradient(135deg, #ff6a00, #ff9800);
}

/* Title */
.vm-title {
  font-size: 1.7rem;
  font-weight: 800;
  margin: 0;
  background: linear-gradient(135deg, #ff6a00, #ff9800);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-transform: uppercase;
  letter-spacing: 1px;
  position: relative;
}


.vm-title::after {
  content: '';
  position: absolute;
  bottom: -3px; left: 0;
  width: 0; height: 3px;
  background: linear-gradient(90deg, #ff6a00, #ff9800);
  transition: width 0.4s ease;
}

.vm-card:hover .vm-title::after { width: 100%; }

/* Text */
.vm-text {
  font-size: 1.05rem;
  line-height: 1.7;
  color: #555;
  margin: 0;
  font-weight: 500;
}

/* Responsive */
@media (max-width: 991.98px) {
  .section-title { font-size: 2.2rem; }
  .about-content { padding-right: 0; margin-bottom: 2rem; }
  .vision-mission-container { padding-left: 0; max-width: 100%; }
  .about-paragraph-2 { display: none; }
}
@media (max-width: 768px) {
  .about-us-section { padding: 60px 0; }
  .section-title { font-size: 1.8rem; }
  .vm-card { padding: 30px; }
  .vm-header { justify-content: center; }
  .vm-title { font-size: 1.4rem; text-align: center; }
}
@media (max-width: 576px) {
  .vm-card { padding: 20px; }
  .vm-title { font-size: 1.2rem; }
}
</style>

</body>
</html>
