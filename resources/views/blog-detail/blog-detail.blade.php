@extends('frontend.layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')



<!-- ===================== PAGE HERO / BREADCRUMB ===================== -->
  <section class="blog-page-hero">
    <div class="blog-hero-overlay"></div>
    <div class="blog-hero-pattern"></div>
    <div class="container blog-hero-content">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb blog-breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item"><a href="blog.html">Blog</a></li>
          <li class="breadcrumb-item active">Blog Details</li>
        </ol>
      </nav>
      <div class="blog-hero-meta mb-3">
        <span class="blog-category-badge">Aluminium Extrusion</span>
        <span class="blog-date-badge"><i class="bi bi-calendar3 me-1"></i> June 15, 2025</span>
        <span class="blog-read-badge"><i class="bi bi-clock me-1"></i> 7 Min Read</span>
      </div>
      <h1 class="blog-page-title">
        Understanding the Aluminium Extrusion Process:<br>
        <span class="text-orange">From Billet to Finished Profile</span>
      </h1>
      <div class="blog-author-row mt-4">
        <div class="blog-author-avatar">AT</div>
        <div>
          <div class="blog-author-name">AlumaTech Engineering Team</div>
          <div class="blog-author-role">Manufacturing &amp; R&D Division</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== BLOG CONTENT + SIDEBAR ===================== -->
  <section class="section-pad bg-white">
    <div class="container">
      <div class="row g-5">

        <!-- ── Main Article ── -->
        <div class="col-lg-8">

          <!-- Featured Image -->
          <div class="blog-featured-img-wrap mb-5">
            <img src="public/images/blog-featured.png" alt="Aluminium Extrusion Process" class="blog-featured-img" onerror="this.style.background='linear-gradient(135deg,#0B1B3F 0%,#162B60 100%)';this.style.display='block';this.alt=''">
            <div class="blog-featured-caption">
              <i class="bi bi-image me-2"></i>High-capacity extrusion press at AlumaTech's Vadodara facility
            </div>
          </div>

          <!-- Article Body -->
          <article class="blog-article">

            <p class="blog-lead">
              Aluminium extrusion is one of the most versatile manufacturing processes in the metal industry. It allows manufacturers to create complex cross-sectional profiles with excellent strength-to-weight ratios — making it indispensable across construction, solar, automotive, electronics, and aerospace sectors.
            </p>

            <h2 class="blog-h2">What is Aluminium Extrusion?</h2>
            <p>
              Aluminium extrusion is a process by which aluminium alloy material is forced through a die with a specific cross-sectional profile. A powerful ram pushes the aluminium billet through the die, and the resultant extrudate emerges in the shape of the die's opening. The process can be likened to squeezing toothpaste from a tube — only under immense pressure and at precise temperatures.
            </p>
            <p>
              At AlumaTech Industries, our extrusion presses range from 500 tonnes to 2500 tonnes of pressing force, enabling us to manufacture profiles ranging from delicate architectural sections to heavy-duty structural and industrial components.
            </p>

            <!-- Info Box -->
            <div class="blog-infobox mb-4">
              <div class="blog-infobox-icon"><i class="bi bi-info-circle-fill"></i></div>
              <div>
                <strong>Did You Know?</strong> Aluminium is the most extrudable metal available. Its relatively low melting point (~660°C) and excellent flow characteristics make it ideal for producing complex profiles at high production speeds with tight tolerances.
              </div>
            </div>

            <h2 class="blog-h2">Step-by-Step: The Extrusion Process</h2>

            <!-- Process Steps -->
            <div class="blog-process-steps mb-4">

              <div class="blog-step">
                <div class="blog-step-num">01</div>
                <div class="blog-step-body">
                  <h5>Billet Preparation & Heating</h5>
                  <p>Cylindrical aluminium billets (typically 6000 or 6063 series alloys) are cut to length and pre-heated in a gas or induction furnace to between 400°C and 500°C. This softens the metal sufficiently for extrusion without melting it, ensuring a smooth, consistent flow through the die.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">02</div>
                <div class="blog-step-body">
                  <h5>Die Preparation</h5>
                  <p>The extrusion die — a precision-machined steel disc with the negative profile of the desired shape — is pre-heated to approximately 450°C to prevent thermal shock and ensure even material flow. At AlumaTech, all dies are manufactured in-house using advanced CNC machining centers, giving us complete control over dimensional accuracy.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">03</div>
                <div class="blog-step-body">
                  <h5>Extrusion (Pressing)</h5>
                  <p>The heated billet is placed in the press container. A hydraulic ram applies enormous pressure, forcing the softened aluminium to flow through the die opening. The resulting extrudate emerges continuously in the exact cross-sectional shape of the die — whether it is a simple angle, a complex hollow window section, or an intricate heat sink profile.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">04</div>
                <div class="blog-step-body">
                  <h5>Cooling & Quenching</h5>
                  <p>As the profile exits the die, it travels along a run-out table and is cooled — either by air or water quenching — to lock in the mechanical properties. Proper quenching is critical for achieving the required temper (e.g., T5 or T6) in the final product.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">05</div>
                <div class="blog-step-body">
                  <h5>Stretching & Straightening</h5>
                  <p>After cooling, profiles may have slight curvature or twist. A mechanical stretcher grips both ends of the profile and applies controlled tension to straighten it to within tight tolerances — typically ±0.5mm per meter.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">06</div>
                <div class="blog-step-body">
                  <h5>Cutting to Length</h5>
                  <p>The straightened profiles are cut to customer-specified lengths using precision cold saws. Standard lengths are typically 6 meters, but custom lengths are supplied based on project requirements.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">07</div>
                <div class="blog-step-body">
                  <h5>Aging / Heat Treatment</h5>
                  <p>To achieve required mechanical strength (yield strength, tensile strength, hardness), profiles undergo artificial aging in large ovens at 175–200°C for 4–8 hours. This precipitation hardening process is critical for structural and industrial applications.</p>
                </div>
              </div>

              <div class="blog-step">
                <div class="blog-step-num">08</div>
                <div class="blog-step-body">
                  <h5>Surface Finishing</h5>
                  <p>Finished profiles can be supplied as-extruded (mill finish), or processed through additional finishing lines for powder coating (200+ RAL colors) or anodizing (architectural or industrial grade) depending on the application requirements.</p>
                </div>
              </div>

            </div>

            <h2 class="blog-h2">Alloy Selection: Why It Matters</h2>
            <p>
              The choice of aluminium alloy significantly impacts the mechanical properties, surface quality, and extrudability of the final profile. The most commonly used alloys in architectural and industrial extrusion are:
            </p>

            <!-- Table -->
            <div class="table-responsive blog-table-wrap mb-4">
              <table class="table blog-table">
                <thead>
                  <tr>
                    <th>Alloy</th>
                    <th>Series</th>
                    <th>Key Properties</th>
                    <th>Applications</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>6063</strong></td>
                    <td>6000</td>
                    <td>Excellent surface finish, good extrudability</td>
                    <td>Window/door frames, architectural sections</td>
                  </tr>
                  <tr>
                    <td><strong>6061</strong></td>
                    <td>6000</td>
                    <td>High strength, good machinability</td>
                    <td>Structural, industrial, aerospace</td>
                  </tr>
                  <tr>
                    <td><strong>6082</strong></td>
                    <td>6000</td>
                    <td>Highest strength in 6xxx series</td>
                    <td>Heavy structural, transport, bridges</td>
                  </tr>
                  <tr>
                    <td><strong>6005A</strong></td>
                    <td>6000</td>
                    <td>Good weldability, corrosion resistance</td>
                    <td>Solar frames, railings, bus body sections</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <h2 class="blog-h2">Quality Control at AlumaTech</h2>
            <p>
              Every batch produced at AlumaTech undergoes a rigorous multi-stage quality inspection process to ensure zero-defect delivery to our clients:
            </p>

            <!-- QC List -->
            <ul class="blog-checklist">
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Spectrometric Analysis</strong> — Alloy composition verified before every press run</li>
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Dimensional Inspection</strong> — Profile cross-sections measured using CMM and digital gauges</li>
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Mechanical Testing</strong> — Tensile, yield strength, and hardness tests on sample coupons</li>
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Surface Inspection</strong> — Visual and instrumental surface quality checks</li>
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Coating Thickness</strong> — Powder coat and anodize thickness measured per ISO standards</li>
              <li><i class="bi bi-check-circle-fill text-orange"></i> <strong>Salt Spray Testing</strong> — Corrosion resistance verification for coated profiles</li>
            </ul>

            <!-- Pull Quote -->
            <blockquote class="blog-pullquote">
              "Precision is not a step in our process — it is embedded in every step. From billet selection to final dispatch, we maintain dimensional accuracy to ±0.05mm on critical profiles."
              <cite>— AlumaTech Quality Assurance Team</cite>
            </blockquote>

            <h2 class="blog-h2">Applications Across Industries</h2>
            <p>
              The versatility of the aluminium extrusion process enables AlumaTech to serve clients across a wide spectrum of industries with highly customized solutions:
            </p>
            <div class="row g-3 blog-industry-grid mb-4">
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-building"></i>
                  <span>Construction &amp; Architecture</span>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-sun"></i>
                  <span>Solar Energy</span>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-car-front"></i>
                  <span>Automotive &amp; Transport</span>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-cpu"></i>
                  <span>Electronics &amp; Electrical</span>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-airplane"></i>
                  <span>Aerospace</span>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="blog-industry-card">
                  <i class="bi bi-tools"></i>
                  <span>Industrial Machinery</span>
                </div>
              </div>
            </div>

            <h2 class="blog-h2">Conclusion</h2>
            <p>
              Aluminium extrusion remains one of the most efficient and flexible manufacturing processes available today. With advances in die technology, alloy formulations, and surface treatment capabilities, the range of achievable profiles and applications continues to expand year after year.
            </p>
            <p>
              At AlumaTech Industries, we combine 20+ years of extrusion expertise with state-of-the-art German and Italian machinery to deliver precision profiles that meet the most demanding specifications — on time and at competitive cost.
            </p>
            <p>
              Whether you need standard architectural sections, custom industrial profiles, or specialized solar frame systems, our team is ready to support your requirement from design to delivery.
            </p>

            <!-- CTA Banner -->
            <div class="blog-cta-banner mt-5">
              <div>
                <h4>Ready to Discuss Your Aluminium Profile Requirement?</h4>
                <p>Our engineering team will respond within 24 hours with a tailored solution.</p>
              </div>
              <a href="#" class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#quoteModal">
                Get a Quote <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>

            <!-- Tags -->
            <div class="blog-tags mt-4">
              <span class="blog-tag-label">Tags:</span>
              <a href="#" class="blog-tag">Aluminium Extrusion</a>
              <a href="#" class="blog-tag">Manufacturing Process</a>
              <a href="#" class="blog-tag">Aluminium Profiles</a>
              <a href="#" class="blog-tag">Quality Control</a>
              <a href="#" class="blog-tag">Gujarat</a>
            </div>

            <!-- Share -->
            <div class="blog-share mt-4">
              <span class="blog-share-label">Share this article:</span>
              <div class="blog-share-icons">
                <a href="#" class="blog-share-btn linkedin" title="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="blog-share-btn facebook" title="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="blog-share-btn twitter" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" class="blog-share-btn whatsapp" title="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
              </div>
            </div>

          </article>

          <!-- ── Related Posts ── -->
          <div class="blog-related mt-5 pt-4">
            <h4 class="blog-related-title">Related Articles</h4>
            <div class="row g-4">
              <div class="col-md-6">
                <a href="#" class="blog-related-card">
                  <div class="blog-related-img-wrap">
                    <img src="public/images/related-1.png" alt="Powder Coating" onerror="this.style.background='#162B60';this.style.display='block'">
                    <span class="blog-related-cat">Surface Treatment</span>
                  </div>
                  <div class="blog-related-body">
                    <h6>Powder Coating vs Anodizing: Which Finish is Right for You?</h6>
                    <span class="blog-related-date"><i class="bi bi-calendar3 me-1"></i> May 28, 2025</span>
                  </div>
                </a>
              </div>
              <div class="col-md-6">
                <a href="#" class="blog-related-card">
                  <div class="blog-related-img-wrap">
                    <img src="public/images/related-2.png" alt="Solar Frames" onerror="this.style.background='#162B60';this.style.display='block'">
                    <span class="blog-related-cat">Solar Energy</span>
                  </div>
                  <div class="blog-related-body">
                    <h6>Why Aluminium is the Preferred Choice for Solar Panel Frames in India</h6>
                    <span class="blog-related-date"><i class="bi bi-calendar3 me-1"></i> April 10, 2025</span>
                  </div>
                </a>
              </div>
            </div>
          </div>

        </div>

        <!-- ── Sidebar ── -->
        <div class="col-lg-4">
          <div class="blog-sidebar">

            <!-- Search -->
            <div class="sidebar-widget">
              <h5 class="sidebar-widget-title">Search</h5>
              <div class="sidebar-search-wrap">
                <input type="text" class="form-control sidebar-search-input" placeholder="Search articles...">
                <button class="sidebar-search-btn"><i class="bi bi-search"></i></button>
              </div>
            </div>

            <!-- Categories -->
            <div class="sidebar-widget">
              <h5 class="sidebar-widget-title">Categories</h5>
              <ul class="sidebar-cat-list">
                <li><a href="#"><i class="bi bi-chevron-right"></i> Aluminium Extrusion <span>12</span></a></li>
                <li><a href="#"><i class="bi bi-chevron-right"></i> Surface Treatment <span>8</span></a></li>
                <li><a href="#"><i class="bi bi-chevron-right"></i> Solar Energy <span>6</span></a></li>
                <li><a href="#"><i class="bi bi-chevron-right"></i> Industrial Applications <span>9</span></a></li>
                <li><a href="#"><i class="bi bi-chevron-right"></i> Quality & Standards <span>5</span></a></li>
                <li><a href="#"><i class="bi bi-chevron-right"></i> Company News <span>7</span></a></li>
              </ul>
            </div>

            <!-- Recent Posts -->
            <div class="sidebar-widget">
              <h5 class="sidebar-widget-title">Recent Posts</h5>
              <ul class="sidebar-recent-list">
                <li>
                  <div class="sidebar-recent-img">
                    <img src="public/images/recent-1.png" alt="" onerror="this.style.background='#0B1B3F';this.style.display='block'">
                  </div>
                  <div class="sidebar-recent-body">
                    <a href="#">How Die Design Affects Extrusion Quality</a>
                    <span><i class="bi bi-calendar3 me-1"></i> June 5, 2025</span>
                  </div>
                </li>
                <li>
                  <div class="sidebar-recent-img">
                    <img src="public/images/recent-2.png" alt="" onerror="this.style.background='#0B1B3F';this.style.display='block'">
                  </div>
                  <div class="sidebar-recent-body">
                    <a href="#">6061 vs 6063 Aluminium: Key Differences Explained</a>
                    <span><i class="bi bi-calendar3 me-1"></i> May 18, 2025</span>
                  </div>
                </li>
                <li>
                  <div class="sidebar-recent-img">
                    <img src="public/images/recent-3.png" alt="" onerror="this.style.background='#0B1B3F';this.style.display='block'">
                  </div>
                  <div class="sidebar-recent-body">
                    <a href="#">AlumaTech Achieves ISO 9001:2015 Recertification</a>
                    <span><i class="bi bi-calendar3 me-1"></i> April 30, 2025</span>
                  </div>
                </li>
              </ul>
            </div>

            <!-- Quick Enquiry -->
            <div class="sidebar-widget sidebar-enquiry-widget">
              <h5 class="sidebar-enquiry-title">Quick Enquiry</h5>
              <p>Need a custom aluminium profile? Get a quote in 24 hours.</p>
              <form>
                <div class="mb-3">
                  <input type="text" class="form-control sidebar-form-input" placeholder="Your Name">
                </div>
                <div class="mb-3">
                  <input type="tel" class="form-control sidebar-form-input" placeholder="Phone Number">
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control sidebar-form-input" placeholder="Product Requirement">
                </div>
                <button type="button" class="btn btn-orange w-100">Send Enquiry</button>
              </form>
            </div>

            <!-- Tags -->
            <div class="sidebar-widget">
              <h5 class="sidebar-widget-title">Popular Tags</h5>
              <div class="sidebar-tag-cloud">
                <a href="#" class="sidebar-tag">Extrusion</a>
                <a href="#" class="sidebar-tag">Aluminium</a>
                <a href="#" class="sidebar-tag">Solar Frames</a>
                <a href="#" class="sidebar-tag">Heat Sink</a>
                <a href="#" class="sidebar-tag">Anodizing</a>
                <a href="#" class="sidebar-tag">Powder Coating</a>
                <a href="#" class="sidebar-tag">CNC Machining</a>
                <a href="#" class="sidebar-tag">6063 Alloy</a>
                <a href="#" class="sidebar-tag">Industrial</a>
                <a href="#" class="sidebar-tag">Gujarat</a>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush