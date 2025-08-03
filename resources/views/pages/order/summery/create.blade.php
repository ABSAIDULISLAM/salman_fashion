<div class="table-header">
    <h4>{{ __('Add New order') }}</h4>
</div>
<div class="order-form-section">
    <form action="{{ route('orders.store') }}" method="post" enctype="multipart/form-data" class="ajaxform-instant-reload">
        @csrf
        <div class="row">
            <div class="col-lg-4 mt-2 order-lg-last">
                <div class="order-management-image">
                    <label><b>{{ __('Upload Item Image') }}</b></label>
                    <label for="upload-image" class="upload-img">
                        <input type="file" name="image" id="upload-image" accept="image/*"
                            class="d-none file-input-change" data-id="preview-image">
                        <i><img src="{{ asset('assets/images/icons/upload.png') }}" id="preview-image"
                                class="img-preview"></i>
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
                                @foreach ($parties as $party)
                                    <option value="{{ $party->id }}">{{ $party->name }}
                                        ({{ optional($party->user)->phone }})</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <a href="{{ route('parties.create') }}" class="modal-btn-ctg input-group-text"><i
                                        class="fal fa-plus"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-2 {{ auth()->user()->role == 'merchandiser' ? 'd-none' : '' }}">
                        <label class="table-select-label">{{ __('Merchandiser name') }}</label>
                        <div class="input-group">
                            <select name="merchandiser_id" class="form-control table-select remove-bg-table-select">
                                <option value="">{{ __('Select a Merchandiser') }}</option>
                                @foreach ($merchandisers as $merchandiser)
                                    <option value="{{ $merchandiser->id }}">{{ $merchandiser->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <a href="{{ route('users.create', ['users' => 'merchandiser']) }}"
                                    class="modal-btn-ctg input-group-text"><i class="fal fa-plus"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{ __('Order No.') }}</label>
                        <input type="text" name="order_no" required value="{{ $order_no ?? '' }}"
                            class="form-control" placeholder="Enter Order No.">
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{ __('Order Title') }}</label>
                        <input type="text" name="title" required class="form-control"
                            placeholder="Enter Order Title">
                    </div>

                    {{-- <div class="col-lg-6 mt-2">
                        <label>{{ __('Order Description') }}</label>
                        <input type="text" name="description" class="form-control"
                            placeholder="Enter Order Description">
                    </div> --}}
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Event') }}</label>
                        <input type="text" name="season" class="form-control" placeholder="Enter Event">
                    </div>
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Negotiation Period') }}</label>
                        <input type="text" name="invoice_details[negotiation]" class="form-control" placeholder="15 Days">
                    </div>
                    <div class="col-lg-4 mt-2">
                        <label>{{ __('Order Date') }}</label>
                        <input type="date" name="invoice_details[order_date]" value="{{ now()->format('Y-m-d') }}"
                            class="form-control" placeholder="Order Date">
                    </div>
                </div>
            </div>
        </div>
        <div class="row new-order-wrapper">
            <div class="col-lg-4 mt-2">
                <label>{{ __('Delivery Date') }}</label>
                <input type="date" name="delevery_date" required class="form-control"
                    placeholder="Enter Delivery Date">
            </div>
            <div class="col-lg-4 mt-2">
                <label>{{ __('Expiry Date') }}</label>
                <input type="date" name="invoice_details[expire_date]" value="{{ now()->format('Y-m-d') }}"
                    class="form-control" placeholder="Expiry Date">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Remarks') }}</label>
                <input type="text" name="invoice_details[remarks]" class="form-control" placeholder="Remarks">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Design Number') }}</label>
                <input type="text" name="design_number" class="form-control" placeholder="Design Number">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Designer Name') }}</label>
                <input type="text" name="designer_name" class="form-control" placeholder="Designer Name">
            </div>

            <div class="col-lg-4 mt-2">
                <label>{{ __('Requisition Number') }}</label>
                <input type="text" name="requisition_number" class="form-control"
                    placeholder="Requisition Number">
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
                            <!-- Default Product Row -->
                            <tr class="product-row" data-row-index="0">
                                <td><input type="text" name="pro_code[]" class="form-control pro-code clear-input"
                                        required placeholder="Product code"></td>
                                <td><input type="text" name="item_desc[]"
                                        class="form-control item-desc clear-input" placeholder="Item description">
                                </td>
                                <td><input type="text" name="size[]" class="form-control size-input clear-input"
                                        placeholder="Size"></td>
                                <td><input type="number" name="qty[]" class="form-control count-length qty-input"
                                        data-length="0" required placeholder="Qty"></td>
                                <td><input type="number" name="unit_price[]"
                                        class="form-control count-length unit-price-input" data-length="0" step="any" required
                                        placeholder="Unit price"></td>
                                <td><input type="number" name="total_price[]" class="form-control total-price-input"
                                        placeholder="Total price" readonly data-length="0" value="0"></td>
                                <td><button type="button"
                                        class="btn btn-danger btn-sm delete-product-row">Delete</button></td>
                            </tr>
                            <tr class="position-relative">
                                <td colspan="7" class="text-end">
                                    <button type="button" class="btn btn-success btn-sm add-product-row">
                                        <i class="fas fa-plus"></i> Add New
                                    </button>
                                </td>
                            </tr>
                            <tr class="total">
                                <td colspan="3">
                                    <h6 class="text-end">Grand Total</h6>
                                </td>
                                <td>
                                    <h6 class="total-qty">0</h6>
                                </td>
                                <td>
                                    <h6 class="total-unit-price">0</h6>
                                </td>
                                <td>
                                    <h6 class="final-total-price">0</h6>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <label for="">Design Instruction</label>
                <textarea name="design_instraction" cols="30" rows="3" placeholder="Design Instruction"
                    class="form-control"></textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <label for="">Merchandising Note</label>
                <textarea name="mearchandising_note" cols="30" rows="3" placeholder="Merchandising Note"
                    class="form-control"></textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Fabric Details</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-fabric-row">+
                                Add Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="fabric-details-container">
                            <!-- First Row -->
                            <div class="row fabric-entry" data-row-index="0">
                                <div class="col-md-2">
                                    <label class="form-label">Fabrics For</label>
                                    <select name="fabric[0][fabric_for]"  class="form-control">
                                        @foreach ($Materials as $Materialss)
                                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fabric Name</label>
                                    <input type="text" class="form-control" name="fabric[0][fabric_name]"
                                        placeholder="Enter Fabrics Details" >
                                </div>
                                <div class="col-md-5 d-flex gap-2 extra-fields">
                                </div>
                                <div class="col-md-2">
                                    <button type="button"
                                        class="btn btn-danger btn-sm delete-fabric-row">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Job Sequence</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-job-row">+ Add
                                Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="job-details-container">
                            <!-- First Row -->
                            <div class="row job-entry" data-row-index="0">
                                <div class="col-md-2">
                                    <label class="form-label">Job For</label>
                                    <select name="job[0][job_for]"  class="form-control">
                                        @foreach ($Materials2 as $Materialss)
                                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Job Name</label>
                                    <input type="text" class="form-control" name="job[0][job_name]"
                                        placeholder="Enter Job Details" >
                                </div>
                                <div class="col-md-5 d-flex gap-2 extra-fields">
                                    <!-- Sizes will be dynamically added here -->
                                </div>
                                <div class="col-md-2">
                                    {{-- <button type="button"
                                        class="btn btn-primary btn-sm add-job-column btn-primary text-white">+ Add
                                        Column</button> --}}
                                    <button type="button"
                                        class="btn btn-danger btn-sm delete-job-row">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Trim & Accessory Details</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="add-trim-row">+ Add
                                Row</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="trim-details-container">
                            <!-- First Row -->
                            <div class="row trim-entry" data-row-index="0">
                                <div class="col-md-2">
                                    <label class="form-label">Trim & Accessory For</label>
                                    {{-- <input type="text" class="form-control" name="trim[0][trim_name]"
                                        placeholder="Enter Trim Name" required> --}}
                                        <select name="trim[0][trim_name]" required class="form-control" id="">
                                            @foreach (App\Models\Accessory::all() as $accessory)
                                                <option value="{{ $accessory->id }}">{{ $accessory->name }}</option>
                                            @endforeach
                                        </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Details</label>
                                    <input type="text" class="form-control" name="trim[0][trim_details]"
                                        placeholder="Enter Trim Details" >
                                </div>
                                <div class="col-md-5 d-flex gap-2 extra-fields">
                                    <!-- Sizes will be dynamically added here -->
                                </div>
                                <div class="col-md-2">
                                    {{-- <button type="button"
                                        class="btn btn-primary btn-sm add-trim-column btn-primary text-white">+ Add
                                        Column</button> --}}
                                    <button type="button"
                                        class="btn btn-danger btn-sm delete-trim-row">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 form-group">
                <label for="">Note</label>
                <textarea name="note" cols="10" rows="2" class="form-control" placeholder="Note...."></textarea>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Variation Ratio</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-success text-white"
                                id="add-variation-ratio">+ Add Column</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="variation-ratio-container">
                            <div class="col-lg-3 variation-column">
                                <div class="form-group">
                                    <label for="">Variation Ratio</label>
                                    <input type="text" name="variation_ratio[]" class="form-control"
                                        placeholder="Variation Ratio">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Variation Details</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-success text-white"
                                id="add-variation-details">+ Add Column</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="variation-details-container">
                            <div class="col-lg-3 variation-column">
                                <div class="form-group">
                                    <label for="">Variation Details</label>
                                    <input type="text" name="variation_details[]" class="form-control"
                                        placeholder="Variation Details">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-0">
                <div class="button-group text-center">
                    <a href="{{ route('orders.index') }}" class="theme-btn border-btn m-2">{{ __('Cancel') }}</a>
                    <button type="submit" class="theme-btn m-2 submit-btn">{{ __('Save') }}</button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .delete-product-row,
    .delete-fabric-row,
    .delete-job-row,
    .delete-trim-row,
    .delete-fabric-column,
    .delete-job-column,
    .delete-trim-column {
        background-color: #dc3545;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 600;
        color: #fff;
        transition: all 0.3s ease;
    }

    .delete-product-row:hover,
    .delete-fabric-row:hover,
    .delete-job-row:hover,
    .delete-trim-row:hover,
    .delete-fabric-column:hover,
    .delete-job-column:hover,
    .delete-trim-column:hover {
        background-color: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<script>
    $(document).ready(function() {
        // Initialize grand totals on page load
        updateGrandTotals();

        // Add new row in product table
        $(document).on("click", ".add-product-row", function() {
            let rowCount = $("#order-product-table tbody tr.product-row").length;
            let newRow = `
            <tr class="product-row" data-row-index="${rowCount}">
                <td><input type="text" name="pro_code[]" class="form-control pro-code clear-input" required placeholder="Product code"></td>
                <td><input type="text" name="item_desc[]" class="form-control item-desc clear-input" placeholder="Item description"></td>
                <td><input type="text" name="size[]" class="form-control size-input clear-input" placeholder="Size"></td>
                <td><input type="number" name="qty[]" class="form-control count-length qty-input" data-length="0" required placeholder="Qty"></td>
                <td><input type="text" name="unit_price[]" class="form-control count-length unit-price-input" data-length="0" step="any" required placeholder="Unit price"></td>
                <td><input type="number" name="total_price[]" class="form-control total-price-input" placeholder="Total price" readonly data-length="0" value="0"></td>
                <td><button type="button" class="btn btn-danger btn-sm delete-product-row">Delete</button></td>
            </tr>`;
            $("#order-product-table tbody .total").before(newRow);
            syncFabricColumns();
            syncJobColumns();
            syncTrimColumns();
            updateGrandTotals();
            console.log("New Product Row Added - Row Index:", rowCount);
        });

        // Update total price and grand totals on qty or unit price change
        $(document).on("input", ".qty-input, .unit-price-input", function() {
            let $row = $(this).closest('tr');
            let qty = parseFloat($row.find('.qty-input').val()) || 0;
            let unitPrice = parseFloat($row.find('.unit-price-input').val()) || 0;
            let totalPrice = qty * unitPrice;
            $row.find('.total-price-input').val(totalPrice.toFixed(2));
            updateGrandTotals();
            console.log("Updated row total price:", totalPrice);
        });

        // Remove product row and update grand totals
        $(document).on("click", ".delete-product-row", function() {
            $(this).closest('tr').remove();
            syncFabricColumns();
            syncJobColumns();
            syncTrimColumns();
            updateGrandTotals();
            console.log("Removed product row");
        });

        // Grand Total Calculation
        function updateGrandTotals() {
            let totalQty = 0;
            let totalUnitPrice = 0;
            let totalPrice = 0;

            $("#order-product-table tbody tr.product-row").each(function() {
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

            console.log("Grand Totals Updated - Qty:", totalQty, "Unit Price:", totalUnitPrice, "Total Price:",
                totalPrice);
        }

        // Add new fabric row
        $("#add-fabric-row").on("click", function() {
            let rowCount = $("#fabric-details-container .fabric-entry").length;
            let newRow = `
            <div class="row fabric-entry" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Fabrics For</label>
                    <select name="fabric[${rowCount}][fabric_for]"  class="form-control">
                        @foreach ($Materials as $Materialss)
                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fabric Name</label>
                    <input type="text" class="form-control" name="fabric[${rowCount}][fabric_name]" placeholder="Enter Fabrics Details" >
                </div>
                <div class="col-md-5 d-flex gap-2 extra-fields"></div>
                <div class="col-md-2">

                    <button type="button" class="btn btn-danger btn-sm delete-fabric-row">Remove</button>
                </div>
            </div>`;
            $("#fabric-details-container").append(newRow);
            syncFabricColumns();
            console.log(`Added new fabric row ${rowCount}`);
        });

        // Remove fabric row
        $(document).on("click", ".delete-fabric-row", function() {
            $(this).closest(".fabric-entry").remove();
            reindexFabricRows();
            syncFabricColumns();
            console.log("Removed fabric row and reindexed");
        });

        // Add new column in fabric row
        $(document).on("click", ".add-fabric-column", function() {
            let $row = $(this).closest(".fabric-entry");
            let rowIndex = parseInt($row.attr("data-row-index"));
            let $extraFields = $row.find(".extra-fields");
            let columnCount = $extraFields.find(".size-column, .consumption-column").length;
            let isFirstRow = rowIndex === 0;

            let newField = isFirstRow ?
                `
                <div class="d-flex flex-column size-column" data-column-index="${columnCount}">
                    <input type="text" class="form-control form-control-sm" name="fabric[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">
                    <input type="text" class="form-control form-control-sm" name="fabric[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                </div>` :
                `
                <div class="d-flex flex-column consumption-column" data-column-index="${columnCount}">
                    <input type="hidden" name="fabric[${rowIndex}][sizes][${columnCount}][size]" value="">
                    <input type="text" class="form-control form-control-sm" name="fabric[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                </div>`;
            $extraFields.append(newField);
            syncFabricColumns(); // Re-sync to populate hidden size fields
            console.log(`Added column to fabric row ${rowIndex}, column index: ${columnCount}`);
        });

        // Remove column in fabric row
        $(document).on("click", ".delete-fabric-column", function() {
            $(this).closest(".size-column, .consumption-column").remove();
            reindexFabricRows();
            syncFabricColumns();
            console.log("Removed fabric column and reindexed");
        });

        // Sync fabric columns with product table sizes
        function syncFabricColumns() {
            let productRows = $("#order-product-table tbody tr.product-row");
            $("#fabric-details-container .fabric-entry").each(function(index) {
                let $row = $(this);
                let $extraFields = $row.find(".extra-fields");
                let isFirstRow = index === 0;

                // Clear existing columns
                $extraFields.empty();

                // Add columns based on product table sizes
                productRows.each(function(i) {
                    let productRowIndex = parseInt($(this).data("row-index"));
                    let sizeValue = $(this).find('input[name="size[]"]').val() || "Size";
                    let newField = isFirstRow ?
                        `
                        <div class="d-flex flex-column size-column" data-column-index="${i}">
                            <input type="text" class="form-control form-control-sm" name="fabric[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">
                            <input type="text" class="form-control form-control-sm" name="fabric[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                        </div>` :
                        `
                        <div class="d-flex flex-column consumption-column" data-column-index="${i}">
                            <input type="hidden" name="fabric[${index}][sizes][${i}][size]" value="${sizeValue}">
                            <input type="text" class="form-control form-control-sm" name="fabric[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-fabric-column">X</button>
                        </div>`;
                    $extraFields.append(newField);
                });
            });
            console.log("Synced fabric columns with product table sizes");
        }

        // Reindex fabric rows and columns
        function reindexFabricRows() {
            $("#fabric-details-container .fabric-entry").each(function(index) {
                $(this).attr("data-row-index", index);
                $(this).find('select[name*="fabric_for"]').attr("name", `fabric[${index}][fabric_for]`);
                $(this).find('input[name*="fabric_name"]').attr("name", `fabric[${index}][fabric_name]`);
                $(this).find('.extra-fields .size-column, .extra-fields .consumption-column').each(
                    function(subIndex) {
                        let isFirstRow = index === 0;
                        $(this).attr("data-column-index", subIndex);
                        if (isFirstRow) {
                            $(this).find('input[name*="size"]').attr("name", `fabric[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name", `fabric[${index}][sizes][${subIndex}][consumption]`);
                        } else {
                            $(this).find('input[name*="size"]').attr("name", `fabric[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name", `fabric[${index}][sizes][${subIndex}][consumption]`);
                        }
                    });
            });
        }

        // Sync fabric columns on size change
        $(document).on("keyup", 'input[name="size[]"]', function() {
            syncFabricColumns();
            syncJobColumns();
            syncTrimColumns();
        });

        // Add new job row
        $("#add-job-row").on("click", function() {
            let rowCount = $("#job-details-container .job-entry").length;
            let newRow = `
            <div class="row job-entry" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Job For</label>
                    <select name="job[${rowCount}][job_for]"  class="form-control">
                        @foreach ($Materials2 as $Materialss)
                            <option value="{{ $Materialss->name }}">{{ $Materialss->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Job Name</label>
                    <input type="text" class="form-control" name="job[${rowCount}][job_name]" placeholder="Enter Job Details" >
                </div>
                <div class="col-md-5 d-flex gap-2 extra-fields"></div>
                <div class="col-md-2">

                    <button type="button" class="btn btn-danger btn-sm delete-job-row">Remove</button>
                </div>
            </div>`;
            $("#job-details-container").append(newRow);
            syncJobColumns();
            console.log(`Added new job row ${rowCount}`);
        });

        // Remove job row
        $(document).on("click", ".delete-job-row", function() {
            $(this).closest(".job-entry").remove();
            reindexJobRows();
            syncJobColumns();
            console.log("Removed job row and reindexed");
        });

        // Add new column in job row
        $(document).on("click", ".add-job-column", function() {
            let $row = $(this).closest(".job-entry");
            let rowIndex = parseInt($row.attr("data-row-index"));
            let $extraFields = $row.find(".extra-fields");
            let columnCount = $extraFields.find(".job-size-column, .job-consumption-column").length;
            let isFirstRow = rowIndex === 0;

            let newField = isFirstRow ?
                `
                <div class="d-flex flex-column job-size-column" data-column-index="${columnCount}">
                    <input type="text" class="form-control form-control-sm" name="job[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">
                    <input type="text" class="form-control form-control-sm" name="job[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                </div>` :
                `
                <div class="d-flex flex-column job-consumption-column" data-column-index="${columnCount}">
                    <input type="hidden" name="job[${rowIndex}][sizes][${columnCount}][size]" value="">
                    <input type="text" class="form-control form-control-sm" name="job[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                </div>`;
            $extraFields.append(newField);
            syncJobColumns(); // Re-sync to populate hidden size fields
            console.log(`Added column to job row ${rowIndex}, column index: ${columnCount}`);
        });

        // Remove column in job row
        $(document).on("click", ".delete-job-column", function() {
            $(this).closest(".job-size-column, .job-consumption-column").remove();
            reindexJobRows();
            syncJobColumns();
            console.log("Removed job column and reindexed");
        });

        // Sync job columns with product table sizes
        function syncJobColumns() {
            let productRows = $("#order-product-table tbody tr.product-row");
            $("#job-details-container .job-entry").each(function(index) {
                let $row = $(this);
                let $extraFields = $row.find(".extra-fields");
                let isFirstRow = index === 0;

                $extraFields.empty();
                productRows.each(function(i) {
                    let productRowIndex = parseInt($(this).data("row-index"));
                    let sizeValue = $(this).find('input[name="size[]"]').val() || "Size";
                    let newField = isFirstRow ?
                        `
                        <div class="d-flex flex-column job-size-column" data-column-index="${i}">
                            <input type="text" class="form-control form-control-sm" name="job[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">
                            <input type="text" class="form-control form-control-sm" name="job[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                        </div>` :
                        `
                        <div class="d-flex flex-column job-consumption-column" data-column-index="${i}">
                            <input type="hidden" name="job[${index}][sizes][${i}][size]" value="${sizeValue}">
                            <input type="text" class="form-control form-control-sm" name="job[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-job-column">X</button>
                        </div>`;
                    $extraFields.append(newField);
                });
            });
            console.log("Synced job columns with product table sizes");
        }

        // Reindex job rows and columns
        function reindexJobRows() {
            $("#job-details-container .job-entry").each(function(index) {
                $(this).attr("data-row-index", index);
                $(this).find('select[name*="job_for"]').attr("name", `job[${index}][job_for]`);
                $(this).find('input[name*="job_name"]').attr("name", `job[${index}][job_name]`);
                $(this).find('.extra-fields .job-size-column, .extra-fields .job-consumption-column')
                    .each(function(subIndex) {
                        let isFirstRow = index === 0;
                        $(this).attr("data-column-index", subIndex);
                        if (isFirstRow) {
                            $(this).find('input[name*="size"]').attr("name",
                                `job[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name",
                                `job[${index}][sizes][${subIndex}][consumption]`);
                        } else {
                            $(this).find('input[name*="size"]').attr("name",
                                `job[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name",
                                `job[${index}][sizes][${subIndex}][consumption]`);
                        }
                    });
            });
        }

        // Add new trim row
        $("#add-trim-row").on("click", function() {
            let rowCount = $("#trim-details-container .trim-entry").length;
            let newRow = `
            <div class="row trim-entry" data-row-index="${rowCount}">
                <div class="col-md-2">
                    <label class="form-label">Trim & Accessory For</label>
                    <select name="trim[${rowCount}][trim_name]"  class="form-control" id="">
                                            @foreach (App\Models\Accessory::all() as $accessory)
                                                <option value="{{ $accessory->id }}">{{ $accessory->name }}</option>
                                            @endforeach
                                        </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Details</label>
                    <input type="text" class="form-control" name="trim[${rowCount}][trim_details]" placeholder="Enter Trim Details" >
                </div>
                <div class="col-md-5 d-flex gap-2 extra-fields"></div>
                <div class="col-md-2">

                    <button type="button" class="btn btn-danger btn-sm delete-trim-row">Remove</button>
                </div>
            </div>`;
            $("#trim-details-container").append(newRow);
            syncTrimColumns();
            console.log(`Added new trim row ${rowCount}`);
        });

        // Remove trim row
        $(document).on("click", ".delete-trim-row", function() {
            $(this).closest(".trim-entry").remove();
            reindexTrimRows();
            syncTrimColumns();
            console.log("Removed trim row and reindexed");
        });

        // Add new column in trim row
        $(document).on("click", ".add-trim-column", function() {
            let $row = $(this).closest(".trim-entry");
            let rowIndex = parseInt($row.attr("data-row-index"));
            let $extraFields = $row.find(".extra-fields");
            let columnCount = $extraFields.find(".trim-size-column, .trim-consumption-column").length;
            let isFirstRow = rowIndex === 0;

            let newField = isFirstRow ?
                `
                <div class="d-flex flex-column trim-size-column" data-column-index="${columnCount}">
                    <input type="text" class="form-control form-control-sm" name="trim[${rowIndex}][sizes][${columnCount}][size]" placeholder="Size">
                    <input type="text" class="form-control form-control-sm" name="trim[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                </div>` :
                `
                <div class="d-flex flex-column trim-consumption-column" data-column-index="${columnCount}">
                    <input type="hidden" name="trim[${rowIndex}][sizes][${columnCount}][size]" value="">
                    <input type="text" class="form-control form-control-sm" name="trim[${rowIndex}][sizes][${columnCount}][consumption]" placeholder="Consumption">
                    <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                </div>`;
            $extraFields.append(newField);
            syncTrimColumns(); // Re-sync to populate hidden size fields
            console.log(`Added column to trim row ${rowIndex}, column index: ${columnCount}`);
        });
        // Remove column in trim row
        $(document).on("click", ".delete-trim-column", function() {
            $(this).closest(".trim-size-column, .trim-consumption-column").remove();
            reindexTrimRows();
            syncTrimColumns();
            console.log("Removed trim column and reindexed");
        });

        // Sync trim columns with product table sizes
        function syncTrimColumns() {
            let productRows = $("#order-product-table tbody tr.product-row");
            $("#trim-details-container .trim-entry").each(function(index) {
                let $row = $(this);
                let $extraFields = $row.find(".extra-fields");
                let isFirstRow = index === 0;

                $extraFields.empty();
                productRows.each(function(i) {
                    let productRowIndex = parseInt($(this).data("row-index"));
                    let sizeValue = $(this).find('input[name="size[]"]').val() || "Size";
                    let newField = isFirstRow ?
                        `
                        <div class="d-flex flex-column trim-size-column" data-column-index="${i}">
                            <input type="text" class="form-control form-control-sm" name="trim[${index}][sizes][${i}][size]" value="${sizeValue}" placeholder="Size">
                            <input type="text" class="form-control form-control-sm" name="trim[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                        </div>` :
                        `
                        <div class="d-flex flex-column trim-consumption-column" data-column-index="${i}">
                            <input type="hidden" name="trim[${index}][sizes][${i}][size]" value="${sizeValue}">
                            <input type="text" class="form-control form-control-sm" name="trim[${index}][sizes][${i}][consumption]" placeholder="Consumption">
                            <button type="button" class="btn btn-danger btn-sm delete-trim-column">X</button>
                        </div>`;
                    $extraFields.append(newField);
                });
            });
            console.log("Synced trim columns with product table sizes");
        }

        // Reindex trim rows and columns
        function reindexTrimRows() {
            $("#trim-details-container .trim-entry").each(function(index) {
                $(this).attr("data-row-index", index);
                $(this).find('input[name*="trim_name"]').attr("name", `trim[${index}][trim_name]`);
                $(this).find('input[name*="trim_details"]').attr("name",
                `trim[${index}][trim_details]`);
                $(this).find('.extra-fields .trim-size-column, .extra-fields .trim-consumption-column')
                    .each(function(subIndex) {
                        let isFirstRow = index === 0;
                        $(this).attr("data-column-index", subIndex);
                        if (isFirstRow) {
                            $(this).find('input[name*="size"]').attr("name",
                                `trim[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name",
                                `trim[${index}][sizes][${subIndex}][consumption]`);
                        } else {
                            $(this).find('input[name*="size"]').attr("name",
                                `trim[${index}][sizes][${subIndex}][size]`);
                            $(this).find('input[name*="consumption"]').attr("name",
                                `trim[${index}][sizes][${subIndex}][consumption]`);
                        }
                    });
            });
        }

        // Add variation ratio column
        $("#add-variation-ratio").on("click", function() {
            let columnCount = $("#variation-ratio-container .variation-column").length;
            let newColumn = `
            <div class="col-lg-3 variation-column">
                <div class="form-group">
                    <label for="">Variation Ratio</label>
                    <input type="text" name="variation_ratio[]" class="form-control" placeholder="Variation Ratio">
                </div>
            </div>`;
            $("#variation-ratio-container").append(newColumn);
            console.log(`Added variation ratio column ${columnCount}`);
        });

        // Add variation details column
        $("#add-variation-details").on("click", function() {
            let columnCount = $("#variation-details-container .variation-column").length;
            let newColumn = `
            <div class="col-lg-3 variation-column">
                <div class="form-group">
                    <label for="">Variation Details</label>
                    <input type="text" name="variation_details[]" class="form-control" placeholder="Variation Details">
                </div>
            </div>`;
            $("#variation-details-container").append(newColumn);
            console.log(`Added variation details column ${columnCount}`);
        });

        // Sync columns on page load
        syncFabricColumns();
        syncJobColumns();
        syncTrimColumns();

        // Form validation before submission
        // $('.ajaxform-instant-reload').on('submit', function(e) {
        //     let valid = true;
        //     $('#fabric-details-container .fabric-entry').each(function() {
        //         let $row = $(this);
        //         let fabricFor = $row.find('select[name*="fabric_for"]').val();
        //         let fabricName = $row.find('input[name*="fabric_name"]').val();
        //         if (fabricFor && !fabricName) {
        //             toastr.error('Please provide a fabric name for all fabric entries.');
        //             valid = false;
        //         }
        //     });
        //     if (!valid) {
        //         e.preventDefault();
        //     }
        // });
    });
</script>
