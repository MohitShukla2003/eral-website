@extends('frontend.layouts.app')

@section('title', 'Home | ERAL Industries')

@section('meta_description',
'ERAL Industries is a leading aluminium extrusion manufacturer in India offering premium aluminium profiles, fabrication, powder coating and industrial solutions.')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')

<section id="home" class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-pattern"></div>

    <div class="container hero-content">

        <div class="row align-items-center">

            <!-- Left Content -->
            <div class="col-lg-7">

                <span class="hero-badge mb-3 d-inline-block">
                    ISO 9001:2015 CERTIFIED
                </span>

                <h1 class="hero-title">
                    Precision Aluminium <br>
                    <span class="text-orange">Extrusion Solutions</span><br>
                    for Modern Industries
                </h1>

                <p class="hero-subtitle mt-4">
                    Delivering high-quality aluminium profiles with advanced
                    manufacturing
                    <br class="d-none d-md-block">
                    technology and precision engineering. Partner with India's
                    most reliable
                    <br class="d-none d-md-block">
                    extrusion manufacturer.
                </p>

                <div class="hero-buttons mt-5">
                    <a href="#"
                    class="btn btn-orange"
                    data-bs-toggle="modal"
                    data-bs-target="#quoteModal">
                    Get a Quote
                    </a>

                    <a href="{{ route('products') }}" class="btn btn-outline-white btn-lg">
                    View Products
                    </a>
                        View Products
                    </a>
                </div>

            </div>

            <!-- Right Enquiry Form -->
            <div class="col-lg-5 mt-5 mt-lg-0">

                <div class="hero-enquiry">

                    <h3>Quick Enquiry</h3>

                    <p>
                        Fill the form and our team will contact you within 24
                        hours.
                    </p>

                    <form>

                        <div class="mb-3">
                            <input type="text"
                                class="form-control"
                                placeholder="Your Name"
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="email"
                                class="form-control"
                                placeholder="Email Address"
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="tel"
                                class="form-control"
                                placeholder="Phone Number"
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="text"
                                class="form-control"
                                placeholder="Product Requirement">
                        </div>

                        <div class="mb-3">
                            <textarea
                                class="form-control"
                                rows="4"
                                placeholder="Your Message"></textarea>
                        </div>

                        <button class="btn btn-orange w-100">
                            Submit Enquiry
                        </button>

                    </form>

                </div>

            </div>

        </div>

      <!-- Stats Row -->
      <div class="hero-stats row mt-5 pt-4">
        <div class="col-6 col-md-3 stat-item text-center">
          <div class="stat-number" data-target="1">0</div>
          <div class="stat-plus">+</div>
          <div class="stat-label">Years Experience</div>
        </div>
        <div class="col-6 col-md-3 stat-item text-center">
          <div class="stat-number" data-target="1000">0</div>
          <div class="stat-plus">+</div>
          <div class="stat-label">MT Annual Capacity</div>
        </div>
        <div class="col-6 col-md-3 stat-item text-center">
          <div class="stat-number" data-target="50">0</div>
          <div class="stat-plus">+</div>
          <div class="stat-label">Global Clients</div>
        </div>
        <div class="col-6 col-md-3 stat-item text-center">
          <div class="stat-number iso-stat">ISO</div>
          <div class="stat-label">Certified Quality</div>
        </div>
      </div>
    </div>
    <div class="hero-scroll-indicator">
      <span></span>
    </div>
  </section>
  <!-- ===================== ABOUT ===================== -->
  <section id="about" class="section-pad bg-white fade-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="about-image-wrapper">
            <img src="{{ asset('images/about-factory.png') }}"
            alt="ERAL Factory"
            class="img-fluid rounded-2 about-img">
            <div class="about-experience-badge">
              <span class="exp-number">1+</span>
              <span class="exp-text">Years of<br>Excellence</span>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <span class="section-label">About ERAL Aluminium</span>
          <h2 class="section-title">Engineering Excellence<br>Since 2026</h2>
          <p class="section-body mt-4">
            ERAL Aluminium Industries is one of India's most trusted aluminium extrusion manufacturers, headquartered in Raipur Chhattisgarh. With over two decades of precision engineering, we supply high-quality custom aluminium profiles to industries spanning construction, solar, automotive, and aerospace.
          </p>
          <p class="section-body">
            Our state-of-the-art extrusion plant is equipped with the latest German and Italian machinery, ensuring dimensional accuracy, superior surface finish, and consistent quality in every batch.
          </p>
          <div class="about-badges mt-4">
            <span class="badge-check"><i class="bi bi-check-circle-fill text-orange me-2"></i>ISO Certified Manufacturing</span>
            <span class="badge-check"><i class="bi bi-check-circle-fill text-orange me-2"></i>Advanced Extrusion Plants</span>
            <span class="badge-check"><i class="bi bi-check-circle-fill text-orange me-2"></i>Custom Aluminium Solutions</span>
            <span class="badge-check"><i class="bi bi-check-circle-fill text-orange me-2"></i>Pan-India &amp; Global Export</span>
          </div>
          <a href="contact.html" class="btn btn-orange mt-5">Get In Touch <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== PRODUCTS ===================== -->
  <section id="products" class="section-pad bg-light fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">What We Manufacture</span>
        <h2 class="section-title">Our Product Range</h2>
        <p class="section-subtitle">Precision-engineered aluminium profiles for every industrial application</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-1.png') }}"
              alt="Aluminium Window Profiles"
              class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Aluminium Window Profiles</h5>
              <p class="product-desc">High-precision window frame sections with excellent weather resistance and dimensional accuracy.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-2.png') }}"
     alt="Industrial Aluminium Profiles"
     class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Industrial Aluminium Profiles</h5>
              <p class="product-desc">Structural and functional profiles for heavy-duty industrial machinery and equipment.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-3.png') }}"
     alt="Solar Panel Frames"
     class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Solar Panel Frames</h5>
              <p class="product-desc">Lightweight yet strong anodized aluminium frames optimized for solar panel mounting systems.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-4.png') }}"
     alt="Heat Sink Profiles"
     class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Heat Sink Profiles</h5>
              <p class="product-desc">Thermally efficient heat dissipation profiles for LED lighting, electronics, and power systems.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-5.png') }}"
     alt="Door & Curtain Wall Profiles"
     class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Door &amp; Curtain Wall Profiles</h5>
              <p class="product-desc">Architectural aluminium sections for doors, facades, and modern curtain wall systems.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="product-card">
            <div class="product-img-wrap">
              <img src="{{ asset('images/product-6.png') }}"
     alt="Custom Aluminium Sections"
     class="product-img">
              <div class="product-overlay"></div>
            </div>
            <div class="product-body">
              <h5 class="product-title">Custom Aluminium Sections</h5>
              <p class="product-desc">Bespoke profiles manufactured to your exact drawings and specifications with fast turnaround.</p>
              <a href="products-detail.html" class="btn btn-product">View Details <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===================== SERVICES ===================== -->
  <section id="services" class="section-pad bg-dark-navy fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label-light">What We Offer</span>
        <h2 class="section-title text-white">Our Services &amp; Capabilities</h2>
        <p class="section-subtitle text-white-50">End-to-end aluminium processing under one roof</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-gear-wide-connected"></i></div>
            <h5 class="service-title">Aluminium Extrusion</h5>
            <p class="service-desc">State-of-the-art extrusion presses from 500T to 2500T producing precise custom profiles at scale.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-brush-fill"></i></div>
            <h5 class="service-title">Powder Coating</h5>
            <p class="service-desc">High-durability powder coating in 200+ RAL colors with UV and corrosion resistance for all climates.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-layers-fill"></i></div>
            <h5 class="service-title">Anodizing</h5>
            <p class="service-desc">Architectural and industrial anodizing delivering superior hardness and long-lasting finish quality.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-cpu-fill"></i></div>
            <h5 class="service-title">CNC Machining</h5>
            <p class="service-desc">Precision CNC cutting, drilling, and milling for complex aluminium components with tight tolerances.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-tools"></i></div>
            <h5 class="service-title">Die Manufacturing</h5>
            <p class="service-desc">In-house die design and manufacturing for any profile shape with rapid prototyping and testing.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="service-icon"><i class="bi bi-lightbulb-fill"></i></div>
            <h5 class="service-title">Custom Design Support</h5>
            <p class="service-desc">Expert engineering team to optimize your profile design for performance, weight, and cost efficiency.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== WHY CHOOSE US ===================== -->
  <section id="why" class="section-pad bg-white fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Our Advantage</span>
        <h2 class="section-title">Why Industry Leaders<br>Choose ERAL Aluminium</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-bullseye"></i></div>
            <div class="why-counter counter-num" data-target="99">0</div>
            <div class="why-unit">%</div>
            <h6 class="why-title">Precision Rate</h6>
            <p class="why-desc">Industry-leading 99.8% dimensional accuracy across all profile types.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="why-counter counter-num" data-target="1">0</div>
            <div class="why-unit">+</div>
            <h6 class="why-title">Years Experience</h6>
            <p class="why-desc">Two decades of manufacturing expertise serving global markets.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-lightning-charge-fill"></i></div>
            <div class="why-counter counter-num" data-target="48">0</div>
            <div class="why-unit">hr</div>
            <h6 class="why-title">Express Delivery</h6>
            <p class="why-desc">48-hour express dispatch for standard profiles from stock inventory.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-tag-fill"></i></div>
            <div class="why-counter counter-num" data-target="30">0</div>
            <div class="why-unit">%</div>
            <h6 class="why-title">Cost Savings</h6>
            <p class="why-desc">Upto 30% cost savings vs. imported profiles with equivalent quality.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-shield-check"></i></div>
            <div class="why-counter counter-num" data-target="0">0</div>
            <div class="why-unit"></div>
            <h6 class="why-title">Zero Defect Policy</h6>
            <p class="why-desc">Strict multi-stage quality inspection ensures zero defects leave our plant.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi bi-globe2"></i></div>
            <div class="why-counter counter-num" data-target="25">0</div>
            <div class="why-unit">+</div>
            <h6 class="why-title">Export Countries</h6>
            <p class="why-desc">Exporting to 25+ countries across Asia, Middle East, Europe, and Africa.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== INFRASTRUCTURE ===================== -->
  <section id="infrastructure" class="section-pad bg-dark-navy fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label-light">Our Facility</span>
        <h2 class="section-title text-white">World-Class Manufacturing<br>Infrastructure</h2>
        <p class="section-subtitle text-white-50">200,000 sq.ft. state-of-the-art production facility in Raipur , Chhattisgarh</p>
      </div>
      <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="2"></button>
          <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner rounded-3">
          <div class="carousel-item active">
            <img src="{{ asset('images/gallery-1.png') }}"
     class="d-block w-100 gallery-img"
     alt="Extrusion Press Floor">
            <div class="carousel-caption-custom">
              <h5>Extrusion Press Floor</h5>
              <p>500T–2500T hydraulic extrusion presses running 24/7</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('images/gallery-2.png') }}"
     class="d-block w-100 gallery-img"
     alt="Quality Control Lab">
            <div class="carousel-caption-custom">
              <h5>Quality Control Laboratory</h5>
              <p>Spectroscopic analysis and precision measurement facility</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('images/hero-bg.png') }}"
     class="d-block w-100 gallery-img"
     alt="Surface Treatment Plant">
            <div class="carousel-caption-custom">
              <h5>Surface Treatment Plant</h5>
              <p>Automated powder coating and anodizing lines</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('images/about-factory (1).png') }}"
     class="d-block w-100 gallery-img"
     alt="Die Manufacturing Unit">
            <div class="carousel-caption-custom">
              <h5>Die Manufacturing Unit</h5>
              <p>In-house die design, machining, and testing center</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
          <span class="carousel-prev-icon"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
          <span class="carousel-next-icon"><i class="bi bi-chevron-right"></i></span>
        </button>
      </div>
    </div>
  </section>

  <!-- ===================== TESTIMONIALS ===================== -->
  <section id="testimonials" class="section-pad bg-light fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Client Reviews</span>
        <h2 class="section-title">What Our Clients Say</h2>
      </div>
      <div id="testimonialCarousel" class="carousel slide" data-bs-ride="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="row g-4 justify-content-center">
              <div class="col-md-6 col-lg-4">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-text">"AlumaTech has been supplying us window and door profiles for 6 years. Their consistency, dimensional precision, and on-time delivery are unmatched in the industry."</p>
                  <div class="testi-author">
                    <div class="testi-avatar">RK</div>
                    <div>
                      <div class="testi-name">Rajesh Kumar</div>
                      <div class="testi-company">Sunlife Fenestration Pvt. Ltd., Mumbai</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-text">"We needed a custom solar frame profile with very specific tolerances. AlumaTech's engineering team designed, tooled, and delivered first samples within 10 days. Exceptional service."</p>
                  <div class="testi-author">
                    <div class="testi-avatar">PS</div>
                    <div>
                      <div class="testi-name">Priya Sharma</div>
                      <div class="testi-company">GreenWatt Solar Systems, Ahmedabad</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                  <p class="testi-text">"Competitive pricing, ISO certified quality, and a professional team. AlumaTech is our preferred vendor for all heat sink and industrial profile requirements. Highly recommended."</p>
                  <div class="testi-author">
                    <div class="testi-avatar">AM</div>
                    <div>
                      <div class="testi-name">Anand Mehta</div>
                      <div class="testi-company">Pinnacle Electronics Ltd., Pune</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== CONTACT ===================== -->
  <section id="contact" class="section-pad bg-white fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Get In Touch</span>
        <h2 class="section-title">Request a Quote</h2>
        <p class="section-subtitle">Our team will respond within 24 hours</p>
      </div>
      <div class="row g-5">
        <div class="col-lg-6">
          <form id="contactForm" class="contact-form" novalidate>
            <div class="mb-4">
              <label class="form-label fw-600">Full Name *</label>
              <input type="text" class="form-control contact-input" id="fname" placeholder="Your full name" required>
              <div class="invalid-feedback">Please enter your name.</div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-600">Email Address *</label>
              <input type="email" class="form-control contact-input" id="femail" placeholder="your@email.com" required>
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-600">Phone Number *</label>
              <input type="tel" class="form-control contact-input" id="fphone" placeholder="+91 98765 43210" required>
              <div class="invalid-feedback">Please enter your phone number.</div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-600">Product / Requirement</label>
              <select class="form-select contact-input" id="fproduct">
                <option value="">Select product category</option>
                <option>Aluminium Window Profiles</option>
                <option>Industrial Profiles</option>
                <option>Solar Panel Frames</option>
                <option>Heat Sink Profiles</option>
                <option>Door &amp; Curtain Wall Profiles</option>
                <option>Custom Sections</option>
                <option>Other</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label fw-600">Message *</label>
              <textarea class="form-control contact-input" id="fmessage" rows="4" placeholder="Describe your requirement, quantity, and any specific dimensions..." required></textarea>
              <div class="invalid-feedback">Please enter your message.</div>
            </div>
            <button type="submit" class="btn btn-orange btn-lg w-100 submit-btn">
              <span class="submit-text">Send Enquiry <i class="bi bi-send-fill ms-2"></i></span>
              <span class="submit-spinner d-none"><i class="bi bi-arrow-repeat spin me-2"></i>Sending...</span>
            </button>
            <div id="formSuccess" class="alert alert-success mt-3 d-none">
              <i class="bi bi-check-circle-fill me-2"></i>Thank you! We will contact you within 24 hours.
            </div>
          </form>
        </div>
        <div class="col-lg-6">
          <div class="contact-info-block mb-4">
            <h5 class="fw-bold mb-4" style="color: var(--dark-navy);">ERAL Aluminium Industries Pvt. Ltd.</h5>
            <div class="contact-info-item">
              <i class="bi bi-geo-alt-fill text-orange"></i>
              <div>
                <strong>Registered Office:</strong><br>
                Plot No. 47, GIDC Industrial Estate,<br>
                Waghodia Road, Raipur – 390019,<br>
                Raipur Chhattisgarh, India
              </div>
            </div>
            <div class="contact-info-item">
              <i class="bi bi-telephone-fill text-orange"></i>
              <div>
                <strong>Phone:</strong><br>
                +91 265 2345678<br>
                +91 98765 43210 (Sales)
              </div>
            </div>
            <div class="contact-info-item">
              <i class="bi bi-envelope-fill text-orange"></i>
              <div>
                <strong>Email:</strong><br>
                eralaluminium@gmail.com<br>
                sales@alumatech.in
              </div>
            </div>
            <div class="contact-info-item">
              <i class="bi bi-clock-fill text-orange"></i>
              <div>
                <strong>Working Hours:</strong><br>
                Monday – Saturday: 9:00 AM – 6:00 PM<br>
                Sunday: Closed
              </div>
            </div>
          </div>
          <div class="map-wrapper rounded-3 overflow-hidden">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d235013.6516765457!2d72.74965649521774!3d22.308153531780616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395fc8ab91a3ddab%3A0xac39d3bfe1473fb8!2sVadodara%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1718000000000!5m2!1sen!2sin"
              width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush
