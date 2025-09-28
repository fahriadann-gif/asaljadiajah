<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Why Choosing ASL Section</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>

<!-- Why Choosing ASL Section -->
<section class="why-asl-section py-5" style="background-color: #ffffffff;">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Column - Image -->
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <div class="image-container">
                    <div class="image-wrapper">
                        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="ASL Movers Team" 
                             class="main-image">
                        <div class="image-overlay"></div>
                        <div class="decorative-shapes">
                            <div class="shape-1"></div>
                            <div class="shape-2"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Content -->
            <div class="col-lg-6 col-md-12">
                <div class="content-wrapper">
                    <!-- Section Header -->
                    <div class="section-header mb-4">
                        <h3 class="sub-title">We Are Trusted Logistics Company Since 2016</h3>
                    </div>
                    
                    <!-- Features List -->
                    <div class="features-list">
                        <!-- Feature 1 -->
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div class="feature-content">
                                <h4 class="feature-title">ASL Mover Prioritizes Quality</h4>
                                <p class="feature-description">
                                    Almost all ASL Movers clients are satisfied with the services 
                                    provided because we implement high work standards and strict 
                                    procedures to provide the best quality service
                                </p>
                            </div>
                        </div>
                        
                        <!-- Feature 2 -->
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <div class="feature-content">
                                <h4 class="feature-title">For Security and Reliability Reasons</h4>
                                <p class="feature-description">
                                    The security of your belongings is our top priority. We will provide 
                                    the best advice on how to handle each different type of item while 
                                    maintaining quality standards and compliance. We apply the 
                                    principle of prudence in handling client belongings
                                </p>
                            </div>
                        </div>
                        
                        <!-- Feature 3 -->
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-tools"></i>
                            </div>
                            <div class="feature-content">
                                <h4 class="feature-title">Post-Moving Services</h4>
                                <p class="feature-description">
                                    One of our dedications to customer satisfaction is customer 
                                    service after the move takes place to ensure there are no 
                                    complaints during or after the move is complete. Even if there are 
                                    any, we will immediately resolve your complaints.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Why ASL Section */
.why-asl-section {
    background-color: #ffffffff;
    padding: 120px 0;
    position: relative;
    overflow: hidden;
}

/* Image Container */
.image-container {
    position: relative;
    padding-right: 2rem;
    height: 100%;
    display: flex;
    align-items: center;
}

.image-wrapper {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 14px 40px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
    width: 100%;
}

.main-image {
    width: 100%;
    height: 520px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.image-wrapper:hover .main-image {
    transform: scale(1.05);
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(108, 92, 231, 0.1), rgba(116, 185, 255, 0.1));
    z-index: 1;
}

/* Decorative Shapes */
.decorative-shapes {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.shape-1 {
    position: absolute;
    top: -20px;
    left: -20px;
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ff6600, #ff3300);
    border-radius: 20px;
    z-index: -1;
    animation: float 6s ease-in-out infinite;
}

.shape-2 {
    position: absolute;
    bottom: -15px;
    right: -15px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 50%;
    z-index: -1;
    animation: float 8s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(5deg); }
}

/* Content Wrapper */
.content-wrapper {
    padding-left: 2rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Section Header */
.section-header {
    margin-bottom: 2rem;
}

.sub-title {
    font-size: 2rem;
    line-height: 1.3;
    letter-spacing: 0.2px;
}

/* Features List */
.features-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* Feature Item */
.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 1.25rem;
    padding: 1.25rem;
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid rgba(17, 24, 39, 0.06);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.feature-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #ff6600, #ff3300);
    transition: width 0.3s ease;
}

.feature-item:hover {
    transform: translateX(5px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
    border-color: rgba(17, 24, 39, 0.12);
}

.feature-item:hover::before {
    width: 8px;
}

.feature-item:nth-child(2)::before {
    background: linear-gradient(180deg, #3b82f6, #1d4ed8);
}

.feature-item:nth-child(3)::before {
    background: linear-gradient(180deg, #ff6600, #ff3300);
}

/* Feature Icon */
.feature-icon {
    flex-shrink: 0;
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: white;
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.14);
    transition: all 0.3s ease;
}

.feature-item:nth-child(1) .feature-icon {
    background: linear-gradient(135deg, #ff6600, #ff3300);
}

.feature-item:nth-child(2) .feature-icon {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.feature-item:nth-child(3) .feature-icon {
    background: linear-gradient(135deg, #ff6600, #ff3300);
}

.feature-item:hover .feature-icon {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
}

/* Feature Content */
.feature-content {
    flex: 1;
}

.feature-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #2d3436;
    margin-bottom: 0.8rem;
    line-height: 1.3;
}

.feature-description {
    font-size: 1rem;
    line-height: 1.7;
    color: #636e72;
    margin: 0;
    text-align: justify;
}

/* Responsive Design */
@media (max-width: 991.98px) {
    .why-asl-section {
        padding: 80px 0;
    }
    
    .image-container {
        padding-right: 0;
        margin-bottom: 2rem;
    }
    
    .main-image { height: 380px; }
    
    .content-wrapper {
        padding-left: 0;
    }
}

@media (max-width: 768px) {
    .main-image { height: 300px; }
    
    .features-list { gap: 1rem; }
}

@media (max-width: 576px) {
    .feature-item { padding: 1rem; flex-direction: column; text-align: center; }
    
    .feature-icon { margin: 0 auto; }
    
    .decorative-shapes {
        display: none;
    }
}
</style>

</body>
</html>