
@extends('frontend.layouts.app')

@section('title', 'Products | ERAL Industries')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')


<!-- ===================== PAGE BANNER ===================== -->
  <section class="page-banner">
    <div class="banner-overlay"></div>
    <div class="container banner-content text-center">
      <h1 class="banner-title">Our <span class="text-orange">Products</span></h1>
      <p class="banner-sub">Precision-Engineered Aluminium Profiles for Every Industry</p>
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item">
          <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="breadcrumb-item active text-orange">Products</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ===================== FILTER TABS ===================== -->
  <section class="filter-section">
    <div class="container">
      <div class="filter-tabs">
        <button class="filter-btn active" data-filter="all">All Products</button>
        <button class="filter-btn" data-filter="architectural">Architectural</button>
        <button class="filter-btn" data-filter="industrial">Industrial</button>
        <button class="filter-btn" data-filter="solar">Solar &amp; Energy</button>
        <button class="filter-btn" data-filter="custom">Custom</button>
      </div>
    </div>
  </section>

  <!-- ===================== PRODUCTS GRID ===================== -->
  <section class="section-pad bg-light">
    <div class="container">

      <!-- Architectural -->
      <div class="prod-category-header fade-section" id="architectural">
        <span class="category-line"></span>
        <span class="category-label">Architectural Series</span>
        <span class="category-line"></span>
      </div>
      <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-4 prod-item" data-cat="architectural">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-1.png" alt="Aluminium Window Profiles" class="prod-img">
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <a href="#prod-modal-1" class="prod-action-btn" data-bs-toggle="modal"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag">Architectural</span>
                <span class="prod-code">AT-W-1001</span>
              </div>
              <h5 class="prod-title">Aluminium Window Profiles</h5>
              <p class="prod-desc">High-precision sliding, casement and fixed window frame sections engineered for superior weather resistance, dimensional accuracy, and easy fabrication.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6063 T5 / T6</li>
                <li><i class="bi bi-check2"></i> Surface: Powder Coat / Anodized</li>
                <li><i class="bi bi-check2"></i> Wall Thickness: 1.2mm – 3.0mm</li>
                <li><i class="bi bi-check2"></i> Custom lengths available</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="{{ route('products-detail') }}" class="btn btn-outline-prod btn-sm">
    View Details
</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 prod-item" data-cat="architectural">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-2.png" alt="Door & Curtain Wall Profiles" class="prod-img">
              <div class="prod-actions">
                <a href="#prod-modal-2" class="prod-action-btn" data-bs-toggle="modal"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag">Architectural</span>
                <span class="prod-code">AT-D-1002</span>
              </div>
              <h5 class="prod-title">Door &amp; Curtain Wall Profiles</h5>
              <p class="prod-desc">Architectural aluminium sections for swing doors, sliding doors, and modern glass curtain wall systems for commercial and residential buildings.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6061 / 6063 T6</li>
                <li><i class="bi bi-check2"></i> Finish: Mill / Anodized / PVDF</li>
                <li><i class="bi bi-check2"></i> Wind Load Compliant</li>
                <li><i class="bi bi-check2"></i> Thermal break options</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 prod-item" data-cat="architectural">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-3.png" alt="Partition & Railing Profiles" class="prod-img">
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag">Architectural</span>
                <span class="prod-code">AT-P-1003</span>
              </div>
              <h5 class="prod-title">Partition &amp; Railing Profiles</h5>
              <p class="prod-desc">Modular aluminium partition frame sections and handrail profiles for offices, malls, balconies, and staircases with clean modern aesthetics.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6063 T5</li>
                <li><i class="bi bi-check2"></i> Surface: Anodized / Powder Coat</li>
                <li><i class="bi bi-check2"></i> Standard &amp; custom sections</li>
                <li><i class="bi bi-check2"></i> Corrosion resistant</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Industrial -->
      <div class="prod-category-header fade-section" id="industrial">
        <span class="category-line"></span>
        <span class="category-label">Industrial Series</span>
        <span class="category-line"></span>
      </div>
      <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-4 prod-item" data-cat="industrial">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-4.png" alt="Industrial Aluminium Profiles" class="prod-img">
              <span class="prod-badge prod-badge--new">New</span>
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--industrial">Industrial</span>
                <span class="prod-code">AT-I-2001</span>
              </div>
              <h5 class="prod-title">Industrial Structural Profiles</h5>
              <p class="prod-desc">Heavy-duty structural and functional profiles for machinery frames, conveyor systems, automation equipment, and modular workstations.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6061 T6 / 7075</li>
                <li><i class="bi bi-check2"></i> T-slot &amp; V-slot sections</li>
                <li><i class="bi bi-check2"></i> Load-bearing certified</li>
                <li><i class="bi bi-check2"></i> Mill finish standard</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 prod-item" data-cat="industrial">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-5.png" alt="Heat Sink Profiles" class="prod-img">
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--industrial">Industrial</span>
                <span class="prod-code">AT-H-2002</span>
              </div>
              <h5 class="prod-title">Heat Sink Profiles</h5>
              <p class="prod-desc">Thermally efficient extruded aluminium heat dissipation profiles for LED lighting, power electronics, inverters, and industrial control panels.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6063 T5 (high conductivity)</li>
                <li><i class="bi bi-check2"></i> Thermal conductivity: 160–200 W/mK</li>
                <li><i class="bi bi-check2"></i> CNC machined to drawing</li>
                <li><i class="bi bi-check2"></i> Anodized black available</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 prod-item" data-cat="industrial">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-6.png" alt="Electrical Enclosure Profiles" class="prod-img">
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--industrial">Industrial</span>
                <span class="prod-code">AT-E-2003</span>
              </div>
              <h5 class="prod-title">Electrical Enclosure Profiles</h5>
              <p class="prod-desc">Precision extruded profiles for electrical panel boxes, junction enclosures, battery housings, and control cabinet frames.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6063 / 6061</li>
                <li><i class="bi bi-check2"></i> IP65 design compatible</li>
                <li><i class="bi bi-check2"></i> EMI shielding grade available</li>
                <li><i class="bi bi-check2"></i> Complex multi-cavity dies</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Solar & Energy -->
      <div class="prod-category-header fade-section" id="solar">
        <span class="category-line"></span>
        <span class="category-label">Solar &amp; Energy Series</span>
        <span class="category-line"></span>
      </div>
      <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-4 prod-item" data-cat="solar">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-3.png" alt="Solar Panel Frames" class="prod-img">
              <span class="prod-badge prod-badge--solar">Solar</span>
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--solar">Solar</span>
                <span class="prod-code">AT-S-3001</span>
              </div>
              <h5 class="prod-title">Solar Panel Frame Profiles</h5>
              <p class="prod-desc">Lightweight anodized aluminium frames optimized for rooftop and ground-mount solar panel assemblies. Complies with IEC 61215 standard.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6063 T5</li>
                <li><i class="bi bi-check2"></i> Anodized 15–20 micron</li>
                <li><i class="bi bi-check2"></i> 25+ year outdoor durability</li>
                <li><i class="bi bi-check2"></i> 60W / 72W / 96W cell sizes</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 prod-item" data-cat="solar">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-5.png" alt="Solar Mounting Rails" class="prod-img">
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--solar">Solar</span>
                <span class="prod-code">AT-S-3002</span>
              </div>
              <h5 class="prod-title">Solar Mounting Rails &amp; Channels</h5>
              <p class="prod-desc">Structural mounting rails, C-channels, and Z-brackets for solar panel racking systems on rooftops, carports, and open ground fields.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Alloy: AA 6005A T5 / T61</li>
                <li><i class="bi bi-check2"></i> Length up to 6500mm</li>
                <li><i class="bi bi-check2"></i> High wind-load strength</li>
                <li><i class="bi bi-check2"></i> Mill &amp; anodized finish</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Custom -->
      <div class="prod-category-header fade-section" id="custom">
        <span class="category-line"></span>
        <span class="category-label">Custom Solutions</span>
        <span class="category-line"></span>
      </div>
      <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-4 prod-item" data-cat="custom">
          <div class="prod-card">
            <div class="prod-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-1.png" alt="Custom Aluminium Sections" class="prod-img">
              <span class="prod-badge prod-badge--custom">Custom</span>
              <div class="prod-actions">
                <a href="#" class="prod-action-btn"><i class="bi bi-eye-fill"></i></a>
                <a href="/index.html#contact" class="prod-action-btn"><i class="bi bi-chat-dots-fill"></i></a>
              </div>
            </div>
            <div class="prod-body">
              <div class="prod-meta">
                <span class="prod-cat-tag prod-cat-tag--custom">Custom</span>
                <span class="prod-code">AT-C-4001</span>
              </div>
              <h5 class="prod-title">Custom Bespoke Sections</h5>
              <p class="prod-desc">Profiles manufactured to your exact drawings and specifications. Our engineering team assists from design optimization to first article approval.</p>
              <ul class="prod-specs">
                <li><i class="bi bi-check2"></i> Any alloy on request</li>
                <li><i class="bi bi-check2"></i> Die design in-house</li>
                <li><i class="bi bi-check2"></i> Sample in 10–15 working days</li>
                <li><i class="bi bi-check2"></i> Min. order: 500 kg</li>
              </ul>
              <div class="prod-footer">
                <a href="/index.html#contact" class="btn btn-orange btn-sm">Request Quote</a>
                <a href="products-detail.html" class="btn btn-outline-prod btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-8 prod-item" data-cat="custom">
          <div class="prod-cta-banner">
            <div class="prod-cta-content">
              <div class="prod-cta-icon"><i class="bi bi-rulers"></i></div>
              <h4 class="prod-cta-title">Have a Custom Profile Requirement?</h4>
              <p class="prod-cta-text">Send us your drawing or describe your requirement. Our engineering team will review, optimize, and quote within 24 hours.</p>
              <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="/index.html#contact" class="btn btn-orange">Send Your Drawing <i class="bi bi-arrow-right ms-2"></i></a>
                <a href="tel:+912652345678" class="btn btn-outline-white">Call Us Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Alloy Reference Table -->
      <div class="fade-section mt-4">
        <div class="alloy-table-wrap">
          <h5 class="alloy-table-title"><i class="bi bi-table me-2 text-orange"></i>Aluminium Alloy Reference Guide</h5>
          <div class="table-responsive">
            <table class="table alloy-table">
              <thead>
                <tr>
                  <th>Alloy Grade</th>
                  <th>Temper</th>
                  <th>Key Properties</th>
                  <th>Common Applications</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><strong>AA 6063</strong></td>
                  <td>T5 / T6</td>
                  <td>Excellent surface finish, moderate strength</td>
                  <td>Window, door, architectural profiles</td>
                </tr>
                <tr>
                  <td><strong>AA 6061</strong></td>
                  <td>T6</td>
                  <td>High strength, good machinability</td>
                  <td>Structural, industrial, marine</td>
                </tr>
                <tr>
                  <td><strong>AA 6005A</strong></td>
                  <td>T5 / T61</td>
                  <td>Superior strength vs 6063</td>
                  <td>Solar racking, transport, load-bearing</td>
                </tr>
                <tr>
                  <td><strong>AA 7075</strong></td>
                  <td>T6</td>
                  <td>Aerospace-grade high strength</td>
                  <td>Defence, aerospace, high-stress parts</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ===================== CTA STRIP ===================== -->
  <section class="prod-bottom-cta fade-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h3 class="cta-title">Can't find what you're looking for?</h3>
          <p class="cta-sub">We manufacture 2000+ profile types. Contact our sales team with your requirement — we'll find or make the right solution.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="/index.html#contact" class="btn btn-orange btn-lg me-2">Get a Quote <i class="bi bi-arrow-right ms-2"></i></a>
          <a href="services.html" class="btn btn-outline-white btn-lg">Our Services</a>
        </div>
      </div>
    </div>
  </section>


  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush