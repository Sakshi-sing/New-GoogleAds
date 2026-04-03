<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brand Again | Digital Marketing Agency</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="Image/Brand-Again-logo-4-2048x1152.png" height="100" width="100" alt="">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="#contact" class="btn btn-strategy">Book Your Free Strategy Call</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section  class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1>Grow Faster with a <span class="text-red">Results-Driven</span> <br> 
<span class="focus-digital">Digital Marketing</span> Agency</h1>
                    <p class="sub-text">
                        Brand Again helps startups, SMEs, and growing brands scale with performance-focused digital strategies. 
                        We build systems that generate traffic, leads, and revenue.
                    </p>
                    <div class="mt-5">
                        <a href="#contact" class="btn btn-strategy btn-lg py-3 px-5">
                            🚀 BOOK YOUR FREE STRATEGY CALL
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section py-5">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-6 position-relative">
                <div class="stats-card-main p-5 text-center shadow-lg rounded-4 position-relative bg-white">
                    <span class="badge bg-danger mb-3 px-3">Est. 2024</span>
                    <h2 class="display-1 fw-bold mb-0">3X <span class="fs-4 fw-normal text-muted">Growth</span></h2>
                    <p class="text-muted">Average ROI for our clients</p>
                </div>

                <div class="stats-card-sub bg-dark text-white p-3 rounded-4 shadow position-absolute">
                    <div class="d-flex align-items-center gap-3">
                        <div class="fire-icon fs-3">🔥</div>
                        <div>
                            <h4 class="mb-0 fw-bold">180%</h4>
                            <p class="mb-0 small text-secondary">Traffic Increase</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <h6 class="text-danger fw-bold text-uppercase ls-2">About Brand Again</h6>
                <h2 class="fw-bold display-5 mb-4">
                    We Don't Just Market. <br>
                    <span class="text-danger">We Engineer ROAS.</span>
                </h2>
                <p class="text-muted fs-5 mb-5">
                    Brand Again is a full-service agency focused on <strong>measurable growth</strong>. No generic templates. No vanity metrics. Just data-backed strategies that turn clicks into customers.
                </p>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="d-flex gap-2">
                            <span class="text-danger fw-bold">✓</span>
                            <div>
                                <h6 class="fw-bold">Custom Strategies</h6>
                                <p class="small text-muted">Tailored roadmaps for your unique business goals.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-2">
                            <span class="text-danger fw-bold">✓</span>
                            <div>
                                <h6 class="fw-bold">Transparent Data</h6>
                                <p class="small text-muted">Live dashboards so you see every rupee spent.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold">
                    Learn Our Secret Sauce →
                </a>
            </div>

        </div>
    </div>
</section>

<section id="services" class="services-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-danger fw-bold text-uppercase ls-2">What We Do</h6>
            <h2 class="display-5 fw-bold text-white mt-3">Services That Drive <span class="text-danger">Growth</span></h2>
            <p class="text-secondary mx-auto mt-3" style="max-width: 600px;">
                We don't just provide services; we build revenue-generating systems tailored for your brand.
            </p>
        </div>

        <div class="row g-4">
            <?php
            // PHP Array for dynamic services
            $services = [
                ['icon' => '💻', 'title' => 'Website Development', 'desc' => 'Custom design, eCommerce solutions, and optimized UX/UI built to convert.', 'outcome' => 'MORE SALES'],
                ['icon' => '📱', 'title' => 'Social Media Management', 'desc' => 'Content planning and paid social campaigns that build brand authority.', 'outcome' => 'CONSISTENT LEADS', 'featured' => true],
                ['icon' => '🔍', 'title' => 'SEO Services', 'desc' => 'Structured strategies to improve rankings and attract high-intent traffic.', 'outcome' => 'ORGANIC GROWTH'],
                ['icon' => '🚀', 'title' => 'Google Ads Management', 'desc' => 'ROI-focused search and display campaigns that maximize your ad spend.', 'outcome' => 'PROFITABLE SCALING'],
                ['icon' => '✍️', 'title' => 'Content Creation', 'desc' => 'Persuasive content that educates, engages, and influences buyer decisions.', 'outcome' => 'BRAND TRUST', 'featured' => true],
                ['icon' => '🎯', 'title' => 'Performance Marketing', 'desc' => 'Scale your revenue with high-intent paid campaigns across Meta, LinkedIn, and more.', 'outcome' => '5X ROI SCALABILITY']
            ];

            foreach ($services as $s): 
                $borderClass = isset($s['featured']) ? 'featured-card' : '';
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 p-4 <?php echo $borderClass; ?>">
                    <div class="icon-box mb-4 fs-1"><?php echo $s['icon']; ?></div>
                    <h4 class="text-white fw-bold mb-3"><?php echo $s['title']; ?></h4>
                    <p class="text-secondary mb-4"><?php echo $s['desc']; ?></p>
                    <hr class="border-secondary opacity-25">
                    <p class="outcome-text text-danger fw-bold mb-0">OUTCOME: <?php echo $s['outcome']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

  <section id="process" class="section-padding" style="background-color: #d6d6d6 ;">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-danger fw-bold text-uppercase mb-2 py-5" style="letter-spacing: 3px;">How We Work</h6>
            <h2 class="display-5 fw-bold text-black">The Engineering <span class="text-gradient-red">Process</span></h2>
        </div>

        <div class="process-wrapper">
            <div class="row g-0">
                <div class="col-lg-2 col-md-4 col-6 process-item">
                    <div class="process-step">
                        <div class="step-number">01</div>
                        <div class="step-icon shadow-glow">🔍</div>
                        <h5 class=" mt-3 text-black">Discover</h5>
                        <p class="small text-secondary px-2">Analyze brand & market.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 process-item">
                    <div class="process-step">
                        <div class="step-number">02</div>
                        <div class="step-icon shadow-glow">📊</div>
                        <h5 class=" mt-3 text-black">Strategize</h5>
                        <p class="small text-secondary px-2">Build growth roadmap.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 process-item">
                    <div class="process-step active-step">
                        <div class="step-number">03</div>
                        <div class="step-icon shadow-glow">⚡</div>
                        <h5 class=" mt-3 text-black">Execute</h5>
                        <p class="small text-secondary px-2">Launch campaigns.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 process-item">
                    <div class="process-step">
                        <div class="step-number">04</div>
                        <div class="step-icon shadow-glow">⚙️</div>
                        <h5 class=" mt-3 text-black">Optimize</h5>
                        <p class="small text-secondary px-2">Improve performance.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8 col-12 process-item">
                    <div class="process-step final-step">
                        <div class="step-number">05</div>
                        <div class="step-icon shadow-glow-red">📈</div>
                        <h5 class=" mt-3 text-black">Scale & Dominate</h5>
                        <p class="small text-secondary px-3">Expand what works to maximize revenue.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact"  class="hero-custom-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white mb-5 mb-lg-0">
                <h6 class="text-danger fw-bold text-uppercase mb-3">Let's Talk Business</h6>
                <h1 class="display-3 fw-800 mb-4">Ready to <span class="text-red">Brand Again?</span></h1>
                <p class="fs-5 text-secondary mb-5" style="max-width: 500px;">
                    Generic agencies give you reports. We give you revenue. 
                    Fill out the form to get your custom growth roadmap.
                </p>

                <div class="d-flex align-items-center mb-4">
                    <div class="feature-icon-bg me-3">🚀</div>
                    <div>
                        <h6 class="mb-0 fw-bold">Fast Onboarding</h6>
                        <p class="small text-secondary mb-0">Get started within 48 hours.</p>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="feature-icon-bg me-3">📊</div>
                    <div>
                        <h6 class="mb-0 fw-bold">Data-First Approach</h6>
                        <p class="small text-secondary mb-0">No guesswork, only proven strategies.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-container p-4 p-md-5">
                    <h2 class="text-center fw-bold mb-4">Book Your Free Call</h2>
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div id="success-alert" style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb; text-align: center;">
       <strong>Success!</strong> Your request has been sent. Our team will contact you soon.
    </div>
    
  
<?php endif; ?>
                    <form action="send_mail.php" method="POST">

   <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control modern-input" placeholder="Your Name" required>
            </div>
            <div class="col-md-6">
                <input type="email" name="email" class="form-control modern-input" placeholder="Email Address" required>
            </div>
            <div class="col-12">
                <input type="text" name="website" class="form-control modern-input" placeholder="Website URL (Optional)">
            </div>
            <div class="col-12">
                <select name="service" class="form-select modern-input" required>
                    <option selected disabled value="">Which service do you need?</option>
                    <option>SMM(Social Media Management)</option>
                    <option>SEO & Organic Growth</option>
                    <option>Paid Ads (Google/FB)</option>
                    <option>Website Development</option>
                    <option>Full Digital Suite</option>
                </select>
            </div>
            <div class="col-12">
                <textarea name="message" class="form-control modern-input" rows="4" placeholder="Tell us about your goals..."></textarea>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" name="submit" class="btn btn-danger w-100 py-3 shadow-red">
                    Submit
                </button>
            </div>
        </div>
</form>
                </div>
            </div>
        </div>
    </div>
</section>

 <section class="section-padding faq-section" style="background-color: #fcfcfc;">
    <div class="container" style="max-width: 900px;">
        <div class="text-center mb-5">
            <h6 class="text-danger fw-bold text-uppercase mb-2 py-5" style="letter-spacing: 2px;">Got Questions?</h6>
            <h2 class="display-6 fw-bold">Commonly Asked <span class="text-danger">Questions</span></h2>
        </div>

        <div class="accordion custom-faq" id="faqAccordion">
            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                        How long does it take to see measurable results?
                    </button>
                </h2>
                <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        SEO results typically take 3–6 months, while paid campaigns like Google Ads or Meta Ads can start generating leads within the first week of launch.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                        Do you work with small startups or just big brands?
                    </button>
                </h2>
                <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        We work with both! We have specialized packages for startups to help them scale from zero, as well as advanced strategies for established SMEs looking for 3X growth.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f3">
                        How much do your digital marketing services cost?
                    </button>
                </h2>
                <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Our pricing is customized based on your goals and industry. We don't believe in "one size fits all." Book a free strategy call for a personalized quote.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f4">
                        Will I get a dedicated account manager?
                    </button>
                </h2>
                <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Yes, every client is assigned a dedicated strategist who provides weekly updates and transparent monthly reports so you're always in the loop.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f5">
                        Can you help with rebranding an existing business?
                    </button>
                </h2>
                <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Absolutely. As "Brand Again," we specialize in giving old brands a fresh digital identity, modern website, and high-performance marketing systems.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

   
   <section class="section-padding position-relative overflow-hidden" style="background: #0a0a0a; padding: 100px 0;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 50% 50%, rgba(146, 29, 29, 0.15) 0%, transparent 70%); z-index: 1;"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <div class="cta-box text-center">
            <h6 class="text-danger fw-bold text-uppercase mb-3" style="letter-spacing: 4px;">Don't Get Left Behind</h6>
            <h2 class="display-4 fw-bold text-white mb-4">Stop Guessing. <br>Start <span class="text-gradient-red-glow">Growing.</span></h2>
            <p class="lead text-light mb-5 mx-auto" style="max-width: 650px; opacity: 0.8;">
                Your competitors are already capturing your market share. Join 50+ brands that scaled their revenue with Brand Again.
            </p>
            
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="#contact" class="btn btn-primary btn-lg px-5 py-3 glow-button">
                    🚀 Start My Growth Plan
                </a>
                <a href="https://wa.me/+919670919991" class="btn btn-outline-light btn-lg px-5 py-3">
                    Chat on WhatsApp
                </a>
            </div>
            
            <div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
                <p class="small text-secondary mb-0">Free Strategy Call • No Obligations • 100% Confidential</p>
            </div>
        </div>
    </div>
</section>

<footer class="creative-footer">
    <div class="container">
        <div class="footer-top-cta d-flex justify-content-between align-items-center flex-wrap">
            <h2 class="text-white fw-bold mb-0">Have a project in mind?</h2>
            <a href="#contact-section" class="btn-footer-neon">Let's Talk 👋</a>
        </div>

        <div class="row mt-5 pt-5">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <img src="Image/Brand-Again-logo-4-2048x1152.png" height="50" alt="Logo" class="mb-4">
                <p class="text-white fs-5 mb-4" style="max-width: 400px;">
                    We are more than a marketing agency. We are your partners in <b>Growth & Innovation</b>.
                </p>
                <div class="contact-info-list">
                    <div class="contact-info-list">
    <p class="mb-2 text-white">
        <span style="color: #921d1d;" class="me-2">📍</span>Brand Again 2nd Floor, B-94, Vibhuti Khand, Gomti Nagar,<br/> Lucknow, Uttar Pradesh 226010
    </p>
    
    <p class="mb-2 text-white">
        <span style="color: #921d1d;" class="me-2">📧</span> 
        <a href="mailto:info@brandagain.in" class="text-white text-decoration-none">info@brandagain.in</a>
    </p>
    
    <p class="mb-2 text-white">
        <span style="color: #921d1d;" class="me-2">📞</span> 
        <a href="tel:+91-9670919991" class="text-white text-decoration-none">+91-9670919991</a>
    </p>
</div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                <h5 class="text-white text-uppercase small fw-bold mb-4" style="letter-spacing: 2px;">What We Do</h5>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled creative-links">
                            <li><a href="#">SEO Strategy</a></li>
                            <li><a href="#">Google Ads</a></li>
                            <li><a href="#">Web Design</a></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled creative-links">
                            <li><a href="#">Social Media</a></li>
                            <li><a href="#">Content Writing</a></li>
                            <li><a href="#">Re-Branding</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="text-white text-uppercase small fw-bold mb-4" style="letter-spacing: 2px;">Connect</h5>
                <div class="d-flex gap-3">
                    <div class="d-flex gap-3">
    <a href="https://www.facebook.com/brandagainindia/" class="social-box fb-hover" title="Facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
    <a href="https://www.instagram.com/brandagain_/" class="social-box ig-hover" title="Instagram">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="https://www.linkedin.com/company/brand-again/" class="social-box ln-hover" title="LinkedIn">
        <i class="fab fa-linkedin-in"></i>
    </a>
    <a href="https://www.youtube.com/@Brand-Again" class="social-box yt-hover" title="YouTube">
        <i class="fab fa-youtube"></i>
    </a>
</div>
                </div>
                <p class="text-white mt-4 small">Follow us for weekly digital marketing growth hacks.</p>
            </div>
        </div>

        <div class="footer-bottom mt-5">
            <div class="d-flex justify-content-between flex-wrap gap-3">
                <p class="mb-0 text-white small text-white">&copy; 2026 Brand Again. Crafted for results.</p>
                <div class="bottom-links">
                    <a href="#" class="text-white small text-decoration-none mx-2">Privacy</a>
                    <a href="#" class="text-white small text-decoration-none mx-2">Terms</a>
                </div>
            </div>
        </div>
    </div>
</footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>