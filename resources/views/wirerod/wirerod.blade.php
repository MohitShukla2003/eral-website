@extends('frontend.layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')


<main class="wirerod-fullwidth-wrapper">
    
    <section class="product-hero-full">
        <div class="hero-container-fluid">
            <h1>Aluminium Wire Rods</h1>
            <p>Premium Quality CG Grade Rods for Cable & Electrical Industries</p>
        </div>
    </section>

    <div class="content-container-fluid">
        
        <section class="overview-split-grid">
            <div class="overview-text">
                <div class="section-title">
                    <h2>Product Overview</h2>
                    <div class="title-underline"></div>
                </div>
                <p>Our firm has positioned itself as one of the best Aluminium Wire Rod Manufacturer and Supplier in India. The aluminum rods offered by us are used for redrawing into wires and stripes for manufacturing various electrical components.</p>
                <p>These rods are manufactured using high-quality raw materials and modern continuous casting & rolling mill technology to meet several existing industrial quality norms. We offer these rods in standard as well as customized forms to match our clients' precise specifications.</p>
            </div>
            <div class="overview-image-box">
                <img src="images/wire-rod-main.jpg" alt="Aluminium Wire Rod Manufacturing" onerror="this.style.display='none'; this.parentNode.className+=' image-placeholder';">
                <div class="placeholder-text">Product Image / Plant Showcase</div>
            </div>
        </section>

        <section class="specs-features-grid">
            <div class="content-box feature-box">
                <h3>Key Features</h3>
                <ul>
                    <li><strong>Premium Quality Finish:</strong> Checked strictly on finish, pattern, and defect-free standards.</li>
                    <li><strong>High Sturdiness:</strong> Excellent structural integrity and tensile strength.</li>
                    <li><strong>Superior Conductivity:</strong> Ideal for critical electrical component manufacturing.</li>
                    <li><strong>Plant & Machinery Advantage:</strong> Advanced Continuous Casting & Rolling Mill with dual melting & holding furnaces.</li>
                </ul>
            </div>

            <div class="content-box table-box">
                <h3>Technical Specifications</h3>
                <div class="table-responsive">
                    <table class="specs-table">
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Value / Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Size / Diameter</strong></td>
                                <td>9.5mm Dia</td>
                            </tr>
                            <tr>
                                <td><strong>Aluminium Purity</strong></td>
                                <td>99.0 % Min</td>
                            </tr>
                            <tr>
                                <td><strong>Temper</strong></td>
                                <td>O (Annealed)</td>
                            </tr>
                            <tr>
                                <td><strong>UTS (Mpa)</strong></td>
                                <td>90 – 160</td>
                            </tr>
                            <tr>
                                <td><strong>Conductivity</strong></td>
                                <td>55.0 % Min</td>
                            </tr>
                            <tr>
                                <td><strong>Dimensions (ID / OD)</strong></td>
                                <td>ID: 570 mm | OD: 1350 - 1400 mm</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="applications-section">
            <div class="section-title">
                <h2>Industrial Applications</h2>
                <div class="title-underline"></div>
            </div>
            <div class="apps-grid">
                <div class="app-card">
                    <div class="app-img-box">
                        <img src="images/app-cables.jpg" alt="Power Cables" onerror="this.parentNode.className+=' img-missing';">
                    </div>
                    <h4>Power Cables</h4>
                    <p>Widely drawn into thin wires for manufacturing high and medium voltage power transmission cables.</p>
                </div>
                <div class="app-card">
                    <div class="app-img-box">
                        <img src="images/app-conductors.jpg" alt="Overhead Conductors" onerror="this.parentNode.className+=' img-missing';">
                    </div>
                    <h4>Overhead Conductors</h4>
                    <p>Used as the primary raw material for AAC, AAAC, and ACSR overhead electrical conductors.</p>
                </div>
                <div class="app-card">
                    <div class="app-img-box">
                        <img src="images/app-transformers.jpg" alt="Transformers" onerror="this.parentNode.className+=' img-missing';">
                    </div>
                    <h4>Electrical Strips & Components</h4>
                    <p>Processed further into dynamic strips for transformer windings and heavy industrial engineering goods.</p>
                </div>
            </div>
        </section>

        <section class="interactive-calculator-section">
            <div class="calculator-card">
                <h3>Wire Rod Weight Estimator</h3>
                <p>Enter the approximate length to estimate the bulk weight of 9.5mm Aluminium Wire Rod.</p>
                
                <div class="form-group">
                    <label for="wireLength">Total Length Required (in Meters):</label>
                    <input type="number" id="wireLength" placeholder="e.g. 500" min="1">
                </div>
                
                <button type="button" class="calc-btn" id="calculateWeightBtn">Estimate Weight</button>
                
                <div class="result-display" id="calcResult">
                    <p>Estimated Total Weight: <strong id="weightOutput">0</strong> kg</p>
                    <span class="calc-note">*Calculated based on standard 9.5mm Al density (approx ~0.192 kg/meter).</span>
                </div>
            </div>
        </section>

    </div>
</main>


  @endsection


  @push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush