
@extends('frontend.layouts.app')

@section('title', 'About Us | ERAL Industries')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')


<!-- ===================== PAGE HERO BANNER ===================== -->
  <section class="page-banner">
    <div class="banner-overlay"></div>
    <div class="container banner-content text-center">
      <h1 class="banner-title">ERAL <span class="text-orange">Aluminium</span></h1>
      <p class="banner-sub">India's Most Trusted Aluminium Extrusion Manufacturer</p>
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item">
    <a href="{{ route('home') }}">Home</a>
</li>
          <li class="breadcrumb-item active text-orange">About Us</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ===================== WHO WE ARE ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="about-image-wrapper">
            <img src="{{ asset('images/about-factory.png') }}"
     alt="AlumaTech Factory"
     class="img-fluid rounded-2 about-img">
            <div class="about-experience-badge">
              <span class="exp-number">1+</span>
              <span class="exp-text">Years of<br>Excellence</span>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <span class="section-label">Who We Are</span>
          <h2 class="section-title">Engineering Excellence<br>Since 2026</h2>
          <p class="section-body mt-4">
            ERAL Aluminium Industries Pvt. Ltd. was established in 2026 with a single vision — to deliver precision aluminium extrusion profiles that meet international quality standards at competitive prices. From a humble 10,000 sq.ft. plant in Raipur, we have grown into one of India's most respected aluminium manufacturers.
          </p>
          <p class="section-body">
            Today, our 200,000 sq.ft. state-of-the-art manufacturing campus houses multiple extrusion presses ranging from 500T to 2500T capacity, complete surface treatment facilities, in-house die manufacturing, CNC machining, and a dedicated R&D center — all under one roof.
          </p>
          <div class="row g-3 mt-2">
            <div class="col-6">
              <div class="mini-stat-box">
                <div class="mini-stat-num">200,000</div>
                <div class="mini-stat-label">Sq.ft. Facility</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-stat-box">
                <div class="mini-stat-num">5000+</div>
                <div class="mini-stat-label">MT Annual Capacity</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-stat-box">
                <div class="mini-stat-num">100+</div>
                <div class="mini-stat-label">Global Clients</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-stat-box">
                <div class="mini-stat-num">25+</div>
                <div class="mini-stat-label">Export Countries</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== MISSION, VISION, VALUES ===================== -->
  <section class="section-pad bg-dark-navy fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label-light">Our Foundation</span>
        <h2 class="section-title text-white">Mission, Vision &amp; Values</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="mvv-card">
            <div class="mvv-icon"><i class="bi bi-bullseye"></i></div>
            <h4 class="mvv-title">Our Mission</h4>
            <p class="mvv-text">To manufacture and deliver precision aluminium extrusion profiles of the highest quality, enabling our clients to build better products through reliable supply, technical excellence, and competitive value.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mvv-card mvv-card--featured">
            <div class="mvv-icon"><i class="bi bi-eye-fill"></i></div>
            <h4 class="mvv-title">Our Vision</h4>
            <p class="mvv-text">To become the most preferred global partner for aluminium extrusion solutions — recognized for innovation, sustainability, and unmatched engineering precision across every industry we serve.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mvv-card">
            <div class="mvv-icon"><i class="bi bi-gem"></i></div>
            <h4 class="mvv-title">Our Values</h4>
            <ul class="mvv-list">
              <li><i class="bi bi-check2-circle text-orange"></i> Integrity in every interaction</li>
              <li><i class="bi bi-check2-circle text-orange"></i> Quality without compromise</li>
              <li><i class="bi bi-check2-circle text-orange"></i> Innovation &amp; continuous improvement</li>
              <li><i class="bi bi-check2-circle text-orange"></i> Customer-first approach</li>
              <li><i class="bi bi-check2-circle text-orange"></i> Sustainable manufacturing</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== OUR JOURNEY ===================== -->
  <section class="section-pad bg-light fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Our History</span>
        <h2 class="section-title">Our Journey Over<br>Two Decades</h2>
      </div>
      <div class="timeline">
        <div class="timeline-item timeline-left fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2021</div>
            <h5 class="timeline-title">Foundation</h5>
            <p class="timeline-text">ERAL Aluminium Industries founded in Raipur, Chhattisgarh with a 500T extrusion press and a team of 20 engineers. First orders delivered to local construction companies.</p>
          </div>
        </div>
        <div class="timeline-item timeline-right fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2022</div>
            <h5 class="timeline-title">ISO Certification</h5>
            <p class="timeline-text">Received ISO 9001:2008 certification. Expanded facility to 50,000 sq.ft. Added second extrusion press of 1000T capacity and launched powder coating plant.</p>
          </div>
        </div>
        <div class="timeline-item timeline-left fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2023</div>
            <h5 class="timeline-title">Export Launch</h5>
            <p class="timeline-text">Commenced exports to UAE and Kenya. Established in-house die manufacturing unit. Employee count grew to 200+. Launched anodizing line for architectural profiles.</p>
          </div>
        </div>
        <div class="timeline-item timeline-right fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2024</div>
            <h5 class="timeline-title">Capacity Expansion</h5>
            <p class="timeline-text">Installed 2500T heavy-duty extrusion press for industrial profiles. Entered solar panel frame market. Facility expanded to 150,000 sq.ft. Exports to 15 countries.</p>
          </div>
        </div>
        <div class="timeline-item timeline-left fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2025</div>
            <h5 class="timeline-title">Technology Upgrade</h5>
            <p class="timeline-text">Invested in German CNC machining centers and Italian surface treatment technology. Launched R&D center for custom profile development. ISO 9001:2015 re-certification.</p>
          </div>
        </div>
        <div class="timeline-item timeline-right fade-section">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2026</div>
            <h5 class="timeline-title">Today</h5>
            <p class="timeline-text">200,000 sq.ft. campus, 5000+ MT annual capacity, 100+ global clients, 25+ export countries, 500+ employees. ERAL Aluminium stands as one of India's top 10 aluminium extrusion companies.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== CERTIFICATIONS ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Quality Assurance</span>
        <h2 class="section-title">Certifications &amp; Compliance</h2>
        <p class="section-subtitle">Our quality systems are audited and certified by leading international bodies</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-sm-6 col-lg-3">
          <div class="cert-card">
            <div class="cert-icon"><i class="bi bi-patch-check-fill"></i></div>
            <h6 class="cert-title">ISO 9001:2015</h6>
            <p class="cert-desc">Quality Management System — Bureau Veritas Certified</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="cert-card">
            <div class="cert-icon"><i class="bi bi-shield-fill-check"></i></div>
            <h6 class="cert-title">BIS Certified</h6>
            <p class="cert-desc">Bureau of Indian Standards — IS 733 &amp; IS 1285 compliant</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="cert-card">
            <div class="cert-icon"><i class="bi bi-globe2"></i></div>
            <h6 class="cert-title">CE Marking</h6>
            <p class="cert-desc">European conformity for export profiles to EU markets</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="cert-card">
            <div class="cert-icon"><i class="bi bi-leaf-fill"></i></div>
            <h6 class="cert-title">Green Certified</h6>
            <p class="cert-desc">Eco-friendly manufacturing with recycled aluminium usage</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== LEADERSHIP TEAM ===================== -->
  <section class="section-pad bg-light fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">The People Behind ERAL Aluminium</span>
        <h2 class="section-title">Our Leadership Team</h2>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-sm-6 col-lg-3">
          <div class="team-card">
            <div class="team-avatar">VS</div>
            <h6 class="team-name">Vipin Shukla</h6>
            <div class="team-role">Chairman &amp; Founder</div>
            <p class="team-bio">Visionary founder with 10+ years in metals manufacturing. Built AlumaTech from a single press to a global enterprise.</p>
            <div class="team-social">
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="team-card">
            <div class="team-avatar">RS</div>
            <h6 class="team-name">Rohit Shah</h6>
            <div class="team-role">Managing Director</div>
            <p class="team-bio">IIT Bombay alumnus driving operational excellence, global sales strategy, and technology investments at AlumaTech.</p>
            <div class="team-social">
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="team-card">
            <div class="team-avatar">PP</div>
            <h6 class="team-name">Priya Patel</h6>
            <div class="team-role">Head of Quality</div>
            <p class="team-bio">15 years of quality systems experience. Spearheaded ISO certification and zero-defect manufacturing initiatives.</p>
            <div class="team-social">
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="team-card">
            <div class="team-avatar">VM</div>
            <h6 class="team-name">Vijay Mehta</h6>
            <div class="team-role">VP — Engineering</div>
            <p class="team-bio">Expert in die design and extrusion technology with 20+ years. Leads our in-house R&D and custom profile development team.</p>
            <div class="team-social">
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== CTA STRIP ===================== -->
  <section class="cta-strip fade-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h3 class="cta-title">Ready to Partner with ERAL Aluminium ?</h3>
          <p class="cta-sub">Talk to our engineering team today — get a custom quote within 24 hours.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="#"
   class="btn btn-orange btn-lg me-3"
   data-bs-toggle="modal"
   data-bs-target="#quoteModal">
    Get a Quote
    <i class="bi bi-arrow-right ms-2"></i>
</a>
          <a href="/index.html#products" class="btn btn-outline-white btn-lg">View Products</a>
        </div>
      </div>
    </div>
  </section>

  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush
