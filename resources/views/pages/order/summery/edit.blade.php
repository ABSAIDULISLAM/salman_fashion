
@extends('layouts.master')

@section('title')
    {{ __('Order Summary') }}
@endsection

@section('main_content')
<div class="table-header">
    <h4>{{ __('Update Order') }}</h4>
</div>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="order-form-section">
    <form action="{{ route('order.custom.update', $order->id) }}" method="post" enctype="multipart/form-data" class="ajaxform_instant_reload000">
        @csrf
        <input type="hidden" name="id" value="{{ $order->id }}">

        <div class="row">
            <div class="col-lg-4 mt-2 order-lg-last">
                <div class="order-management-image">
                    <label><b>{{ __('Upload Item Image') }}</b></label>
                    <label for="upload-image" class="upload-img">
                        <input type="file" name="image" id="upload-image" accept="image/*" class="d-none file-input-change" data-id="preview-image">
                        <i><img src="{{ $order->image ? asset($order->image) : asset('assets/images/icons/upload.png') }}" id="preview-image" class="img-preview"></i>
                    </label>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-6 mt-2">
                        <label class="table-select-label">{{ __('Party name') }}</label>
                        <div class="input-group">
                            <select name="party_id" required class="form-control table-select remove-bg-table-select">
                                <option value="">{{ __('Select a Party') }}</option>
                                @foreach($parties as $party)
                                    <option value="{{ $party->id }}" {{ $order->party_id == $party->id ? 'selected' : '' }}>
                                        {{ $party->name }} ({{ optional($party->user)->phone ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <a href="{{ route('parties.create') }}" class="modal-btn-ctg input-group-text"><i class="fal fa-plus"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-2 {{ auth()->user()->role == 'merchandiser' ? 'd-none' : '' }}">
                        <label class="table-select-label">{{ __('Merchandiser name') }}</label>
                        <div class="input-group">
                            <select name="merchandiser_id" class="form-control table-select remove-bg-table-select">
                                <option value="">{{ __('Select a Merchandiser') }}</option>
                                @foreach($merchandisers as $merchandiser)
                                    <option value="{{ $merchandiser->id }}" {{ $order->merchandiser_id == $merchandiser->id ? 'selected' : '' }}>
                                        {{ $merchandiser->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <a href="{{ route('users.create', ['users' => 'merchandiser']) }}" class="modal-btn-ctg input-group-text"><i class="fal fa-plus"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{ __('Order No.') }}</label>
                        <input type="text" name="order_no" required value="{{ old('order_no', $order->order_no) }}" class="form-control" placeholder="Enter Order No.">
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{ __('Order Title') }}</label>
                        <input type="text" name="title" required value="{{ old('title', $order->title) }}" class="form-control" placeholder="Enter Order Title">
                    </div>
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Event') }}</label>
                        <input type="text" name="season" value="{{ old('season', $order->season) }}" class="form-control" placeholder="Enter Event">
                    </div>
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Negotiation Period') }}</label>
                        <input type="text" name="invoice_details[negotiation]" value="{{ old('invoice_details.negotiation', $order->invoice_details['negotiation'] ?? '') }}" class="form-control" placeholder="15 Days">
                    </div>
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Order Date') }}</label>
                        <input type="date" name="invoice_details[order_date]" value="{{ old('invoice_details.order_date', $order->invoice_details['order_date'] ?? now()->format('Y-m-d')) }}" class="form-control" placeholder="Order Date">
                    </div>
                </div>
            </div>
        </div>
        <div class="row new-order-wrapper">
            <div class="col-lg-4 mt-2">
                <label>{{ __('Delivery Date') }}</label>
                <input type="date" name="delevery_date" required value="{{ old('delevery_date', $order->shipmentDates) }}" class="form-control" placeholder="Enter Delivery Date">
            </div>
            <div class="col-lg-4 mt-2">
                <label>{{ __('Expiry Date') }}</label>
                <input type="date" name="invoice_details[expire_date]" value="{{ old('invoice_details.expire_date', $order->invoice_details['expire_date'] ?? now()->format('Y-m-d')) }}" class="form-control" placeholder="Expiry Date">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Remarks') }}</label>
                <input type="text" name="invoice_details[remarks]" value="{{ old('invoice_details.remarks', $order->invoice_details['remarks'] ?? '') }}" class="form-control" placeholder="Remarks">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Design Number') }}</label>
                <input type="text" name="design_number" value="{{ old('design_number', $order->design_number) }}" class="form-control" placeholder="Design Number">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Designer Name') }}</label>
                <input type="text" name="designer_name" value="{{ old('designer_name', $order->designer_name) }}" class="form-control" placeholder="Designer Name">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Requisition Number') }}</label>
                <input type="text" name="requisition_number" value="{{ old('requisition_number', $order->requisition_number) }}" class="form-control" placeholder="Requisition Number">
            </div>

            <div class="col-lg-12 table-form-section">
                <div class="table-responsive responsive-table mt-4 pb-3">
                    <table class="table table-two daily-production-table-print mw-1000" id="order-product-table">
                        <thead>
                            <tr>
                                <th><strong>{{ __('Product code') }}</strong></th>
                                <th><strong>{{ __('Description') }}</strong></th>
                                <th><strong>{{ __('Size') }}</strong></th>
                                <th><strong>{{ __('QTY') }}</strong></th>
                                <th><strong>{{ __('UNIT PRICE') }}</strong></th>
                                <th><strong>{{ __('Total PRICE') }}</strong></th>
                                <th><strong>{{ __('Action') }}</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderDetails as $index => $product)
                                <tr class="product-row" data-row-index="{{ $index }}">
                                    <td><input type="text" name="pro_code[]" class="form-control pro-code clear-input" required placeholder="Product code" value="{{ old('pro_code.' . $index, $product->style) }}"></td>
                                    <td><input type="text" name="item_desc[]" class="form-control item-desc clear-input" placeholder="Item description" value="{{ old('item_desc.' . $index, $product->item) }}"></td>
                                    <td><input type="text" name="size[]" class="form-control size-input clear-input" placeholder="Size" value="{{ old('size.' . $index, $product->color) }}"></td>
                                    <td><input type="number" name="qty[]" class="form-control count-length qty-input" data-length="0" required placeholder="Qty" value="{{ old('qty.' . $index, $product->qty) }}" step="any"></td>
                                    <td><input type="number" name="unit_price[]" class="form-control count-length unit-price-input" data-length="0" required placeholder="Unit price" value="{{ old('unit_price.' . $index, $product->unit_price) }}"></td>
                                    <td><input type="number" name="total_price[]" class="form-control total-price-input" placeholder="Total price" readonly data-length="0" value="{{ old('total_price.' . $index, $product->total_price) }}"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm delete-product-row">Delete</button></td>
                                </tr>
                            @endforeach
                            <tr class="position-relative">
                                <td colspan="7" class="text-end">
                                    <button type="button" class="btn btn-success btn-sm add-product-row">
                                        <i class="fas fa-plus"></i> Add New
                                    </button>
                                </td>
                            </tr>
                            <tr class="total">
                                <td colspan="3"><h6 class="text-end">Grand Total</h6></td>
                                <td><h6 class="total-qty">{{ $order->orderDetails->sum('qty') ?? 0 }}</h6></td>
                                <td><h6 class="total-unit-price">{{ $order->orderDetails->sum('unit_price') ?? 0 }}</h6></td>
                                <td><h6 class="final-total-price">{{ $order->orderDetails->sum('total_price') ?? 0 }}</h6></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <label for="">Design Instruction</label>
                <textarea name="design_instraction" cols="30" rows="3" placeholder="Design Instruction" class="form-control">{{ old('design_instraction', $order->design_instraction) }}</textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <label for="">Merchandising Note</label>
                <textarea name="mearchandising_note" cols="30" rows="3" placeholder="Merchandising Note" class="form-control">{{ old('mearchandising_note', $order->mearchandising_note) }}</textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Fabric Details</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-fabric-row">+ Add Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="fabric-details-container">
                            @foreach($order->fabrics ?? [] as $index => $fabric)
                                <div class="row fabric-entry mb-3" data-row-index="{{ $index }}">
                                    <div class="col-md-2">
                                        <label class="form-label">Fabrics For</label>
                                        <select name="fabric[{{ $index }}][fabric_for]" required class="form-control">
                                            @foreach ($Materials as $Materialss)
                                                <option value="{{ $Materialss->name }}" {{ old('fabric.' . $index . '.fabric_for', $fabric->fabric_for) == $Materialss->name ? 'selected' : '' }}>
                                                    {{ $Materialss->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Fabric Name</label>
                                        <input type="text" class="form-control" name="fabric[{{ $index }}][fabric_name]" placeholder="Enter Fabrics Details" required value="{{ old('fabric.' . $index . '.fabric_name', $fabric->name) }}">
                                    </div>
                                    <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2">
                                        @foreach($fabric->fabric_size ?? [] as $subIndex => $size)
                                            <div class="size-column" style="width: 120px;" data-column-index="{{ $subIndex }}">
                                                @if($index === 0)
                                                    <input type="text" class="form-control form-control-sm mb-1" name="fabric[{{ $index }}][sizes][{{ $subIndex }}][size]" placeholder="Size" value="{{ old('fabric.' . $index . '.sizes.' . $subIndex . '.size', $size['size'] ?? '') }}">
                                                @endif
                                                <input type="text" class="form-control form-control-sm mb-1" name="fabric[{{ $index }}][sizes][{{ $subIndex }}][consumption]" placeholder="Consumption" value="{{ old('fabric.' . $index . '.sizes.' . $subIndex . '.consumption', $size['consumption'] ?? '') }}">
                                                <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="col-md-2">
                                        {{-- <button type="button" class="btn btn-primary btn-sm add-fabric-column btn-primary text-white">+ Add Column</button> --}}
                                        <button type="button" class="btn btn-danger btn-sm delete-fabric-row">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Job Sequence</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-job-row">+ Add Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="job-details-container">
                            @foreach($order->jobs ?? [] as $index => $job)
                                <div class="row job-entry mb-3" data-row-index="{{ $index }}">
                                    <div class="col-md-2">
                                        <label class="form-label">Job For</label>
                                        <select name="job[{{ $index }}][job_for]" required class="form-control">
                                            @foreach ($Materials2 as $Materialss)
                                                <option value="{{ $Materialss->name }}" {{ old('job.' . $index . '.job_for', $job->job_for) == $Materialss->name ? 'selected' : '' }}>
                                                    {{ $Materialss->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Job Name</label>
                                        <input type="text" class="form-control" name="job[{{ $index }}][job_name]" placeholder="Enter Job Details" required value="{{ old('job.' . $index . '.job_name', $job->name) }}">
                                    </div>
                                    <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2">
                                        @foreach($job->job_size ?? [] as $subIndex => $size)
                                            <div class="job-size-column" style="width: 120px;" data-column-index="{{ $subIndex }}">
                                                @if($index === 0)
                                                    <input type="text" class="form-control form-control-sm mb-1" name="job[{{ $index }}][sizes][{{ $subIndex }}][size]" placeholder="Size" value="{{ old('job.' . $index . '.sizes.' . $subIndex . '.size', $size['size'] ?? '') }}">
                                                @endif
                                                <input type="text" class="form-control form-control-sm mb-1" name="job[{{ $index }}][sizes][{{ $subIndex }}][consumption]" placeholder="Consumption" value="{{ old('job.' . $index . '.sizes.' . $subIndex . '.consumption', $size['consumption'] ?? '') }}">
                                                <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="col-md-2">
                                        {{-- <button type="button" class="btn btn-primary btn-sm add-job-column btn-primary text-white">+ Add Column</button> --}}
                                        <button type="button" class="btn btn-danger btn-sm delete-job-row">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Trim & Accessory Details</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-trim-row">+ Add Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="trim-details-container">
                            @foreach($order->trim ?? [] as $index => $trim)
                                <div class="row trim-entry mb-3" data-row-index="{{ $index }}">
                                    <div class="col-md-2">
                                        <label class="form-label">Trim & Accessory For</label>
                                        {{-- <input type="text" class="form-control" name="trim[{{ $index }}][trim_name]" placeholder="Enter Trim Name" required value="{{ old('trim.' . $index . '.trim_name', $trim->name) }}"> --}}
                                        <select name="trim[{{ $index }}][trim_name]" required class="form-control" id="">
                                            @foreach (App\Models\Accessory::all() as $accessory)
                                                <option value="{{ $accessory->id }}" {{ old('trim.' . $index . '.trim_name', $trim->trim_name) == $accessory->id ? 'selected' : '' }}>{{ $accessory->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Details</label>
                                        <input type="text" class="form-control" name="trim[{{ $index }}][trim_details]" placeholder="Enter Trim Details" required value="{{ old('trim.' . $index . '.trim_details', $trim->trim_details) }}">
                                    </div>
                                    <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2">
                                        @foreach($trim->trim_size ?? [] as $subIndex => $size)
                                            <div class="trim-size-column" style="width: 120px;" data-column-index="{{ $subIndex }}">
                                                @if($index === 0)
                                                    <input type="text" class="form-control form-control-sm mb-1" name="trim[{{ $index }}][sizes][{{ $subIndex }}][size]" placeholder="Size" value="{{ old('trim.' . $index . '.sizes.' . $subIndex . '.size', $size['size'] ?? '') }}">
                                                @endif
                                                <input type="text" class="form-control form-control-sm mb-1" name="trim[{{ $index }}][sizes][{{ $subIndex }}][consumption]" placeholder="Consumption" value="{{ old('trim.' . $index . '.sizes.' . $subIndex . '.consumption', $size['consumption'] ?? '') }}">
                                                <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="col-md-2">
                                        {{-- <button type="button" class="btn btn-primary btn-sm add-trim-column btn-primary text-white">+ Add Column</button> --}}
                                        <button type="button" class="btn btn-danger btn-sm delete-trim-row">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 form-group">
                <label for="">Note</label>
                <textarea name="note" cols="10" rows="2" class="form-control" placeholder="Note....">{{ old('note', $order->note) }}</textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Variation Ratio</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-success text-white" id="add-variation-ratio">+ Add Column</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="variation-ratio-container">
                            @foreach(json_decode($order->variation_ratio ?? '[]', true) as $index => $variationRatio)
                                <div class="col-lg-3 variation-column">
                                    <div class="form-group">
                                        <label for="">Variation Ratio</label>
                                        <input type="text" name="variation_ratio[]" value="{{ old('variation_ratio.' . $index, $variationRatio) }}" class="form-control" placeholder="Variation Ratio">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-variation-column">X</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Variation Details</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-success text-white" id="add-variation-details">+ Add Column</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="variation-details-container">
                            @foreach(json_decode($order->variation_details ?? '[]', true) as $index => $variationDetails)
                                <div class="col-lg-3 variation-column">
                                    <div class="form-group">
                                        <label for="">Variation Details</label>
                                        <input type="text" name="variation_details[]" value="{{ old('variation_details.' . $index, $variationDetails) }}" class="form-control" placeholder="Variation Details">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-variation-column">X</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-0">
                <div class="button-group text-center">
                    <a href="{{ route('orders.index') }}" class="theme-btn border-btn m-2">{{ __('Cancel') }}</a>
                    <button class="theme-btn m-2 submitbtn">{{ __('Save') }}</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('css')
<style>
    .delete-product-row, .delete-fabric-row, .delete-job-row, .delete-trim-row, .delete-fabric-column, .delete-job-column, .delete-trim-column, .remove-variation-column {
        background-color: #dc3545;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 600;
        color: #fff;
        transition: all 0.3s ease;
    }
    .delete-product-row:hover, .delete-fabric-row:hover, .delete-job-row:hover, .delete-trim-row:hover, .delete-fabric-column:hover, .delete-job-column:hover, .delete-trim-column:hover, .remove-variation-column:hover {
        background-color: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .add-product-row, .add-fabric-row, .add-job-row, .add-trim-row, .add-fabric-column, .add-job-column, .add-trim-column, #add-variation-ratio, #add-variation-details {
        background-color: #28a745;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 600;
        color: #fff;
        transition: all 0.3s ease;
    }
    .add-product-row:hover, .add-fabric-row:hover, .add-job-row:hover, .add-trim-row:hover, .add-fabric-column:hover, .add-job-column:hover, .add-trim-column:hover, #add-variation-ratio:hover, #add-variation-details:hover {
        background-color: #218838;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .extra-fields {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-start;
    }
    .size-column, .job-size-column, .trim-size-column {
        display: inline-block;
        width: 120px;
        vertical-align: top;
    }
    .form-control-sm {
        font-size: 0.875rem;
        padding: 0.25rem 0.5rem;
    }
    .fabric-entry, .job-entry, .trim-entry {
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
    }
</style>
@endpush

@push('js')
<script src="{{ asset('assets/js/custom/booking.js') }}"></script>
<script>
$(document).on("click", '.submitbtn', function () {
    let form = $(this).closest('form');
    let formData = new FormData(form[0]);
    $.ajax({
        url: form.attr("action"),
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            console.log(response);
            toastr.success(response.message || 'Order updated successfully');
            if (response.redirect) {
                window.location.href = response.redirect;
            }
        },
        error: function (error) {
            console.log(error);
            toastr.error(error.responseJSON.message || 'An error occurred');
        }
    });
});

$(document).ready(function () {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded. Please include jQuery before this script.');
        return;
    }
    if (typeof toastr === 'undefined') {
        console.error('Toastr is not loaded. Please include Toastr library.');
        return;
    }

    // Add new row in product table
    $(document).on("click", ".add-product-row", function () {
        let rowCount = $("#order-product-table tbody tr.product-row").length;
        let newRow = `
            <tr class="product-row" data-row-index="${rowCount}">
                <td><input type="text" name="pro_code[]" class="form-control pro-code clear-input" required placeholder="Product code"></td>
                <td><input type="text" name="item_desc[]" class="form-control item-desc clear-input" placeholder="Item description"></td>
                <td><input type="text" name="size[]" class="form-control size-input clear-input" placeholder="Size"></td>
                <td><input type="number" name="qty[]" class="form-control count-length qty-input" data-length="0" required placeholder="Qty"></td>
                <td><input type="number" name="unit_price[]" step="any" class="form-control count-length unit-price-input" data-length="0" required placeholder="Unit price"></td>
                <td><input type="number" name="total_price[]" class="form-control total-price-input" placeholder="Total price" readonly data-length="0" value="0"></td>
                <td><button type="button" class="btn btn-danger btn-sm delete-product-row">Delete</button></td>
            </tr>`;
        $("#order-product-table tbody .total").before(newRow);
        syncFabricColumns();
        syncJobColumns();
        syncTrimColumns();
        updateGrandTotals();
    });

    // Update total price on qty or unit price change
    $(document).on("input", ".qty-input, .unit-price-input", function () {
        let $row = $(this).closest('tr');
        let qty = parseFloat($row.find('.qty-input').val()) || 0;
        let unitPrice = parseFloat($row.find('.unit-price-input').val()) || 0;
        let totalPrice = qty * unitPrice;
        $row.find('.total-price-input').val(totalPrice.toFixed(2));
        updateGrandTotals();
    });

    // Update grand totals for qty, unit price, and total price
    function updateGrandTotals() {
        let totalQty = 0;
        let totalUnitPrice = 0;
        let totalPrice = 0;

        $("#order-product-table tbody tr.product-row").each(function () {
            let qty = parseFloat($(this).find('.qty-input').val()) || 0;
            let unitPrice = parseFloat($(this).find('.unit-price-input').val()) || 0;
            let total = parseFloat($(this).find('.total-price-input').val()) || 0;
            totalQty += qty;
            totalUnitPrice += unitPrice;
            totalPrice += total;
        });

        $(".total-qty").text(totalQty.toFixed(2));
        $(".total-unit-price").text(totalUnitPrice.toFixed(2));
        $(".final-total-price").text(totalPrice.toFixed(2));
    }

    // Remove product row
    $(document).on("click", ".delete-product-row", function () {
        $(this).closest('tr').remove();
        syncFabricColumns();
        syncJobColumns();
        syncTrimColumns();
        updateGrandTotals();
    });

    // Add new fabric row
    $("#add-fabric-row").on("click", function () {
        let rowCount = $("#fabric-details-container .fabric-entry").length;
        let newRow = `
            <div class="row fabric-entry mb-3" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Fabrics For</label>
                    <select name="fabric[${rowCount}][fabric_for]" required class="form-control">
                        @foreach ($Materials as $Materialss)
                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fabric Name</label>
                    <input type="text" class="form-control" name="fabric[${rowCount}][fabric_name]" placeholder="Enter Fabrics Details" required>
                </div>
                <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2"></div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm delete-fabric-row">Remove</button>
                </div>
            </div>`;
        $("#fabric-details-container").append(newRow);
        syncFabricColumns();
    });

    // Remove fabric row
    $(document).on("click", ".delete-fabric-row", function () {
        $(this).closest(".fabric-entry").remove();
        reindexFabricRows();
        syncFabricColumns();
    });

    // Add new column in fabric row
    $(document).on("click", ".add-fabric-column", function () {
        let $row = $(this).closest(".fabric-entry");
        let rowIndex = parseInt($row.attr("data-row-index"));
        let $extraFields = $row.find(".extra-fields");
        let columnCount = $extraFields.find(".size-column").length;
        let isFirstRow = rowIndex === 0;

        let newField = `
            <div class="size-column" style="width: 120px;" data-column-index="${columnCount}">
                ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="fabric[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">` : ''}
                <input type="text" class="form-control form-control-sm mb-1" name="fabric[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
            </div>`;
        $extraFields.append(newField);
        syncFabricColumns();
    });

    // Remove column in fabric row
    $(document).on("click", ".delete-fabric-column", function () {
        $(this).closest(".size-column").remove();
        reindexFabricRows();
        syncFabricColumns();
    });

    // Sync fabric columns with product table sizes
    function syncFabricColumns() {
        let productRows = $("#order-product-table tbody tr.product-row");
        let productSizes = productRows.map(function () {
            return $(this).find('input[name="size[]"]').val() || "Size " + ($(this).index() + 1);
        }).get();

        $("#fabric-details-container .fabric-entry").each(function (index) {
            let $row = $(this);
            let $extraFields = $row.find(".extra-fields");
            let isFirstRow = index === 0;
            let existingSizes = $row.find(".size-column").map(function () {
                return {
                    size: $(this).find('input[name*="[size]"]').val() || '',
                    consumption: $(this).find('input[name*="[consumption]"]').val() || ''
                };
            }).get();

            $extraFields.empty();
            productSizes.forEach(function (sizeValue, i) {
                let consumptionValue = existingSizes[i] ? existingSizes[i].consumption : '';
                let newField = `
                    <div class="size-column" style="width: 120px;" data-column-index="${i}">
                        ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="fabric[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">` : ''}
                        <input type="text" class="form-control form-control-sm mb-1" name="fabric[${index}][sizes][${i}][consumption]" value="${consumptionValue}" placeholder="Consumption">
                        <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                    </div>`;
                $extraFields.append(newField);
            });
        });
    }

    // Reindex fabric rows and columns
    function reindexFabricRows() {
        $("#fabric-details-container .fabric-entry").each(function (index) {
            $(this).attr("data-row-index", index);
            $(this).find('select[name*="fabric_for"]').attr("name", `fabric[${index}][fabric_for]`);
            $(this).find('input[name*="fabric_name"]').attr("name", `fabric[${index}][fabric_name]`);
            $(this).find('.extra-fields .size-column').each(function (subIndex) {
                let isFirstRow = index === 0;
                $(this).attr("data-column-index", subIndex);
                if (isFirstRow) {
                    $(this).find('input[name*="[size]"]').attr("name", `fabric[${index}][sizes][${subIndex}][size]`);
                }
                $(this).find('input[name*="[consumption]"]').attr("name", `fabric[${index}][sizes][${subIndex}][consumption]`);
            });
        });
    }

    // Add new job row
    $("#add-job-row").on("click", function () {
        let rowCount = $("#job-details-container .job-entry").length;
        let newRow = `
            <div class="row job-entry mb-3" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Job For</label>
                    <select name="job[${rowCount}][job_for]" required class="form-control">
                        @foreach ($Materials2 as $Materialss)
                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Job Name</label>
                    <input type="text" class="form-control" name="job[${rowCount}][job_name]" placeholder="Enter Job Details" required>
                </div>
                <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2"></div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm delete-job-row">Remove</button>
                </div>
            </div>`;
        $("#job-details-container").append(newRow);
        syncJobColumns();
    });

    // Remove job row
    $(document).on("click", ".delete-job-row", function () {
        $(this).closest(".job-entry").remove();
        reindexJobRows();
        syncJobColumns();
    });

    // Add new column in job row
    $(document).on("click", ".add-job-column", function () {
        let $row = $(this).closest(".job-entry");
        let rowIndex = parseInt($row.attr("data-row-index"));
        let $extraFields = $row.find(".extra-fields");
        let columnCount = $extraFields.find(".job-size-column").length;
        let isFirstRow = rowIndex === 0;

        let newField = `
            <div class="job-size-column" style="width: 120px;" data-column-index="${columnCount}">
                ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="job[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">` : ''}
                <input type="text" class="form-control form-control-sm mb-1" name="job[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
            </div>`;
        $extraFields.append(newField);
        syncJobColumns();
    });

    // Remove column in job row
    $(document).on("click", ".delete-job-column", function () {
        $(this).closest(".job-size-column").remove();
        reindexJobRows();
        syncJobColumns();
    });

    // Sync job columns with product table sizes
    function syncJobColumns() {
        let productRows = $("#order-product-table tbody tr.product-row");
        let productSizes = productRows.map(function () {
            return $(this).find('input[name="size[]"]').val() || "Size " + ($(this).index() + 1);
        }).get();

        $("#job-details-container .job-entry").each(function (index) {
            let $row = $(this);
            let $extraFields = $row.find(".extra-fields");
            let isFirstRow = index === 0;
            let existingSizes = $row.find(".job-size-column").map(function () {
                return {
                    size: $(this).find('input[name*="[size]"]').val() || '',
                    consumption: $(this).find('input[name*="[consumption]"]').val() || ''
                };
            }).get();

            $extraFields.empty();
            productSizes.forEach(function (sizeValue, i) {
                let consumptionValue = existingSizes[i] ? existingSizes[i].consumption : '';
                let newField = `
                    <div class="job-size-column" style="width: 120px;" data-column-index="${i}">
                        ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="job[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">` : ''}
                        <input type="text" class="form-control form-control-sm mb-1" name="job[${index}][sizes][${i}][consumption]" value="${consumptionValue}" placeholder="Consumption">
                        <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                    </div>`;
                $extraFields.append(newField);
            });
        });
    }

    // Reindex job rows and columns
    function reindexJobRows() {
        $("#job-details-container .job-entry").each(function (index) {
            $(this).attr("data-row-index", index);
            $(this).find('select[name*="job_for"]').attr("name", `job[${index}][job_for]`);
            $(this).find('input[name*="job_name"]').attr("name", `job[${index}][job_name]`);
            $(this).find('.extra-fields .job-size-column').each(function (subIndex) {
                let isFirstRow = index === 0;
                $(this).attr("data-column-index", subIndex);
                if (isFirstRow) {
                    $(this).find('input[name*="[size]"]').attr("name", `job[${index}][sizes][${subIndex}][size]`);
                }
                $(this).find('input[name*="[consumption]"]').attr("name", `job[${index}][sizes][${subIndex}][consumption]`);
            });
        });
    }

    // Add new trim row
    $("#add-trim-row").on("click", function () {
        let rowCount = $("#trim-details-container .trim-entry").length;
        let newRow = `
            <div class="row trim-entry mb-3" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Trim & Accessory For</label>
                    <select name="trim[${rowCount}][trim_name]" required class="form-control" id="">
                                            @foreach (App\Models\Accessory::all() as $accessory)
                                                <option value="{{ $accessory->id }}">{{ $accessory->name }}</option>
                                            @endforeach
                                        </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Details</label>
                    <input type="text" class="form-control" name="trim[${rowCount}][trim_details]" placeholder="Enter Trim Details" required>
                </div>
                <div class="col-md-5 extra-fields d-flex flex-row flex-wrap gap-2"></div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm delete-trim-row">Remove</button>
                </div>
            </div>`;
        $("#trim-details-container").append(newRow);
        syncTrimColumns();
    });

    // Remove trim row
    $(document).on("click", ".delete-trim-row", function () {
        $(this).closest(".trim-entry").remove();
        reindexTrimRows();
        syncTrimColumns();
    });

    // Add new column in trim row
    $(document).on("click", ".add-trim-column", function () {
        let $row = $(this).closest(".trim-entry");
        let rowIndex = parseInt($row.attr("data-row-index"));
        let $extraFields = $row.find(".extra-fields");
        let columnCount = $extraFields.find(".trim-size-column").length;
        let isFirstRow = rowIndex === 0;

        let newField = `
            <div class="trim-size-column" style="width: 120px;" data-column-index="${columnCount}">
                ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="trim[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">` : ''}
                <input type="text" class="form-control form-control-sm mb-1" name="trim[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
            </div>`;
        $extraFields.append(newField);
        syncTrimColumns();
    });

    // Remove column in trim row
    $(document).on("click", ".delete-trim-column", function () {
        $(this).closest(".trim-size-column").remove();
        reindexTrimRows();
        syncTrimColumns();
    });

    // Sync trim columns with product table sizes
    function syncTrimColumns() {
        let productRows = $("#order-product-table tbody tr.product-row");
        let productSizes = productRows.map(function () {
            return $(this).find('input[name="size[]"]').val() || "Size " + ($(this).index() + 1);
        }).get();

        $("#trim-details-container .trim-entry").each(function (index) {
            let $row = $(this);
            let $extraFields = $row.find(".extra-fields");
            let isFirstRow = index === 0;
            let existingSizes = $row.find(".trim-size-column").map(function () {
                return {
                    size: $(this).find('input[name*="[size]"]').val() || '',
                    consumption: $(this).find('input[name*="[consumption]"]').val() || ''
                };
            }).get();

            $extraFields.empty();
            productSizes.forEach(function (sizeValue, i) {
                let consumptionValue = existingSizes[i] ? existingSizes[i].consumption : '';
                let newField = `
                    <div class="trim-size-column" style="width: 120px;" data-column-index="${i}">
                        ${isFirstRow ? `<input type="text" class="form-control form-control-sm mb-1" name="trim[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">` : ''}
                        <input type="text" class="form-control form-control-sm mb-1" name="trim[${index}][sizes][${i}][consumption]" value="${consumptionValue}" placeholder="Consumption">
                        <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                    </div>`;
                $extraFields.append(newField);
            });
        });
    }

    // Reindex trim rows and columns
    function reindexTrimRows() {
        $("#trim-details-container .trim-entry").each(function (index) {
            $(this).attr("data-row-index", index);
            $(this).find('input[name*="trim_name"]').attr("name", `trim[${index}][trim_name]`);
            $(this).find('input[name*="trim_details"]').attr("name", `trim[${index}][trim_details]`);
            $(this).find('.extra-fields .trim-size-column').each(function (subIndex) {
                let isFirstRow = index === 0;
                $(this).attr("data-column-index", subIndex);
                if (isFirstRow) {
                    $(this).find('input[name*="[size]"]').attr("name", `trim[${index}][sizes][${subIndex}][size]`);
                }
                $(this).find('input[name*="[consumption]"]').attr("name", `trim[${index}][sizes][${subIndex}][consumption]`);
            });
        });
    }

    // Add variation ratio column
    $("#add-variation-ratio").on("click", function () {
        let columnCount = $("#variation-ratio-container .variation-column").length;
        let newColumn = `
            <div class="col-lg-3 variation-column">
                <div class="form-group">
                    <label for="">Variation Ratio</label>
                    <input type="text" name="variation_ratio[]" class="form-control" placeholder="Variation Ratio">
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-variation-column">X</button>
            </div>`;
        $("#variation-ratio-container").append(newColumn);
    });

    // Remove variation ratio column
    $(document).on("click", ".remove-variation-column", function () {
        $(this).closest(".variation-column").remove();
    });

    // Add variation details column
    $("#add-variation-details").on("click", function () {
        let columnCount = $("#variation-details-container .variation-column").length;
        let newColumn = `
            <div class="col-lg-3 variation-column">
                <div class="form-group">
                    <label for="">Variation Details</label>
                    <input type="text" name="variation_details[]" class="form-control" placeholder="Variation Details">
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-variation-column">X</button>
            </div>`;
        $("#variation-details-container").append(newColumn);
    });

    // Sync columns on page load
    syncFabricColumns();
    syncJobColumns();
    syncTrimColumns();
    updateGrandTotals();

    // Form validation before submission
    $('.ajaxform_instant_reload000').on('submit', function (e) {
        let valid = true;
        $('#fabric-details-container .fabric-entry').each(function () {
            let $row = $(this);
            let fabricFor = $row.find('select[name*="fabric_for"]').val();
            let fabricName = $row.find('input[name*="fabric_name"]').val();
            if (fabricFor && !fabricName) {
                toastr.error('Please provide a fabric name for all fabric entries.');
                valid = false;
            }
        });
        if (!valid) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
