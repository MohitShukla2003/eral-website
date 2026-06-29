@extends('frontend.layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')



<!-- ===================== PAGE BANNER ===================== -->
  <section class="page-banner">
    <div class="banner-overlay"></div>
    <div class="container banner-content text-center">
      <h1 class="banner-title">Product <span class="text-orange">Details</span></h1>
      <p class="banner-sub">Technical Specifications &amp; Complete Product Information</p>
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item">
          <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="breadcrumb-item"><a href="products.html">Products</a></li>
          <li class="breadcrumb-item active text-orange">Architectural Window Section</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ===================== PRODUCT MAIN SECTION ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="row g-5">

        <!-- LEFT — Image Gallery -->
        <div class="col-lg-6">
          <div class="pd-gallery">
            <div class="pd-main-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-1.png" alt="Architectural Window Section" class="pd-main-img" id="pdMainImg">
              <div class="pd-badges">
                <span class="pd-badge bestseller">Bestseller</span>
                <span class="pd-badge instock"><i class="bi bi-circle-fill"></i> In Stock</span>
              </div>
            </div>
            <div class="pd-thumbs">
              <div class="pd-thumb active" data-img="/product-1.png">
                <img src="C:\Users\Mohit\Downloads\product-1.png" alt="View 1">
              </div>
              <div class="pd-thumb" data-img="/product-2.png">
                <img src="C:\Users\Mohit\Downloads\product-2.png" alt="View 2">
              </div>
              <div class="pd-thumb" data-img="/product-3.png">
                <img src="C:\Users\Mohit\Downloads\product-3.png" alt="View 3">
              </div>
              <div class="pd-thumb" data-img="/product-4.png">
                <img src="C:\Users\Mohit\Downloads\product-4.png" alt="View 4">
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT — Product Info -->
        <div class="col-lg-6">
          <div class="pd-info">

            <!-- Category & Code -->
            <div class="pd-meta">
              <span class="pd-category">Architectural Series</span>
              <span class="pd-code">Product Code: <strong>AT-AWS-6063-T6</strong></span>
            </div>

            <!-- Title -->
            <h1 class="pd-title">Architectural Window Section</h1>

            <!-- Rating -->
            <div class="pd-rating">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half-fill"></i>
              <span class="pd-rating-text">4.8 / 5 — Based on 120+ orders</span>
            </div>

            <!-- Short Description -->
            <p class="pd-short-desc mt-3">
              Premium T-slot architectural window section engineered for high-rise facades, curtain wall systems, and sliding window assemblies. Manufactured from AA 6063-T6 alloy with tight dimensional tolerances and available in anodized or powder-coated finish.
            </p>

            <!-- Key Specs Quick View -->
            <div class="pd-quick-specs mt-4">
              <div class="qs-item">
                <span class="qs-label">Alloy</span>
                <span class="qs-val">AA 6063-T6</span>
              </div>
              <div class="qs-item">
                <span class="qs-label">Weight</span>
                <span class="qs-val">1.42 kg/m</span>
              </div>
              <div class="qs-item">
                <span class="qs-label">Length</span>
                <span class="qs-val">Up to 6.5 m</span>
              </div>
              <div class="qs-item">
                <span class="qs-label">Min. Order</span>
                <span class="qs-val">500 kg</span>
              </div>
            </div>

            <!-- Finish Options -->
            <div class="pd-finish-wrap mt-4">
              <p class="pd-finish-label">Available Finishes:</p>
              <div class="pd-finish-options">
                <div class="finish-opt active" data-finish="Mill Finish">
                  <span class="finish-swatch natural"></span> Mill Finish
                </div>
                <div class="finish-opt" data-finish="Powder Coat">
                  <span class="finish-swatch powder"></span> Powder Coat
                </div>
                <div class="finish-opt" data-finish="Anodized Silver">
                  <span class="finish-swatch anodized"></span> Anodized
                </div>
                <div class="finish-opt" data-finish="Wood Grain">
                  <span class="finish-swatch wood"></span> Wood Grain
                </div>
              </div>
              <p class="finish-selected-label mt-2">Selected: <strong id="selectedFinish">Mill Finish</strong></p>
            </div>

            <!-- CTA Buttons -->
            <div class="pd-cta mt-4">
              <a href="/contact.html" class="btn btn-orange btn-lg me-2">
                <i class="bi bi-envelope-fill me-2"></i>Request a Quote
              </a>
              <a href="#" class="btn btn-outline-dark btn-lg" id="pdDownloadBtn">
                <i class="bi bi-download me-2"></i>Download Datasheet
              </a>
            </div>

            <!-- Assurance Strip -->
            <div class="pd-assurance mt-4">
              <div class="pa-item"><i class="bi bi-patch-check-fill"></i> ISO Certified</div>
              <div class="pa-item"><i class="bi bi-truck"></i> PAN India Delivery</div>
              <div class="pa-item"><i class="bi bi-clock"></i> 24hr Quote</div>
              <div class="pa-item"><i class="bi bi-shield-check"></i> Quality Guarantee</div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== PRODUCT DETAIL TABS ===================== -->
  <section class="section-pad bg-light fade-section">
    <div class="container">

      <!-- Tab Nav -->
      <ul class="nav pd-tab-nav mb-5" id="productTabs">
        <li class="nav-item">
          <a class="pd-tab-link active" href="#" data-tab="overview">Overview</a>
        </li>
        <li class="nav-item">
          <a class="pd-tab-link" href="#" data-tab="specifications">Specifications</a>
        </li>
        <li class="nav-item">
          <a class="pd-tab-link" href="#" data-tab="applications">Applications</a>
        </li>
        <li class="nav-item">
          <a class="pd-tab-link" href="#" data-tab="downloads">Downloads</a>
        </li>
      </ul>

      <!-- Tab: Overview -->
      <div class="pd-tab-content active" id="tab-overview">
        <div class="row g-5 align-items-start">
          <div class="col-lg-7">
            <h3 class="tab-section-title">Product Overview</h3>
            <p class="section-body">The AlumaTech Architectural Window Section (AT-AWS-6063-T6) is a precision-extruded aluminium profile designed for demanding architectural glazing and fenestration applications. Produced from aerospace-grade AA 6063-T6 alloy, this section offers the ideal balance of structural strength, light weight, and surface finish quality.</p>
            <p class="section-body mt-3">Its T-slot design allows for direct integration with industry-standard rubber gaskets, thermal break strips, and glass retention systems — making it compatible with the widest range of window and door hardware on the market.</p>

            <h5 class="mt-4 mb-3 fw-700" style="font-family:'Oswald',sans-serif;font-size:1rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--dark-navy);">Key Features</h5>
            <div class="feature-grid">
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> High-strength AA 6063-T6 alloy</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Tight dimensional tolerance (±0.1mm)</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> T-slot for gasket &amp; hardware integration</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Compatible with 4mm–12mm glass</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Available in custom lengths up to 6.5m</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Anodized, powder coat &amp; wood grain finish</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Fully recyclable — 100% aluminium</div>
              <div class="feature-item"><i class="bi bi-check-circle-fill"></i> EN 755 / ASTM B221 compliant</div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="profile-visual">
              <img src="/product-1.png" alt="Profile Cross-Section" class="w-100 rounded-3">
              <div class="pv-label">Profile Cross-Section — AT-AWS-6063-T6</div>
            </div>
            <div class="stock-info mt-4">
              <div class="si-row"><span>Availability</span><span class="text-success fw-600"><i class="bi bi-circle-fill me-1" style="font-size:0.5rem"></i>In Stock — Ready to Dispatch</span></div>
              <div class="si-row"><span>Lead Time</span><span>7–12 working days (standard order)</span></div>
              <div class="si-row"><span>Min. Order Qty</span><span>500 kg</span></div>
              <div class="si-row"><span>Packing</span><span>Bundled in polybag + wooden crate</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Specifications -->
      <div class="pd-tab-content" id="tab-specifications">
        <h3 class="tab-section-title mb-4">Technical Specifications</h3>
        <div class="row g-4">
          <div class="col-lg-6">
            <h6 class="spec-table-heading">Profile Dimensions</h6>
            <div class="spec-table">
              <div class="st-row"><span class="st-key">Overall Width</span><span class="st-val">65 mm</span></div>
              <div class="st-row"><span class="st-key">Overall Height</span><span class="st-val">44 mm</span></div>
              <div class="st-row"><span class="st-key">Wall Thickness</span><span class="st-val">1.8 mm (min)</span></div>
              <div class="st-row"><span class="st-key">Glass Rebate Depth</span><span class="st-val">18 mm</span></div>
              <div class="st-row"><span class="st-key">T-Slot Width</span><span class="st-val">10 mm</span></div>
              <div class="st-row"><span class="st-key">Profile Weight</span><span class="st-val">1.42 kg/m</span></div>
              <div class="st-row"><span class="st-key">Moment of Inertia (Ixx)</span><span class="st-val">18.4 cm⁴</span></div>
              <div class="st-row"><span class="st-key">Section Modulus (Wxx)</span><span class="st-val">8.3 cm³</span></div>
            </div>
          </div>
          <div class="col-lg-6">
            <h6 class="spec-table-heading">Material &amp; Mechanical</h6>
            <div class="spec-table">
              <div class="st-row"><span class="st-key">Alloy</span><span class="st-val">AA 6063 (AlMgSi0.5)</span></div>
              <div class="st-row"><span class="st-key">Temper</span><span class="st-val">T6</span></div>
              <div class="st-row"><span class="st-key">Tensile Strength (UTS)</span><span class="st-val">≥ 205 MPa</span></div>
              <div class="st-row"><span class="st-key">Yield Strength (0.2%)</span><span class="st-val">≥ 170 MPa</span></div>
              <div class="st-row"><span class="st-key">Elongation</span><span class="st-val">≥ 8%</span></div>
              <div class="st-row"><span class="st-key">Hardness (Vickers)</span><span class="st-val">73 HV (min)</span></div>
              <div class="st-row"><span class="st-key">Density</span><span class="st-val">2.70 g/cm³</span></div>
              <div class="st-row"><span class="st-key">Melting Point</span><span class="st-val">615–655°C</span></div>
            </div>
          </div>
          <div class="col-lg-6">
            <h6 class="spec-table-heading">Chemical Composition (AA 6063)</h6>
            <div class="spec-table">
              <div class="st-row"><span class="st-key">Silicon (Si)</span><span class="st-val">0.20 – 0.60%</span></div>
              <div class="st-row"><span class="st-key">Magnesium (Mg)</span><span class="st-val">0.45 – 0.90%</span></div>
              <div class="st-row"><span class="st-key">Iron (Fe)</span><span class="st-val">≤ 0.35%</span></div>
              <div class="st-row"><span class="st-key">Copper (Cu)</span><span class="st-val">≤ 0.10%</span></div>
              <div class="st-row"><span class="st-key">Manganese (Mn)</span><span class="st-val">≤ 0.10%</span></div>
              <div class="st-row"><span class="st-key">Aluminium (Al)</span><span class="st-val">Balance</span></div>
            </div>
          </div>
          <div class="col-lg-6">
            <h6 class="spec-table-heading">Surface Finish Options</h6>
            <div class="spec-table">
              <div class="st-row"><span class="st-key">Mill Finish</span><span class="st-val">As-extruded, no treatment</span></div>
              <div class="st-row"><span class="st-key">Anodized (Natural)</span><span class="st-val">AA15 (15 micron)</span></div>
              <div class="st-row"><span class="st-key">Anodized (Bronze/Black)</span><span class="st-val">AA20 (20 micron)</span></div>
              <div class="st-row"><span class="st-key">Powder Coat</span><span class="st-val">60–80 micron, 200+ RAL</span></div>
              <div class="st-row"><span class="st-key">Wood Grain</span><span class="st-val">Sublimation transfer print</span></div>
              <div class="st-row"><span class="st-key">Standard</span><span class="st-val">Qualicoat / Qualanod</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Applications -->
      <div class="pd-tab-content" id="tab-applications">
        <h3 class="tab-section-title mb-2">Applications</h3>
        <p class="section-body mb-5">The AT-AWS-6063-T6 is widely used across residential, commercial, and industrial projects in India and export markets.</p>
        <div class="row g-4">
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-building"></i></div>
              <h6 class="app-title">High-Rise Facades</h6>
              <p class="app-text">Used in curtain wall systems and unitised facade panels on commercial towers requiring high wind load resistance.</p>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-house-door"></i></div>
              <h6 class="app-title">Residential Windows</h6>
              <p class="app-text">Ideal for sliding, casement, and fixed-lite windows in residential apartments and independent homes.</p>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-grid"></i></div>
              <h6 class="app-title">Partition Systems</h6>
              <p class="app-text">Used in office partition, modular interior, and clean-room glazed partition systems across commercial interiors.</p>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-shop"></i></div>
              <h6 class="app-title">Shopfronts &amp; Storefronts</h6>
              <p class="app-text">Widely used in retail shopfront glazing, aluminium door frames, and show-window assemblies.</p>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-sun"></i></div>
              <h6 class="app-title">Solar Canopy Frames</h6>
              <p class="app-text">Compatible with solar panel retention assemblies and BIPV (Building-Integrated Photovoltaics) systems.</p>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4">
            <div class="app-card">
              <div class="app-icon"><i class="bi bi-hospital"></i></div>
              <h6 class="app-title">Healthcare &amp; Pharma</h6>
              <p class="app-text">Used in clean-room doors, hospital partitions, and pharma facility fenestration requiring hygienic surfaces.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Tab: Downloads -->
      <div class="pd-tab-content" id="tab-downloads">
        <h3 class="tab-section-title mb-2">Downloads &amp; Documents</h3>
        <p class="section-body mb-5">Download product datasheets, drawings, test certificates, and compliance documents for your reference.</p>
        <div class="row g-3">
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-pdf-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">Product Datasheet</div>
                <div class="dl-size">PDF · 1.2 MB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-ruled-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">2D Profile Drawing (DXF)</div>
                <div class="dl-size">DXF · 340 KB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-check-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">Mill Test Certificate</div>
                <div class="dl-size">PDF · 480 KB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">Structural Analysis Report</div>
                <div class="dl-size">PDF · 780 KB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-image-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">3D Model (STEP)</div>
                <div class="dl-size">STEP · 2.1 MB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="dl-card">
              <div class="dl-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
              <div class="dl-info">
                <div class="dl-title">ISO Certificate Copy</div>
                <div class="dl-size">PDF · 210 KB</div>
              </div>
              <a href="#" class="dl-btn"><i class="bi bi-download"></i></a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ===================== QUOTE STRIP ===================== -->
  <section class="quote-strip fade-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-2 text-center">
          <div class="qs-big-icon"><i class="bi bi-envelope-paper-fill"></i></div>
        </div>
        <div class="col-lg-6">
          <h3 class="qs-title">Interested in This Product?</h3>
          <p class="qs-sub">Share your quantity and requirement — we will send you a detailed quote with pricing, lead time, and samples within 24 hours.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="/contact.html" class="btn btn-orange btn-lg me-2">
            <i class="bi bi-send-fill me-2"></i>Request Quote
          </a>
          <a href="https://wa.me/919825012345?text=Hi%2C+I+need+a+quote+for+AT-AWS-6063-T6+Architectural+Window+Section." target="_blank" class="btn btn-whatsapp btn-lg">
            <i class="fab fa-whatsapp me-2"></i>WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== RELATED PRODUCTS ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">You May Also Like</span>
        <h2 class="section-title">Related Products</h2>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
          <a href="/product-detail.html" class="rel-product-card">
            <div class="rp-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-2.png" alt="Aluminium T-Bar Section" class="rp-img">
              <span class="rp-badge">Industrial</span>
            </div>
            <div class="rp-body">
              <div class="rp-code">AT-TBS-6061-T6</div>
              <h6 class="rp-title">Aluminium T-Bar Section</h6>
              <p class="rp-spec">AA 6061-T6 · 0.85 kg/m</p>
              <span class="rp-link">View Details <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
        <div class="col-sm-6 col-lg-3">
          <a href="/product-detail.html" class="rel-product-card">
            <div class="rp-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-3.png" alt="Curtain Wall Mullion" class="rp-img">
              <span class="rp-badge">Architectural</span>
            </div>
            <div class="rp-body">
              <div class="rp-code">AT-CWM-6063-T5</div>
              <h6 class="rp-title">Curtain Wall Mullion</h6>
              <p class="rp-spec">AA 6063-T5 · 2.10 kg/m</p>
              <span class="rp-link">View Details <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
        <div class="col-sm-6 col-lg-3">
          <a href="/product-detail.html" class="rel-product-card">
            <div class="rp-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-4.png" alt="Solar Frame Section" class="rp-img">
              <span class="rp-badge">Solar &amp; Energy</span>
            </div>
            <div class="rp-body">
              <div class="rp-code">AT-SFS-6005A-T5</div>
              <h6 class="rp-title">Solar Frame Section</h6>
              <p class="rp-spec">AA 6005A-T5 · 1.20 kg/m</p>
              <span class="rp-link">View Details <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
        <div class="col-sm-6 col-lg-3">
          <a href="/product-detail.html" class="rel-product-card">
            <div class="rp-img-wrap">
              <img src="C:\Users\Mohit\Downloads\product-5.png" alt="Equal Angle Section" class="rp-img">
              <span class="rp-badge">Custom</span>
            </div>
            <div class="rp-body">
              <div class="rp-code">AT-EAS-6061-T6</div>
              <h6 class="rp-title">Equal Angle Section</h6>
              <p class="rp-spec">AA 6061-T6 · 0.62 kg/m</p>
              <span class="rp-link">View Details <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
      </div>
      <div class="text-center mt-5">
        <a href="/products.html" class="btn btn-outline-dark px-5">View All Products <i class="bi bi-arrow-right ms-2"></i></a>
      </div>
    </div>
  </section>

  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush