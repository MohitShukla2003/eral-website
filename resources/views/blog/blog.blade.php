@extends('frontend.layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')





<!-- ===================== PAGE BANNER ===================== -->
  <section class="page-banner">
    <div class="banner-overlay"></div>
    <div class="container banner-content text-center">
      <h1 class="banner-title">Blog &amp; <span class="text-orange">Insights</span></h1>
      <p class="banner-sub">Technical Guides, Industry News &amp; Aluminium Extrusion Knowledge</p>
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item">
          <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="breadcrumb-item active text-orange">Blog</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ===================== SEARCH + FILTER ===================== -->
  <section class="blog-filter-bar fade-section">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-md-6">
          <div class="blog-search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" id="blogSearch" class="blog-search-input" placeholder="Search articles…">
          </div>
        </div>
        <div class="col-md-6">
          <div class="blog-cat-tabs">
            <button class="blog-cat active" data-cat="all">All</button>
            <button class="blog-cat" data-cat="technical">Technical</button>
            <button class="blog-cat" data-cat="industry">Industry</button>
            <button class="blog-cat" data-cat="news">Company News</button>
            <button class="blog-cat" data-cat="tips">Tips &amp; How-To</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== FEATURED ARTICLE ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="featured-article" data-cat="technical">
        <div class="row g-0 align-items-stretch">
          <div class="col-lg-6">
            <div class="fa-img-wrap">
              <img src="{{ asset('images/hero-bg.png') }}"
              alt="Aluminium Extrusion Process"
              class="fa-img">
              <span class="fa-badge"><i class="bi bi-star-fill me-1"></i>Featured</span>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="fa-body">
              <div class="fa-meta">
                <span class="blog-tag technical">Technical</span>
                <span class="fa-date"><i class="bi bi-calendar3 me-1"></i>June 10, 2025</span>
                <span class="fa-read"><i class="bi bi-clock me-1"></i>8 min read</span>
              </div>
              <h2 class="fa-title">The Complete Guide to Aluminium Alloy Selection for Extrusion</h2>
              <p class="fa-excerpt">Choosing the right aluminium alloy is one of the most critical decisions in an extrusion project. AA 6063, 6061, 6005A, and 7075 each offer different trade-offs between extrudability, strength, and surface quality. This guide breaks down exactly when to use which alloy — and why it matters for your application.</p>
              <div class="fa-author">
                <div class="author-avatar"><i class="bi bi-person-fill"></i></div>
                <div>
                  <div class="author-name">Rajiv Mehta</div>
                  <div class="author-role">Head of Engineering, ERAL Aluminium</div>
                </div>
              </div>
              <a href="{{ route('blog-detail') }}" class="btn btn-orange mt-4">
              Read Full Article
             <i class="bi bi-arrow-right ms-2"></i>
             </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== BLOG GRID ===================== -->
  <section class="section-pad bg-light fade-section" id="blogGrid">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
          <span class="section-label">Latest Articles</span>
          <h2 class="section-title mb-0">All Posts</h2>
        </div>
        <div class="blog-sort-wrap">
          <label class="sort-label">Sort by:</label>
          <select class="blog-sort" id="blogSort">
            <option value="newest">Newest First</option>
            <option value="oldest">Oldest First</option>
            <option value="popular">Most Popular</option>
          </select>
        </div>
      </div>

      <div class="row g-4" id="blogCardGrid">

        <!-- Article 1 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="technical" data-date="2025-05-20" data-views="1240">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/about-factory.png') }}"
     alt="Powder Coating vs Anodizing"
     class="bc-img">
              <span class="bc-cat technical">Technical</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> May 20, 2025</span>
                <span><i class="bi bi-eye"></i> 1,240 views</span>
                <span><i class="bi bi-clock"></i> 6 min</span>
              </div>
              <h5 class="bc-title">Powder Coating vs Anodizing: Which Finish is Right for Your Aluminium Profile?</h5>
              <p class="bc-excerpt">A deep-dive comparison of the two most popular aluminium surface treatments — durability, cost, colour options, and ideal applications for each.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Priya Sharma</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 2 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="industry" data-date="2025-05-05" data-views="980">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/gallery-1.png') }}"
     alt="Solar Aluminium Market"
     class="bc-img">
              <span class="bc-cat industry">Industry</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> May 5, 2025</span>
                <span><i class="bi bi-eye"></i> 980 views</span>
                <span><i class="bi bi-clock"></i> 5 min</span>
              </div>
              <h5 class="bc-title">India's Solar Boom and the Rising Demand for Aluminium Extrusions</h5>
              <p class="bc-excerpt">With 500 GW of solar capacity targeted by 2030, India's renewable energy push is creating massive demand for precision aluminium framing sections.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Ankit Patel</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 3 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="tips" data-date="2025-04-18" data-views="1560">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/gallery-2.png') }}"
     alt="Profile Design Tips"
     class="bc-img">
              <span class="bc-cat tips">Tips &amp; How-To</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> April 18, 2025</span>
                <span><i class="bi bi-eye"></i> 1,560 views</span>
                <span><i class="bi bi-clock"></i> 7 min</span>
              </div>
              <h5 class="bc-title">7 Design-for-Manufacturability (DFM) Rules Every Engineer Should Know</h5>
              <p class="bc-excerpt">Avoid costly die rework and production delays with these DFM principles that experienced extrusion engineers follow from day one of a new profile design.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Rajiv Mehta</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 4 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="news" data-date="2025-04-02" data-views="720">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/hero-bg.png') }}"
     alt="AlumaTech Expansion"
     class="bc-img">
              <span class="bc-cat news">Company News</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> April 2, 2025</span>
                <span><i class="bi bi-eye"></i> 720 views</span>
                <span><i class="bi bi-clock"></i> 3 min</span>
              </div>
              <h5 class="bc-title">AlumaTech Commissions New 2500T Press — Expanding Capacity by 30%</h5>
              <p class="bc-excerpt">Our new 2500-tonne hydraulic extrusion press is now fully operational, adding 150 MT/month to our production capacity and enabling larger profile sizes.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> AlumaTech Team</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 5 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="technical" data-date="2025-03-14" data-views="2100">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/about-factory.png') }}"
              alt="Die Design"
              class="bc-img">
              <span class="bc-cat technical">Technical</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> March 14, 2025</span>
                <span><i class="bi bi-eye"></i> 2,100 views</span>
                <span><i class="bi bi-clock"></i> 10 min</span>
              </div>
              <h5 class="bc-title">How Extrusion Die Design Affects Profile Quality &amp; Yield</h5>
              <p class="bc-excerpt">From bearing length to pocket depth, the hidden decisions inside a die design have a dramatic impact on surface quality, straightness, and scrap rate.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Suresh Iyer</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 6 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="industry" data-date="2025-02-28" data-views="860">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/gallery-1.png') }}"
     alt="Aluminium Sustainability"
     class="bc-img">
              <span class="bc-cat industry">Industry</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> Feb 28, 2025</span>
                <span><i class="bi bi-eye"></i> 860 views</span>
                <span><i class="bi bi-clock"></i> 5 min</span>
              </div>
              <h5 class="bc-title">Why Aluminium is the Material of Choice for a Sustainable Built Environment</h5>
              <p class="bc-excerpt">Fully recyclable, low maintenance, and durable for 50+ years — aluminium's sustainability profile is driving its adoption in green building projects worldwide.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Priya Sharma</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 7 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="tips" data-date="2025-02-10" data-views="1380">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/gallery-2.png') }}"
     alt="CNC tolerances"
     class="bc-img">
              <span class="bc-cat tips">Tips &amp; How-To</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> Feb 10, 2025</span>
                <span><i class="bi bi-eye"></i> 1,380 views</span>
                <span><i class="bi bi-clock"></i> 6 min</span>
              </div>
              <h5 class="bc-title">How to Specify CNC Tolerances for Aluminium Extrusion Components</h5>
              <p class="bc-excerpt">Over-specifying tolerances on CNC-machined aluminium parts can double your production cost. Here's how to strike the right balance without compromising fit.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Rajiv Mehta</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 8 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="news" data-date="2025-01-20" data-views="540">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/hero-bg.png') }}" alt="ISO Certification" class="bc-img">
              <span class="bc-cat news">Company News</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> Jan 20, 2025</span>
                <span><i class="bi bi-eye"></i> 540 views</span>
                <span><i class="bi bi-clock"></i> 2 min</span>
              </div>
              <h5 class="bc-title">AlumaTech Receives ISO 9001:2015 Recertification for Third Consecutive Year</h5>
              <p class="bc-excerpt">Our manufacturing facility has been successfully recertified under ISO 9001:2015 following a zero-finding audit by Bureau Veritas India.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> AlumaTech Team</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

        <!-- Article 9 -->
        <div class="col-md-6 col-lg-4 blog-card-wrap" data-cat="technical" data-date="2025-01-05" data-views="1750">
          <article class="blog-card">
            <div class="bc-img-wrap">
              <img src="{{ asset('images/about-factory.png') }}" alt="Heat Treatment" class="bc-img">
              <span class="bc-cat technical">Technical</span>
            </div>
            <div class="bc-body">
              <div class="bc-meta">
                <span><i class="bi bi-calendar3"></i> Jan 5, 2025</span>
                <span><i class="bi bi-eye"></i> 1,750 views</span>
                <span><i class="bi bi-clock"></i> 9 min</span>
              </div>
              <h5 class="bc-title">T5 vs T6 Temper: Understanding Heat Treatment in Aluminium Extrusions</h5>
              <p class="bc-excerpt">The difference between T5 and T6 temper can mean a 25% swing in yield strength. Learn how aging temperature and time affect mechanical properties of 6063 and 6061.</p>
              <div class="bc-footer">
                <div class="bc-author"><i class="bi bi-person-circle"></i> Suresh Iyer</div>
                <a href="/blog-detail.html" class="bc-read-link">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>

      </div><!-- /row -->

      <!-- No Results -->
      <div class="no-results d-none" id="noResults">
        <i class="bi bi-search"></i>
        <h5>No articles found</h5>
        <p>Try a different search term or category.</p>
      </div>

      <!-- Load More -->
      <div class="text-center mt-5" id="loadMoreWrap">
        <button class="btn btn-outline-dark btn-lg px-5" id="loadMoreBtn">
          Load More Articles <i class="bi bi-arrow-down ms-2"></i>
        </button>
      </div>
    </div>
  </section>

  <!-- ===================== SIDEBAR TOPICS ===================== -->
  <section class="section-pad bg-white fade-section">
    <div class="container">
      <div class="row g-5">

        <!-- Popular Posts -->
        <div class="col-lg-4">
          <h5 class="sidebar-heading"><i class="bi bi-fire text-orange me-2"></i>Most Popular</h5>
          <div class="popular-posts">
            <a href="/blog-detail.html" class="pp-item">
              <div class="pp-num">01</div>
              <div class="pp-info">
                <div class="pp-title">How Extrusion Die Design Affects Profile Quality</div>
                <div class="pp-views"><i class="bi bi-eye"></i> 2,100 views</div>
              </div>
            </a>
            <a href="/blog-detail.html" class="pp-item">
              <div class="pp-num">02</div>
              <div class="pp-info">
                <div class="pp-title">T5 vs T6 Temper: Heat Treatment in Aluminium</div>
                <div class="pp-views"><i class="bi bi-eye"></i> 1,750 views</div>
              </div>
            </a>
            <a href="/blog-detail.html" class="pp-item">
              <div class="pp-num">03</div>
              <div class="pp-info">
                <div class="pp-title">7 DFM Rules Every Engineer Should Know</div>
                <div class="pp-views"><i class="bi bi-eye"></i> 1,560 views</div>
              </div>
            </a>
            <a href="/blog-detail.html" class="pp-item">
              <div class="pp-num">04</div>
              <div class="pp-info">
                <div class="pp-title">How to Specify CNC Tolerances for Aluminium Parts</div>
                <div class="pp-views"><i class="bi bi-eye"></i> 1,380 views</div>
              </div>
            </a>
            <a href="/blog-detail.html" class="pp-item">
              <div class="pp-num">05</div>
              <div class="pp-info">
                <div class="pp-title">Complete Guide to Aluminium Alloy Selection</div>
                <div class="pp-views"><i class="bi bi-eye"></i> 1,240 views</div>
              </div>
            </a>
          </div>
        </div>

        <!-- Topics -->
        <div class="col-lg-4">
          <h5 class="sidebar-heading"><i class="bi bi-tags-fill text-orange me-2"></i>Topics</h5>
          <div class="topic-tags">
            <a href="#" class="topic-tag" data-cat="technical">Technical Guides <span>4</span></a>
            <a href="#" class="topic-tag" data-cat="industry">Industry Insights <span>2</span></a>
            <a href="#" class="topic-tag" data-cat="tips">Tips &amp; How-To <span>2</span></a>
            <a href="#" class="topic-tag" data-cat="news">Company News <span>2</span></a>
            <a href="#" class="topic-tag">Alloy Selection <span>3</span></a>
            <a href="#" class="topic-tag">Surface Finishing <span>2</span></a>
            <a href="#" class="topic-tag">Die Design <span>2</span></a>
            <a href="#" class="topic-tag">CNC Machining <span>1</span></a>
            <a href="#" class="topic-tag">Solar Profiles <span>1</span></a>
            <a href="#" class="topic-tag">Sustainability <span>1</span></a>
          </div>
        </div>

        <!-- Newsletter -->
        <div class="col-lg-4">
          <h5 class="sidebar-heading"><i class="bi bi-envelope-fill text-orange me-2"></i>Newsletter</h5>
          <div class="newsletter-box">
            <p class="nl-desc">Get the latest technical articles and industry insights delivered to your inbox — every two weeks.</p>
            <form class="nl-form" id="nlForm">
              <input type="email" class="nl-input" id="nlEmail" placeholder="your@email.com" required>
              <button type="submit" class="nl-btn">Subscribe <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
            <p class="nl-note"><i class="bi bi-shield-check me-1"></i>No spam. Unsubscribe any time.</p>
            <div class="nl-success d-none" id="nlSuccess">
              <i class="bi bi-check-circle-fill"></i> Subscribed! Thank you.
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ===================== CTA STRIP ===================== -->
  <section class="blog-bottom-cta fade-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h3 class="cta-title">Have a Technical Question?</h3>
          <p class="cta-sub">Our engineering team is happy to help — send us your drawing or requirement and we'll respond within 24 hours.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="/contact.html" class="btn btn-orange btn-lg me-2">Talk to an Engineer <i class="bi bi-arrow-right ms-2"></i></a>
          <a href="/products.html" class="btn btn-outline-white btn-lg">View Products</a>
        </div>
      </div>
    </div>
  </section>


  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush

