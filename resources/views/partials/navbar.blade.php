<!-- ===================== NAVBAR ===================== -->
  <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="/">
       <img src="{{ asset('images/logo.webp') }}"
         alt="ERAL Logo"
         class="logo-img">
       </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item">
    <a class="nav-link active" href="{{ route('home') }}">HOME</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('about') }}">ABOUT US</a>
</li>
          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="productsDropdown"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        EXTRUSION
    </a>

        <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="aluminium-profiles.html">Architectural</a></li>
        <li><a class="dropdown-item" href="industrial-sections.html">Structural Section</a></li>
        <li><a class="dropdown-item" href="architectural-sections.html">Electrical</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Heat Sink</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Modular Hardware</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Transport</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Aluminium Extrusion</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Bus Bar</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Bus Body Section</a></li>
        <li><a class="dropdown-item" href="custom-extrusions.html">Miscellaneous</a></li>
        <li><a class="dropdown-item" href="infrastructure.html">Infrastructure</a></li>

         </ul>
         </li>

          <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        ROLLED PRODUCTS
    </a>

    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="extrusion.html">Sheets & Coils</a></li>
        <li><a class="dropdown-item" href="powder-coating.html">Sheets</a></li>
        <li><a class="dropdown-item" href="anodizing.html">Coils</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Aluminium Closure</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Tread Plates</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Flooring Sheet</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Chequered Plate</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Roofing</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Foils</a></li>
        <li><a class="dropdown-item" href="fabrication.html">Aluminium Profile</a></li>
    </ul>
</li>
          <li class="nav-item">
          <a class="nav-link" href="{{ route('wirerod') }}">ALUMINIUM WIREROD</a>
          </li>
          <li class="nav-item">
          <a class="nav-link" href="{{ route('blog') }}">BLOG</a>
          </li>
          <li class="nav-item">
          <a class="nav-link" href="{{ route('contact') }}">CONTACT</a>
          </li>
          <li class="nav-item ms-lg-3">
          <a class="btn btn-orange px-4"
          href="#"
          data-bs-toggle="modal"
          data-bs-target="#quoteModal">
          Get Quote
          </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>