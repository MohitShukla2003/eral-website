
@extends('frontend.layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')

<!-- ===================== PAGE BANNER ===================== -->
  <section class="page-banner">
    <div class="banner-overlay"></div>
    <div class="container banner-content text-center">
      <h1 class="banner-title">Contact <span class="text-orange">Us</span></h1>
      <p class="banner-sub">Get a Quote or Send Us Your Requirement — We Respond Within 24 Hours</p>
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item">
          <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="breadcrumb-item active text-orange">Contact</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ===================== CONTACT INFO CARDS ===================== -->
  <section class="contact-info-strip fade-section">
    <div class="container">
      <div class="row g-4 justify-content-center">
        <div class="col-sm-6 col-lg-3">
          <div class="info-card">
            <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <h6 class="info-title">Visit Us</h6>
            <p class="info-text">Plot 47, GIDC Waghodia Rd,<br>Vadodara, Gujarat 390019<br>India</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card">
            <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
            <h6 class="info-title">Call Us</h6>
            <p class="info-text">
              <a href="tel:+912652345678">+91 265 2345678</a><br>
              <a href="tel:+919825012345">+91 98250 12345</a><br>
              <span class="info-sub">Mon–Sat: 9 AM – 6 PM</span>
            </p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card">
            <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
            <h6 class="info-title">Email Us</h6>
            <p class="info-text">
              <a href="mailto:info@alumatech.in">info@alumatech.in</a><br>
              <a href="mailto:sales@alumatech.in">sales@alumatech.in</a><br>
              <span class="info-sub">Response within 24 hrs</span>
            </p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card">
            <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
            <h6 class="info-title">Working Hours</h6>
            <p class="info-text">
              Monday – Saturday<br>
              9:00 AM – 6:00 PM<br>
              <span class="info-sub">Sunday: Closed</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== FORM + MAP ===================== -->
  <section class="section-pad bg-light fade-section">
    <div class="container">
      <div class="row g-5">

        <!-- FORM -->
        <div class="col-lg-7">
          <span class="section-label">Get In Touch</span>
          <h2 class="section-title mb-1">Send Us Your Requirement</h2>
          <p class="section-body mb-4">Fill the form below and our sales team will send you a detailed quotation within 24 business hours.</p>

          <form id="contactForm" class="contact-form" novalidate>
            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label">Full Name <span class="text-orange">*</span></label>
                <input type="text" class="form-control cf-input" id="cf_name" placeholder="Rajesh Kumar" required>
                <div class="invalid-feedback">Please enter your full name.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-orange">*</span></label>
                <input type="text" class="form-control cf-input" id="cf_company" placeholder="ABC Pvt. Ltd." required>
                <div class="invalid-feedback">Please enter your company name.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Phone Number <span class="text-orange">*</span></label>
                <input type="tel" class="form-control cf-input" id="cf_phone" placeholder="+91 98765 43210" required>
                <div class="invalid-feedback">Please enter a valid phone number.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email Address <span class="text-orange">*</span></label>
                <input type="email" class="form-control cf-input" id="cf_email" placeholder="rajesh@abcpvt.com" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">City / State</label>
                <input type="text" class="form-control cf-input" id="cf_city" placeholder="Mumbai, Maharashtra">
              </div>

              <div class="col-md-6">
                <label class="form-label">Service Required</label>
                <select class="form-select cf-input" id="cf_service">
                  <option value="" selected disabled>— Select Service —</option>
                  <option>Aluminium Extrusion</option>
                  <option>Powder Coating</option>
                  <option>Anodizing</option>
                  <option>CNC Machining</option>
                  <option>Die Manufacturing</option>
                  <option>Custom Design Support</option>
                  <option>Multiple Services</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label">Alloy / Profile Type</label>
                <input type="text" class="form-control cf-input" id="cf_alloy" placeholder="e.g. AA 6063-T6, Hollow Section, 50mm × 25mm">
              </div>

              <div class="col-md-6">
                <label class="form-label">Quantity Required</label>
                <input type="text" class="form-control cf-input" id="cf_qty" placeholder="e.g. 500 kg / 2000 pcs / per month">
              </div>

              <div class="col-md-6">
                <label class="form-label">Delivery Timeline</label>
                <select class="form-select cf-input" id="cf_timeline">
                  <option value="" selected disabled>— Select Timeline —</option>
                  <option>Urgent (within 7 days)</option>
                  <option>Within 15 days</option>
                  <option>Within 30 days</option>
                  <option>Flexible / Ongoing requirement</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label">Message / Requirement Details <span class="text-orange">*</span></label>
                <textarea class="form-control cf-input" id="cf_message" rows="5" placeholder="Describe your requirement in detail — dimensions, finish, quantity, drawing reference, etc." required></textarea>
                <div class="invalid-feedback">Please describe your requirement.</div>
              </div>

              <div class="col-12">
                <label class="form-label d-block">Attach Drawing / File <span class="badge bg-secondary ms-1" style="font-size:0.65rem;font-weight:500;">Optional</span></label>
                <div class="cf-file-wrap">
                  <label for="cf_file" class="cf-file-label">
                    <i class="bi bi-cloud-upload"></i>
                    <span id="cf_file_name">Click to attach DXF / DWG / PDF / JPG (max 10 MB)</span>
                  </label>
                  <input type="file" id="cf_file" class="d-none" accept=".dxf,.dwg,.pdf,.jpg,.jpeg,.png,.step,.stp">
                </div>
              </div>

              <div class="col-12 mt-2">
                <button type="submit" class="btn btn-orange btn-lg px-5" id="cf_submit">
                  <span id="cf_btn_text"><i class="bi bi-send-fill me-2"></i>Send Enquiry</span>
                  <span id="cf_btn_spin" class="d-none"><span class="spinner-border spinner-border-sm me-2"></span>Sending…</span>
                </button>
              </div>

            </div>
          </form>

          <!-- Success Message -->
          <div class="cf-success d-none" id="cf_success">
            <i class="bi bi-check-circle-fill"></i>
            <div>
              <h6 class="mb-1">Enquiry Sent Successfully!</h6>
              <p class="mb-0">Thank you! Our team will contact you within 24 business hours.</p>
            </div>
          </div>
        </div>

        <!-- SIDE INFO -->
        <div class="col-lg-5">
          <!-- Map -->
          <div class="contact-map-wrap mb-4">
            <iframe
              title="AlumaTech Industries Location"
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3691.0!2d73.24!3d22.30!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDE4JzAwLjAiTiA3M8KwMTQnMjQuMCJF!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
              allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>

          <!-- Quick Info -->
          <div class="quick-info-box">
            <h6 class="qi-title"><i class="bi bi-lightning-charge-fill text-orange me-2"></i>Quick Response Promise</h6>
            <ul class="qi-list">
              <li><i class="bi bi-check2-circle"></i> Quote delivered within 24 business hours</li>
              <li><i class="bi bi-check2-circle"></i> Dedicated sales engineer for your enquiry</li>
              <li><i class="bi bi-check2-circle"></i> Free DFM review for new profiles</li>
              <li><i class="bi bi-check2-circle"></i> NDA available on request</li>
            </ul>
          </div>

          <!-- WhatsApp CTA -->
          <a href="https://wa.me/919825012345?text=Hi%2C%20I%20have%20an%20enquiry%20about%20aluminium%20extrusion." class="whatsapp-cta" target="_blank">
            <i class="fab fa-whatsapp"></i>
            <div>
              <div class="wa-title">Chat on WhatsApp</div>
              <div class="wa-sub">+91 98250 12345 — Instant Response</div>
            </div>
            <i class="bi bi-arrow-right ms-auto"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== BRANCHES / OFFICES ===================== -->
  <section class="section-pad bg-dark-navy fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label-light">Our Network</span>
        <h2 class="section-title text-white">Office &amp; Factory Locations</h2>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="branch-card">
            <div class="branch-badge">Head Office &amp; Factory</div>
            <h6 class="branch-name"><i class="bi bi-building-fill text-orange me-2"></i>Vadodara, Gujarat</h6>
            <p class="branch-addr">Plot 47, GIDC Waghodia Rd,<br>Vadodara, Gujarat 390019</p>
            <div class="branch-contacts">
              <a href="tel:+912652345678"><i class="bi bi-telephone"></i> +91 265 2345678</a>
              <a href="mailto:info@alumatech.in"><i class="bi bi-envelope"></i> info@alumatech.in</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="branch-card">
            <div class="branch-badge secondary">Sales Office</div>
            <h6 class="branch-name"><i class="bi bi-building-fill text-orange me-2"></i>Mumbai, Maharashtra</h6>
            <p class="branch-addr">301, Trade Centre, BKC,<br>Mumbai, Maharashtra 400051</p>
            <div class="branch-contacts">
              <a href="tel:+912222345678"><i class="bi bi-telephone"></i> +91 22 2234 5678</a>
              <a href="mailto:mumbai@alumatech.in"><i class="bi bi-envelope"></i> mumbai@alumatech.in</a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="branch-card">
            <div class="branch-badge secondary">Sales Office</div>
            <h6 class="branch-name"><i class="bi bi-building-fill text-orange me-2"></i>Delhi NCR</h6>
            <p class="branch-addr">512, Okhla Industrial Estate,<br>New Delhi 110020</p>
            <div class="branch-contacts">
              <a href="tel:+911123456789"><i class="bi bi-telephone"></i> +91 11 2345 6789</a>
              <a href="mailto:delhi@alumatech.in"><i class="bi bi-envelope"></i> delhi@alumatech.in</a>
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
