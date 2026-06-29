<!-- ================= GET QUOTE MODAL ================= -->

<div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-md modal-dialog-centered">

        <div class="modal-content quote-modal">

            <div class="modal-header">

                <h3 class="modal-title" id="quoteModalLabel">
                    Request a Quote
                </h3>

                <button type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <form id="quoteForm">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" placeholder="Enter your name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" placeholder="Company Name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="tel" class="form-control" placeholder="Mobile Number" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Product</label>

                            <select class="form-select">

                                <option>Select Product</option>

                                <option>Aluminium Extrusion</option>

                                <option>Rolled Products</option>

                                <option>Wire Rod</option>

                                <option>Custom Requirement</option>

                            </select>

                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Message</label>

                            <textarea class="form-control"
                                      rows="5"
                                      placeholder="Write your requirement here..."></textarea>

                        </div>

                    </div>

                    <button class="btn btn-orange w-100">

                        Submit Request

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
