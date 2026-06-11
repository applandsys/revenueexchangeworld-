@extends('layouts.dashboard')

@section('content')
    <div class="row">
        <div class="col-xl-10 mx-auto">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Create Invoice</h5>
                    <span class="badge bg-secondary">Invoice</span>
                </div>

                <form action="{{ route('store.invoice') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- FROM -->
                    <h6 class="text-uppercase  mb-3">From</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label ">Name</label>
                            <input type="text" name="from_name" class="form-control bg-dark border-secondary text-white" required>
                            <label class="form-label ">Contact Email (Another info)</label>
                            <input type="text" name="from_contact" value="contact@revenueexchangeworld.com" class="form-control bg-dark border-secondary text-white" required>
                            <label class="form-label ">Number</label>
                            <input type="text" name="from_number" value="+447883410083" class="form-control bg-dark border-secondary text-white" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label ">Address</label>
{{--                            <textarea  rows="2" class="form-control bg-dark border-secondary text-white" required></textarea>--}}
                            <textarea name="from_address" rows="6" cols="40" class="form-control bg-dark border-secondary text-white" required>20 WENLOCK ROAD
N17GU
LONDON, ENGLAND
UNITED KINGDOM
</textarea>

                        </div>
                    </div>

                    <hr/>

                    <!-- TO -->
                    <h6 class="text-uppercase  mb-3">Bill To</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label ">Name</label>
                            <input type="text" name="to_name" class="form-control bg-dark border-secondary text-white" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label ">Address</label>
                            <textarea name="to_address" rows="2" class="form-control bg-dark border-secondary text-white" required></textarea>

                            <div class="mb-3 mt-2">
                                <label for="country" class="form-label">Select Country</label>

                                <select class="form-select" id="country" name="to_country">
                                    <option value="">-- Select Country --</option>

                                    <option value="Afghanistan">Afghanistan</option>
                                    <option value="Albania">Albania</option>
                                    <option value="Algeria">Algeria</option>
                                    <option value="Andorra">Andorra</option>
                                    <option value="Angola">Angola</option>
                                    <option value="Argentina">Argentina</option>
                                    <option value="Armenia">Armenia</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Austria">Austria</option>
                                    <option value="Azerbaijan">Azerbaijan</option>

                                    <option value="Bahrain">Bahrain</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Belarus">Belarus</option>
                                    <option value="Belgium">Belgium</option>
                                    <option value="Belize">Belize</option>
                                    <option value="Benin">Benin</option>
                                    <option value="Bhutan">Bhutan</option>
                                    <option value="Bolivia">Bolivia</option>
                                    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                    <option value="Botswana">Botswana</option>
                                    <option value="Brazil">Brazil</option>
                                    <option value="Brunei">Brunei</option>
                                    <option value="Bulgaria">Bulgaria</option>
                                    <option value="Burkina Faso">Burkina Faso</option>
                                    <option value="Burundi">Burundi</option>

                                    <option value="Cambodia">Cambodia</option>
                                    <option value="Cameroon">Cameroon</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Cape Verde">Cape Verde</option>
                                    <option value="Central African Republic">Central African Republic</option>
                                    <option value="Chad">Chad</option>
                                    <option value="Chile">Chile</option>
                                    <option value="China">China</option>
                                    <option value="Colombia">Colombia</option>
                                    <option value="Comoros">Comoros</option>
                                    <option value="Congo">Congo</option>
                                    <option value="Costa Rica">Costa Rica</option>
                                    <option value="Croatia">Croatia</option>
                                    <option value="Cuba">Cuba</option>
                                    <option value="Cyprus">Cyprus</option>
                                    <option value="Czech Republic">Czech Republic</option>

                                    <option value="Denmark">Denmark</option>
                                    <option value="Djibouti">Djibouti</option>
                                    <option value="Dominican Republic">Dominican Republic</option>

                                    <option value="Ecuador">Ecuador</option>
                                    <option value="Egypt">Egypt</option>
                                    <option value="El Salvador">El Salvador</option>
                                    <option value="Estonia">Estonia</option>
                                    <option value="Ethiopia">Ethiopia</option>

                                    <option value="Finland">Finland</option>
                                    <option value="France">France</option>

                                    <option value="Germany">Germany</option>
                                    <option value="Ghana">Ghana</option>
                                    <option value="Greece">Greece</option>
                                    <option value="Guatemala">Guatemala</option>
                                    <option value="Guinea">Guinea</option>
                                    <option value="Guyana">Guyana</option>

                                    <option value="Haiti">Haiti</option>
                                    <option value="Honduras">Honduras</option>
                                    <option value="Hungary">Hungary</option>

                                    <option value="Iceland">Iceland</option>
                                    <option value="India">India</option>
                                    <option value="Indonesia">Indonesia</option>
                                    <option value="Iran">Iran</option>
                                    <option value="Iraq">Iraq</option>
                                    <option value="Ireland">Ireland</option>
                                    <option value="Israel">Israel</option>
                                    <option value="Italy">Italy</option>

                                    <option value="Jamaica">Jamaica</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Jordan">Jordan</option>

                                    <option value="Kazakhstan">Kazakhstan</option>
                                    <option value="Kenya">Kenya</option>
                                    <option value="Kuwait">Kuwait</option>

                                    <option value="Laos">Laos</option>
                                    <option value="Latvia">Latvia</option>
                                    <option value="Lebanon">Lebanon</option>
                                    <option value="Liberia">Liberia</option>
                                    <option value="Libya">Libya</option>
                                    <option value="Lithuania">Lithuania</option>
                                    <option value="Luxembourg">Luxembourg</option>

                                    <option value="Malaysia">Malaysia</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="Mexico">Mexico</option>
                                    <option value="Morocco">Morocco</option>
                                    <option value="Myanmar">Myanmar</option>

                                    <option value="Nepal">Nepal</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="Norway">Norway</option>

                                    <option value="Pakistan">Pakistan</option>
                                    <option value="Philippines">Philippines</option>
                                    <option value="Poland">Poland</option>
                                    <option value="Portugal">Portugal</option>

                                    <option value="Qatar">Qatar</option>

                                    <option value="Romania">Romania</option>
                                    <option value="Russia">Russia</option>

                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="South Africa">South Africa</option>
                                    <option value="South Korea">South Korea</option>
                                    <option value="Spain">Spain</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Sweden">Sweden</option>
                                    <option value="Switzerland">Switzerland</option>

                                    <option value="Thailand">Thailand</option>
                                    <option value="Turkey">Turkey</option>

                                    <option value="Ukraine">Ukraine</option>
                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States">United States</option>

                                    <option value="Vietnam">Vietnam</option>

                                    <option value="Yemen">Yemen</option>
                                    <option value="Zambia">Zambia</option>
                                    <option value="Zimbabwe">Zimbabwe</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <h6 class="text-uppercase  mb-3">Payment Method</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <select name="payment_method" class="form-select bg-dark border-secondary text-white">
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="PayPal">PayPal</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <textarea name="payment_info" rows="2" class="form-control bg-dark border-secondary text-white" required></textarea>
                        </div>
                    </div>

                    <!-- INVOICE INFO -->
                    <h6 class="text-uppercase  mb-3">Invoice Info</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label ">Currency</label>
                            <select name="currency" class="form-select bg-dark border-secondary text-white">
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="GBP">GBP</option>
                                <option value="AED">AED</option>
                                <option value="SGD">SGD</option>
                                <option value="CAD">CAD</option>
                                <option value="AUD">AUD</option>
                                <option value="JPY">JPY</option>
                                <option value="CHF">CHF</option>
                                <option value="CNY">CNY</option>
                                <option value="HKD">HKD</option>
                                <option value="SEK">SEK</option>
                                <option value="NOK">NOK</option>
                                <option value="NZD">NZD</option>
                                <option value="INR">INR</option>
                                <option value="QR">QR</option>
                                <option value="SAR">SAR</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label ">Invoice Date</label>
                            <input type="date" name="invoice_date" class="form-control bg-dark border-secondary text-white" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label ">Billing Period</label>
                            <input type="text" name="billing_period" class="form-control bg-dark border-secondary text-white" placeholder="Optional">

                        </div>

                        <div class="col-md-3">
                            <label class="form-label ">Status</label>
                            <select name="status" class="form-select bg-dark border-secondary text-white">
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-4">
                        <label class="form-label ">Description</label>
                        <textarea name="description" rows="3" class="form-control bg-dark border-secondary text-white" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label ">Reference</label>
{{--                        <input name="reference" rows="3" class="form-control bg-dark border-secondary text-white" required></input>--}}
                        <input type="text" name="reference" class="form-control bg-dark border-secondary text-white" placeholder="Optional">

                    </div>
                    <!-- AMOUNT + LOGO -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label ">Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control bg-dark border-secondary text-white" required>
                        </div>

{{--                        <div class="col-md-6">--}}
{{--                            <label class="form-label ">Company Logo</label>--}}
{{--                            <input type="file" name="logo" class="form-control bg-dark border-secondary text-white">--}}
{{--                        </div>--}}
                    </div>

                    <!-- ACTION -->
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary px-4">
                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            Generate Invoice
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
