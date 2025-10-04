@extends('frontEnd.master')

<br>
<br>


<div class="container d-flex justify-content-center align-items-center min-vh-100 mt-5" style="margin-top: 150px;">

    <div class="col-lg-8 col-md-10">
        <div class="card shadow-lg rounded-4">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">Create New Booking</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf

                    <!-- Division & Shipment Type -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="division" class="form-label">Division</label>
                            <input type="text" name="division" id="division" class="form-control" placeholder="Enter division" required>
                        </div>
                        <div class="col-md-6">
                            <label for="shipment_type" class="form-label">Shipment Type</label>
                            <select name="shipment_type" id="shipment_type" class="form-select" required>
                                <option value="">Select type</option>
                                <option value="Standard">Standard</option>
                                <option value="Express">Express</option>
                                <option value="Overnight">Overnight</option>
                            </select>
                        </div>
                    </div>

                    <!-- Consignee Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="consignee_name" class="form-label">Consignee Name</label>
                            <input type="text" name="consignee_name" id="consignee_name" class="form-control" placeholder="Receiver name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="consignee_phone" class="form-label">Consignee Phone</label>
                            <input type="text" name="consignee_phone" id="consignee_phone" class="form-control" placeholder="Receiver phone" required>
                        </div>
                    </div>

                    <!-- Destination, Platform, Address -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="destination_city" class="form-label">Destination City</label>
                            <input type="text" name="destination_city" id="destination_city" class="form-control" placeholder="e.g. Karachi" required>
                        </div>
                        <div class="col-md-6">
                            <label for="platform" class="form-label">Platform</label>
                            <input type="text" name="platform" id="platform" class="form-control" placeholder="e.g. Website / App" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="consignee_address" class="form-label">Consignee Address</label>
                        <textarea name="consignee_address" id="consignee_address" rows="3" class="form-control" placeholder="Enter full address..." required></textarea>
                    </div>

                    <!-- Parcel Info -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="weight" class="form-label">Weight (kg)</label>
                            <input type="number" name="weight" id="weight" class="form-control" step="0.1" required>
                        </div>
                        <div class="col-md-4">
                            <label for="pieces" class="form-label">Pieces</label>
                            <input type="number" name="pieces" id="pieces" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="product_description" class="form-label">Product Description</label>
                            <input type="text" name="product_description" id="product_description" class="form-control" required>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cod_amount" class="form-label">COD Amount (PKR)</label>
                            <input type="number" name="cod_amount" id="cod_amount" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="advance_payment" class="form-label">Advance Payment (PKR)</label>
                            <input type="number" name="advance_payment" id="advance_payment" class="form-control">
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success px-5">
                            <i class="ri-check-line me-2"></i>Confirm Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

