@extends('layouts.master')

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="table-header">
                <h4>{{ __('Edit budget Buying') }}</h4>
            </div>
            @php
                $order = $budget->order;
            @endphp
            <form enctype="multipart/form-data" class="" method="POST" action="{{ route('budget.target.update') }}">
                @csrf
                <div class="row table-form-section budget-form">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="col-4 mt-30">
                        <label>{{ __('Select a order') }}</label>
                        <input type="text" name="order_id" id="order_no" class="form-control" placeholder="Order No"
                            readonly value="{{ $order->order_no ?? '' }}">
                    </div>
                    <input type="text" name="order_id" id="order_id" class="form-control" placeholder="Order ID" hidden
                        value="{{ $order->id ?? '' }}">
                    <input type="text" name="order_no" id="order_no" class="form-control" placeholder="Order No" hidden
                        value="{{ $order->order_no ?? '' }}">
                    <input type="hidden" name="id" value="{{ $budget->id }}">
                    <div class="col-4 mt-30">
                        <table class="table table-bordered small-table clr-black form-table-sm">
                            <tr>
                                <td>{{ __('Payment Mode') }}</td>
                                <input type="text" name="party_id" id="party_id" class="form-control"
                                    placeholder="Party ID" hidden>
                                <td><input type="text" readonly id="payment" class="form-control"
                                        placeholder="Payment Mode" value=" {{ $order->payment_mode ?? 0 }}"
                                        class="form-control clear"></td>
                            </tr>
                            <tr>
                                <td>{{ __('Party Name') }}</td>
                                <td><input type="text" readonly id="party_name" class="form-control"
                                        placeholder="Party Name" value=" {{ $order->party->name ?? 0 }}"
                                        class="form-control clear"></td>
                            </tr>
                            <tr>
                                <td>{{ __('Type') }}</td>
                                <td><input type="text" readonly id="party_type" class="form-control"
                                        placeholder="Party Type" value=" {{ $order->party->type ?? 0 }}"
                                        class="form-control clear"></td>
                            </tr>
                            <tr class="all-hide">
                                <td>{{ __('Color') }}</td>
                                <td><input type="text" name="color" readonly id="color" class="form-control clear"
                                        placeholder="Color" value="{{ $order->color ?? '' }}"></td>
                            </tr>
                            <tr class="all-hide">
                                <td>{{ __('Shipment Date') }}</td>
                                <td><input type="text" name="shipment_date" readonly id="shipment_date"
                                        value="{{ $order->shipment_date ?? '' }}" class="form-control datepicker clear"
                                        placeholder="Shipment Date"></td>
                            </tr>
                            <tr>
                                <td>{{ __('Quantity') }}</td>

                                <td><input type="text" name="qty" readonly id="quantity"
                                        value="{{ $budget->order_quantity ?? 0 }}" class="form-control clear"
                                        placeholder="Quantity"></td>
                            </tr>
                            <tr>
                                <td>{{ __('Unit Price') }}</td>
                                <td><input type="text" name="avg_price" readonly value="0" id="unit_price"
                                        value="{{ $budget->avg_regular_price ?? 0 }}" class="form-control clear"
                                        placeholder="Unit Price"></td>
                            </tr>
                            <tr>
                                <td>{{ __('LC Value') }}</td>
                                <td><input type="text" name="lc" readonly value="0" id="lc"
                                        value=" {{ $budget->lc ?? 0 }}" class="form-control clear"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-lg-4 col-4 mt-30">
                        <div class="order-management-image">
                            <label><b>{{ __('Order Image') }}</b></label>
                            <label id="upload" class="upload-img">
                                <i><img src="{{ asset($budget->order->image ?? 'assets/images/icons/upload.png') }}"
                                        id="order_image" class="img-preview"></i>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row table-form-section budget-form based-on-order">

                    <div class="show" id="order-details-content">
                        <div class="col-lg-12 mt-30 my-4">
                            <div class="mt-3" style="width: 100%;">
                                {{-- ================= Fabric Table ================= --}}

                                <div class="responsive-table m-0 order-details-content">
                                    @if ($budget->budgetmarketertargetdetails->where('type', 'fabric')->count())
                                        {{-- <h5 class="mt-4">Fabrics</h5> --}}
                                        <table class="table table-bordered text-center small-table">
                                            <thead>
                                                <tr>
                                                    <th class="p-2">Supplier</th>
                                                    <th class="p-2">Fabric For</th>
                                                    <th class="p-2">Fabric Name</th>
                                                    <th class="p-2">Demand</th>
                                                    <th class="p-2">Qty</th>
                                                    <th class="p-2">Price</th>
                                                    <th class="p-2">Discount</th>
                                                    <th class="p-2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($budget->budgetmarketertargetdetails->where('type', 'fabric') as $i => $fabric)
                                                    @php
                                                        $supplier = App\Models\Party::where('type', 'supplier')
                                                            ->where('id', $fabric->fabric_supplier_id)
                                                            ->first();
                                                        $fab = App\Models\Fabrics::where(
                                                            'id',
                                                            $fabric->fabric_id,
                                                        )->first();
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center"><select
                                                                name="fabrics[{{ $i }}][supplier_id]"
                                                                class=""
                                                                style="border: 1px solid rgb(202, 198, 198) "
                                                                id="">
                                                                @foreach ($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}"
                                                                        {{ $supplier->id == $fabric->fabric_supplier_id ? 'selected' : '' }}>
                                                                        {{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select> </td>
                                                        <td class="text-center">{{ $fab->fabric_for ?? '' }}</td>
                                                        <input type="hidden"
                                                            name="fabrics[{{ $i }}][fabric_id]"
                                                            class="form-control text-center" value="{{ $fabric->id }}">
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][name]" readonly
                                                                class="form-control text-center"
                                                                value="{{ $fab->name ?? '' }}"></td>
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][demand]"
                                                                class="form-control text-center"
                                                                value="{{ $fabric->fabric_demand }}"></td>
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][qty]"
                                                                class="form-control text-center clear"
                                                                value="{{ $fabric->fabric_qty }}"></td>
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][price]"
                                                                class="form-control text-center clear"
                                                                value="{{ $fabric->fabric_price }}"></td>
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][discount]"
                                                                class="form-control text-center clear"
                                                                value="{{ $fabric->fabric_discount }}"></td>
                                                        <td><input type="text"
                                                                name="fabrics[{{ $i }}][total]"
                                                                class="form-control text-center clear"
                                                                value="{{ $fabric->fabric_total }}"></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="text-center">
                                                    <td colspan="3" class="p-0  text-end">
                                                        <strong>{{ __('Total') }}</strong> </td>
                                                    <td class="p-0 text-center"> <strong
                                                            class="fabric-demand-total">{{ $budget->total_fabric_demand }}</strong>
                                                    </td>
                                                    <input type="text" name="total_fabric_demand"
                                                        class="fabric-demand-total-input"
                                                        value="{{ $budget->total_fabric_demand }}" hidden
                                                        class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="fabrics_qty_total">{{ $budget->total_fabric_qty }}</strong>
                                                    </td>
                                                    <input type="text" name="total_fabric_qty"
                                                        id="fabrics_qty_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="fabrics_price_total">{{ $budget->total_fabric_price }}</strong>
                                                    </td>
                                                    <input type="text" name="total_fabric_price"
                                                        id="fabrics_price_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="fabrics_discount_total">{{ $budget->total_fabric_discount }}</strong>
                                                    </td>
                                                    <input type="text" name="total_fabric_discount"
                                                        id="fabrics_discount_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="fabrics_total_total">{{ $budget->total_fabric_total }}</strong>
                                                    </td>
                                                    <input type="text" name="total_fabric_total"
                                                        id="fabrics_total_total_input" hidden class="form-control">
                                                </tr>
                                            </tfoot>
                                        </table>
                                    @endif

                                    {{-- JOBS TABLE --}}
                                    @if ($budget->budgetmarketertargetdetails->where('type', 'job')->count())
                                        {{-- <h5 class="mt-4">Jobs</h5> --}}
                                        <table class="table table-bordered text-center small-table">
                                            <thead>
                                                <tr>
                                                    <th class="p-2">Supplier</th>
                                                    <th class="p-2">Job For</th>
                                                    <th class="p-2">Job Name</th>
                                                    <th class="p-2">Demand</th>
                                                    <th class="p-2">Qty</th>
                                                    <th class="p-2">Price</th>
                                                    <th class="p-2">Discount</th>
                                                    <th class="p-2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($budget->budgetmarketertargetdetails->where('type', 'job') as $i => $job)
                                                    @php
                                                        $supplier = App\Models\Party::where('type', 'supplier')
                                                            ->where('id', $job->job_supplier_id)
                                                            ->first();
                                                        $jb = App\Models\Job::where('id', $job->job_id)->first();
                                                    @endphp
                                                    <tr class="text-center">
                                                        <td class="text-center"><select
                                                                name="jobs[{{ $i }}][supplier_id]"
                                                                class=""
                                                                style="border: 1px solid rgb(202, 198, 198) "
                                                                id="">
                                                                @foreach ($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}"
                                                                        {{ $supplier->id == $job->job_supplier_id ? 'selected' : '' }}>
                                                                        {{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select> </td>
                                                        <td class="text-center">{{ $fab->job_for ?? '' }}</td>
                                                        <input type="hidden" name="jobs[{{ $i }}][job_id]"
                                                            class="form-control text-center" value="{{ $job->id }}">
                                                        <td><input type="text" name="jobs[{{ $i }}][name]"
                                                                readonly class="form-control text-center"
                                                                value="{{ $jb->name ?? '' }}"></td>
                                                        <td><input type="text"
                                                                name="jobs[{{ $i }}][demand]" readonly
                                                                class="form-control text-center"
                                                                value="{{ $job->job_demand }}"></td>
                                                        <td><input type="text" name="jobs[{{ $i }}][qty]"
                                                                class="form-control text-center clear"
                                                                value="{{ $job->job_qty }}"></td>
                                                        <td><input type="text" name="jobs[{{ $i }}][price]"
                                                                class="form-control text-center clear"
                                                                value="{{ $job->job_price }}"></td>
                                                        <td><input type="text"
                                                                name="jobs[{{ $i }}][discount]"
                                                                class="form-control text-center clear"
                                                                value="{{ $job->job_discount }}"></td>
                                                        <td><input type="text" name="jobs[{{ $i }}][total]"
                                                                class="form-control text-center clear"
                                                                value="{{ $job->job_total }}"></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="text-center">
                                                    <td colspan="3" class="p-0  text-end">
                                                        <strong>{{ __('Total') }}</strong> </td>
                                                    <td class="p-0 text-center"> <strong
                                                            class="job-demand-total">{{ $budget->total_job_demand }}</strong>
                                                    </td>
                                                    <input type="text" name="total_job_demand"
                                                        class="job-demand-total-input"
                                                        value="{{ $budget->total_job_demand }}" hidden
                                                        class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="jobs_qty_total">{{ $budget->total_job_qty }}</strong>
                                                    </td>
                                                    <input type="text" name="total_job_qty" id="jobs_qty_total_input"
                                                        hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="jobs_price_total">{{ $budget->total_job_price }}</strong>
                                                    </td>
                                                    <input type="text" name="total_job_price"
                                                        id="jobs_price_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="jobs_discount_total">{{ $budget->total_job_discount }}</strong>
                                                    </td>
                                                    <input type="text" name="total_job_discount"
                                                        id="jobs_discount_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="jobs_total_total">{{ $budget->total_job_total }}</strong>
                                                    </td>
                                                    <input type="text" name="total_job_total"
                                                        id="jobs_total_total_input" hidden class="form-control">
                                                </tr>
                                            </tfoot>
                                        </table>
                                    @endif

                                    {{-- TRIMS TABLE --}}
                                    @if ($budget->budgetmarketertargetdetails->where('type', 'trim')->count())
                                        {{-- <h5 class="mt-4">Trims</h5> --}}
                                        <table class="table table-bordered text-center small-table">
                                            <thead>
                                                <tr>
                                                    <th class="p-2">Supplier</th>
                                                    <th class="p-2">Trim For</th>
                                                    <th class="p-2">Trim Name</th>
                                                    <th class="p-2">Demand</th>
                                                    <th class="p-2">Qty</th>
                                                    <th class="p-2">Price</th>
                                                    <th class="p-2">Discount</th>
                                                    <th class="p-2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($budget->budgetmarketertargetdetails->where('type', 'trim') as $i => $trim)
                                                    @php
                                                        $supplier = App\Models\Party::where('type', 'supplier')
                                                            ->where('id', $trim->trim_supplier_id)
                                                            ->first();
                                                        $trm = App\Models\Trim::where('id', $trim->trim_id)->first();
                                                    @endphp
                                                    <tr class="text-center">
                                                        <td class="text-center"><select
                                                                name="trims[{{ $i }}][supplier_id]"
                                                                class=""
                                                                style="border: 1px solid rgb(202, 198, 198) "
                                                                id="">
                                                                @foreach ($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}"
                                                                        {{ $supplier->id == $trim->trim_supplier_id ? 'selected' : '' }}>
                                                                        {{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select> </td>
                                                        <td class="text-center">{{ $trm->trim_details ?? '' }}</td>
                                                        <input type="hidden" name="trims[{{ $i }}][trim_id]"
                                                            class="form-control text-center" value="{{ $trim->id }}">
                                                        <td><input type="text"
                                                                name="trims[{{ $i }}][trim_name]" readonly
                                                                class="form-control text-center"
                                                                value="{{ $trm->trim_details ?? '' }}"></td>
                                                        <td><input type="text"
                                                                name="trims[{{ $i }}][demand]" readonly
                                                                class="form-control text-center"
                                                                value="{{ $trim->trim_demand }}"></td>
                                                        <td><input type="text" name="trims[{{ $i }}][qty]"
                                                                class="form-control text-center clear"
                                                                value="{{ $trim->trim_qty }}"></td>
                                                        <td><input type="text"
                                                                name="trims[{{ $i }}][price]"
                                                                class="form-control text-center clear"
                                                                value="{{ $trim->trim_price }}"></td>
                                                        <td><input type="text"
                                                                name="trims[{{ $i }}][discount]"
                                                                class="form-control text-center clear"
                                                                value="{{ $trim->trim_discount }}"></td>
                                                        <td><input type="text"
                                                                name="trims[{{ $i }}][total]"
                                                                class="form-control text-center clear"
                                                                value="{{ $trim->trim_total }}"></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="text-center">
                                                    <td colspan="3" class="p-0  text-end">
                                                        <strong>{{ __('Total') }}</strong> </td>
                                                    <td class="p-0 text-center"><strong
                                                            class="trim-demand-total">{{ $budget->total_trim_demand }}</strong>
                                                    </td>
                                                    <input type="text" name="total_trim_demand"
                                                        class="trim-demand-total-input"
                                                        value="{{ $budget->total_trim_demand }}" hidden
                                                        class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="trims_qty_total">{{ $budget->total_trim_qty }}</strong>
                                                    </td>
                                                    <input type="text" name="total_trim_qty"
                                                        id="trims_qty_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="trims_price_total">{{ $budget->total_trim_price }}</strong>
                                                    </td>
                                                    <input type="text" name="total_trim_price"
                                                        id="trims_price_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="trims_discount_total">{{ $budget->total_trim_discount }}</strong>
                                                    </td>
                                                    <input type="text" name="total_trim_discount"
                                                        id="trims_discount_total_input" hidden class="form-control">

                                                    <td class="p-0 text-center"> <strong
                                                            id="trims_total_total">{{ $budget->total_trim_total }}</strong>
                                                    </td>
                                                    <input type="text" name="total_trim_total"
                                                        id="trims_total_total_input" hidden class="form-control">
                                                </tr>
                                            </tfoot>
                                        </table>
                                    @endif
                                </div>
                                <div class="col-lg-12 mt-3">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <span>Expense Details</span>
                                            <div>
                                                <button type="button" class="btn btn-success btn-sm text-white" id="add-expense-row">+ Add Row</button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <!-- All expense entries wrapped in a single container -->
                                            <div id="expense-details-container">
                                                @forelse ($budget->budgetmarketerexpense as $key => $item)
                                                    <div class="row expense-entry mb-2" data-row-index="{{ $key }}">
                                                        <input type="hidden" name="expense[{{ $key }}][id]" value="{{ $item->id }}">
                                                        <div class="col-md-5">
                                                            <label class="form-label">Expense Note</label>
                                                            <input type="text" class="form-control"
                                                                name="expense[{{ $key }}][expense_note]"
                                                                value="{{ $item->note }}" placeholder="Enter Expense Details">
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="form-label">Expense Amount</label>
                                                            <input type="text" class="form-control"
                                                                name="expense[{{ $key }}][expense_amount]"
                                                                value="{{ $item->amount }}" placeholder="Enter Amount">
                                                        </div>
                                                        <div class="col-md-2 mt-4">
                                                            <button type="button" class="btn btn-danger btn-sm delete-expense-row">Remove</button>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="row expense-entry mb-2" data-row-index="0">
                                                        <div class="col-md-5">
                                                            <label class="form-label">Expense Note</label>
                                                            <input type="text" class="form-control"
                                                                name="expense[0][expense_note]" placeholder="Enter Expense Details">
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="form-label">Expense Amount</label>
                                                            <input type="number" class="form-control"
                                                                name="expense[0][expense_amount]" placeholder="Enter Amount">
                                                        </div>
                                                        <div class="col-md-2 mt-4">
                                                            <button type="button" class="btn btn-danger btn-sm delete-expense-row">Remove</button>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>

                    </div>
                    <div class="col-lg-12 mt-5">
                        <div class="button-group text-center">
                            <button type="submit" class="theme-btn m-2 save">{{ __('Save') }}</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
    </div>

@endsection

@push('js')
    <script>
        function calculateRowTotal(row) {
            let qty = parseFloat(row.find('[name*="[qty]"]').val()) || 0;
            let price = parseFloat(row.find('[name*="[price]"]').val()) || 0;
            let discount = parseFloat(row.find('[name*="[discount]"]').val()) || 0;
            let total = (qty * price) - discount;
            row.find('[name*="[total]"]').val(total.toFixed(2));
        }

        function calculateSectionTotal(section) {
            let totalQty = 0,
                totalPrice = 0,
                totalDiscount = 0,
                totalTotal = 0;

            $(`input[name^="${section}"]`).closest('tr').each(function() {
                let row = $(this);
                let qty = parseFloat(row.find(`[name^="${section}"][name*="[qty]"]`).val()) || 0;
                let price = parseFloat(row.find(`[name^="${section}"][name*="[price]"]`).val()) || 0;
                let discount = parseFloat(row.find(`[name^="${section}"][name*="[discount]"]`).val()) || 0;
                let total = parseFloat(row.find(`[name^="${section}"][name*="[total]"]`).val()) || 0;

                totalQty += qty;
                totalPrice += price;
                totalDiscount += discount;
                totalTotal += total;
            });

            $(`#${section}_qty_total`).text(totalQty.toFixed(2));
            $(`#${section}_price_total`).text(totalPrice.toFixed(2));
            $(`#${section}_discount_total`).text(totalDiscount.toFixed(2));
            $(`#${section}_total_total`).text(totalTotal.toFixed(2));

            // Also set hidden input values
            $(`#${section}_qty_total_input`).val(totalQty.toFixed(2));
            $(`#${section}_price_total_input`).val(totalPrice.toFixed(2));
            $(`#${section}_discount_total_input`).val(totalDiscount.toFixed(2));
            $(`#${section}_total_total_input`).val(totalTotal.toFixed(2));
        }


        $(document).on('input', '.clear', function() {
            let row = $(this).closest('tr');
            calculateRowTotal(row);

            ['trims', 'jobs', 'fabrics'].forEach(function(section) {
                calculateSectionTotal(section);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
    let rowIndex = $("#expense-details-container .expense-entry").length;

    $("#add-expense-row").on("click", function() {
        let newRow = `
        <div class="row expense-entry mt-2" data-row-index="${rowIndex}">
            <div class="col-md-5">
                <label class="form-label">Expense Note</label>
                <input type="text" class="form-control" name="expense[${rowIndex}][expense_note]" placeholder="Enter Expense Details">
            </div>
            <div class="col-md-5">
                <label class="form-label">Expense Amount</label>
                <input type="number" class="form-control" name="expense[${rowIndex}][expense_amount]" placeholder="Enter Amount">
            </div>
            <div class="col-md-2 mt-4 d-flex align-items-start">
                <button type="button" class="btn btn-danger btn-sm delete-expense-row">Remove</button>
            </div>
        </div>
        `;
        $("#expense-details-container").append(newRow);
        rowIndex++;
    });

    $("#expense-details-container").on("click", ".delete-expense-row", function() {
        $(this).closest(".expense-entry").remove();
    });
});

    </script>
@endpush


@push('js')
    <script src="{{ asset('assets/js/custom/budget-form.js') }}"></script>
@endpush
