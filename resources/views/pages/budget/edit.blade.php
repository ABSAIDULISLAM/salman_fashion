
@extends('layouts.master')

@section('main_content')
    <div class="container-fluid mt-3">
        <div class="table-header">
            <h4>{{ __('Edit Budget') }}</h4>
        </div>
        <form action="{{ route('budgets.update', $budget->id) }}" method="POST" enctype="multipart/form-data" class="ajaxform_instant_reload">
            @csrf
            @method('PUT')

            <div class="row table-form-section budget-form">
                <div class="col-4 mt-30">
                    <label>{{ __('Select an Order') }}</label>
                    <select name="order_id" id="order" class="table-select form-control select-tow mb-30 order-class">
                        <option value="">{{ __('Select an Order') }}</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" {{ $order->id == $budget->order_id ? 'selected' : '' }}>{{ $order->order_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 mt-30">
                    <table class="table table-bordered small-table clr-black form-table-sm">
                        <tr>
                            <td>{{ __('Payment Mode') }}</td>
                            <input type="hidden" name="party_id" id="party_id" value="{{ $budget->party_id ?? '' }}">
                            <td><input type="text" readonly id="payment" value="{{ $budget->order->payment_mode ?? '' }}" class="form-control" placeholder="Payment Mode"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Party Name') }}</td>
                            <td><input type="text" readonly id="party_name" value="{{ $budget->order->party->name ?? '' }}" class="form-control" placeholder="Party Name"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Type') }}</td>
                            <td><input type="text" readonly id="party_type" value="{{ $budget->order->party->type ?? '' }}" class="form-control" placeholder="Party Type"></td>
                        </tr>
                        <tr class="all-hide">
                            <td>{{ __('Color') }}</td>
                            <td><input type="text" name="color" readonly id="color" value="{{ $budget->color ?? '' }}" class="form-control clear" placeholder="Color"></td>
                        </tr>
                        <tr class="all-hide">
                            <td>{{ __('Shipment Date') }}</td>
                            <td><input type="text" name="shipment_date" readonly id="shipment_date" value="{{ $budget->shipment_date ?? '' }}" class="form-control datepicker clear" placeholder="Shipment Date"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Quantity') }}</td>
                            <td><input type="text" name="qty" readonly id="quantity" value="{{ $budget->order_quantity ?? 0 }}" class="form-control clear" placeholder="Quantity"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Unit Price') }}</td>
                            <td><input type="text" name="avg_price" readonly id="unit_price" value="{{ $budget->avg_regular_price ?? 0 }}" class="form-control clear" placeholder="Unit Price"></td>
                        </tr>
                        <tr>
                            <td>{{ __('LC Value') }}</td>
                            <td><input type="text" name="lc" readonly id="lc" value="{{ $budget->lc ?? 0 }}" class="form-control clear" placeholder="LC Value"></td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-4 mt-30">
                    <div class="order-management-image">
                        <label><b>{{ __('Order Image') }}</b></label>
                        <label id="upload" class="upload-img">
                            <i><img src="{{ asset($budget->order->image ?? 'assets/images/icons/upload.png') }}" id="order_image" class="img-preview"></i>
                        </label>
                    </div>
                </div>
            </div>
            <div class="row table-form-section budget-form based-on-order">
                <div class="col-lg-12 mt-30">
                    <div class="table-form-section">
                        <div class="responsive-table m-0">
                            <table class="table table-bordered small-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Fabric For') }}</th>
                                        <th>{{ __('Fabric Name') }}</th>
                                        <th>{{ __('Size') }}</th>
                                        <th>{{ __('Consumption') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Total Fabric Consumption') }}</th>
                                        <th>{{ __('Demand') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="fabric-body">
                                    @foreach($budget->details()->whereNotNull('fab_id')->get() as $detail)
                                        <tr class="fabric-row">
                                            <td style="display: none;"><input type="text" value="{{ $detail->fab_size_id }}" name="fabric_size_id[]" class="form-control clear-input mt-2"></td>
                                            <td style="display: none;"><input type="text" value="{{ $detail->fab_id }}" name="fabric_id[]" class="form-control clear-input mt-2"></td>
                                            <td><input type="text" value="{{ $detail->fabric->fabric_for ?? '' }}" name="fab_for[]" class="form-control clear-input mt-2" placeholder="Fabric For"></td>
                                            <td><input type="text" value="{{ $detail->fabric->name ?? '' }}" name="fabric_name[]" class="form-control clear-input mt-2" placeholder="Fabric Name"></td>
                                            <td><input type="text" value="{{ $detail->fab_size->size ?? '' }}" name="fabric_size[]" class="form-control clear-input mt-2" placeholder="Size"></td>
                                            <td><input type="text" value="{{ $detail->fab_size_consumtion }}" name="fabric_consumption[]" class="form-control clear-input mt-2 fabric-consumption" placeholder="Consumption"></td>
                                            <td><input type="text" value="{{ $detail->fab_quantity ?? 0 }}" name="fabric_qty[]" class="form-control clear-input fabric-qty" placeholder="Quantity"></td>
                                            <td><input type="text" value="{{ $detail->total_sfab_consumption }}" name="fabric_st_consumption[]" class="form-control clear-input fabric-total count-total" placeholder="Total Fabric Consumption" readonly></td>
                                            <td><input type="number" value="{{ $detail->fab_size_demand }}" name="fabric_demand[]" class="form-control fabric-demand" placeholder="Total Fabric Cost"></td>
                                        </tr>
                                    @endforeach
                                    <tr class="fabric-footer">
                                        <td colspan="4"><b>{{ __('Total Fabric Cost') }}</b></td>
                                        <td><b class="total-fabric-qty clear">{{ $budget->total_fab_quantity ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_fab_quantity ?? 0 }}" name="fabric_qty_total" id="fabric_qty">
                                        <td><b class="total-fabric-consumption clear">{{ $budget->total_fab_consumption ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_fab_consumption ?? 0 }}" name="fabric_total_consumption" id="fabric_consumption">
                                        <td><b class="total-fabric-demand clear">{{ $budget->total_fab_demand ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_fab_demand ?? 0 }}" name="fabric_total_demand" id="fabric_demand">
                                        <input type="hidden" value="{{ $budget->pre_cost_desc['fabric'] ?? 0 }}" name="pre_cost_desc[fabric]" id="pre_cost_desc_fabric">
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-30">
                    <div class="table-form-section">
                        <div class="responsive-table m-0">
                            <table class="table table-bordered small-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Job For') }}</th>
                                        <th>{{ __('Job Name') }}</th>
                                        <th>{{ __('Size') }}</th>
                                        <th>{{ __('Consumption') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Total Job Consumption') }}</th>
                                        <th>{{ __('Demand') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="job-body">
                                    @foreach($budget->details()->whereNotNull('job_id')->get() as $detail)
                                        <tr class="job-row">
                                            <td style="display: none;"><input type="text" value="{{ $detail->job_size_id }}" name="job_size_id[]" class="form-control clear-input mt-2"></td>
                                            <td style="display: none;"><input type="text" value="{{ $detail->job_id }}" name="job_id[]" class="form-control clear-input mt-2"></td>
                                            <td><input type="text" value="{{ $detail->job->job_for ?? '' }}" name="job_for[]" class="form-control clear-input mt-2" placeholder="Job For"></td>
                                            <td><input type="text" value="{{ $detail->job->name ?? '' }}" name="job_name[]" class="form-control clear-input mt-2" placeholder="Job Name"></td>
                                            <td><input type="text" value="{{ $detail->job_size->size ?? '' }}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                                            <td><input type="text" value="{{ $detail->job_size_consumtion }}" name="job_consumption[]" class="form-control clear-input mt-2 job-consumption" placeholder="Consumption"></td>
                                            <td><input type="text" value="{{ $detail->job_quantity ?? 0 }}" name="job_qty[]" class="form-control clear-input job-qty" placeholder="Quantity"></td>
                                            <td><input type="text" value="{{ $detail->total_sjob_consumption }}" name="job_st_consumption[]" class="form-control clear-input job-total count-total" placeholder="Total Job Consumption" readonly></td>
                                            <td><input type="number" value="{{ $detail->job_size_demand }}" name="job_demand[]" class="form-control job-demand" placeholder="Total Job Cost"></td>
                                        </tr>
                                    @endforeach
                                    <tr class="job-footer">
                                        <td colspan="4"><b>{{ __('Total Job Cost') }}</b></td>
                                        <td><b class="total-job-qty clear">{{ $budget->total_job_quantity ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_job_quantity ?? 0 }}" name="job_total_qty" id="job_qty">
                                        <td><b class="total-job-consumption clear">{{ $budget->total_job_consumption ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_job_consumption ?? 0 }}" name="job_total_consumption" id="job_consumption">
                                        <td><b class="total-job-demand clear">{{ $budget->total_job_demand ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_job_demand ?? 0 }}" name="job_total_demand" id="job_demand">
                                        <input type="hidden" value="{{ $budget->pre_cost_desc['job'] ?? 0 }}" name="pre_cost_desc[job]" id="pre_cost_desc_job">
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-30">
                    <div class="table-form-section">
                        <div class="responsive-table m-0">
                            <table class="table table-bordered small-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Trims & Accessories') }}</th>
                                        <th>{{ __('Details') }}</th>
                                        <th>{{ __('Size') }}</th>
                                        <th>{{ __('Consumption') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Total Trim Consumption') }}</th>
                                        <th>{{ __('Demand') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="trim-body">
                                    @foreach($budget->details()->whereNotNull('trim_id')->get() as $detail)
                                        <tr class="trim-row">
                                            <td style="display: none;"><input type="text" value="{{ $detail->trim_size_id }}" name="trim_size_id[]" class="form-control clear-input mt-2"></td>
                                            <td style="display: none;"><input type="text" value="{{ $detail->trim_id }}" name="trim_id[]" class="form-control clear-input mt-2"></td>
                                            <td><input type="text" value="{{ $detail->trim->name ?? '' }}" name="trim_name[]" class="form-control clear-input mt-2" placeholder="Trim Name"></td>
                                            <td><input type="text" value="{{ $detail->trim->trim_details ?? 'N/A' }}" name="trim_details[]" class="form-control clear-input mt-2" placeholder="Trim Details"></td>
                                            <td><input type="text" value="{{ $detail->trim_size->size ?? '' }}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                                            <td><input type="text" value="{{ $detail->trim_size_consumtion }}" name="trim_consumption[]" class="form-control clear-input mt-2 trim-consumption" placeholder="Consumption"></td>
                                            <td><input type="text" value="{{ $detail->trim_quantity ?? 0 }}" name="trim_qty[]" class="form-control clear-input trim-qty" placeholder="Quantity"></td>
                                            <td><input type="text" value="{{ $detail->total_strim_consumption }}" name="trim_st_consumption[]" class="form-control clear-input trim-total count-total" placeholder="Total Trim Consumption" readonly></td>
                                            <td><input type="number" value="{{ $detail->trim_size_demand }}" name="accessories_demand[]" class="form-control accessories-demand" placeholder="Total Trim Cost"></td>
                                        </tr>
                                    @endforeach
                                    <tr class="trim-footer">
                                        <td colspan="4"><b>{{ __('Total Trim Cost') }}</b></td>
                                        <td><b class="total-accessories-qty clear">{{ $budget->total_trim_quantity ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_trim_quantity ?? 0 }}" name="trim_total_qty" id="accessories_qty">
                                        <td><b class="total-accessories-consumption clear">{{ $budget->total_trim_consumption ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_trim_consumption ?? 0 }}" name="trim_total_consumption" id="accessories_consumption">
                                        <td><b class="total-accessories-demand clear">{{ $budget->total_trim_demand ?? 0 }}</b></td>
                                        <input type="hidden" value="{{ $budget->total_trim_demand ?? 0 }}" name="trim_total_demand" id="accessories_demand">
                                        <input type="hidden" value="{{ $budget->pre_cost_desc['accessories'] ?? 0 }}" name="pre_cost_desc[accessories]" id="pre_cost_desc_accessories">
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="button-group text-center">
                        <button type="submit" class="theme-btn m-2 submit-btn">{{ __('Update') }}</button>
                    </div>
                </div>
            </div>
        </form>

        <input type="hidden" value="{{ route('budget.order') }}" id="get-order">
    </div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        // Handle form submission
        $(document).on('submit', '.ajaxform_instant_reload', function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: $(this).attr('action'),
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.status == 200) {
                        toastr.success(response.message);
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        toastr.error(value[0]);
                    });
                }
            });
        });

        // Function to calculate row total
        function calculateRowTotal(row, section) {
            const qty = parseFloat(row.find(`.${section}-qty`).val()) || 0;
            const consumption = parseFloat(row.find(`.${section}-consumption`).val()) || 0;
            const total = (qty * consumption).toFixed(2);
            row.find(`.${section}-total`).val(total);
            return total;
        }

        // Function to calculate and update footer totals
        function updateFooterTotals(section) {
            let totalQty = 0;
            let totalConsumption = 0;
            let totalDemand = 0;

            $(`#${section}-body tr:not(.${section}-footer)`).each(function() {
                const qty = parseFloat($(this).find(`.${section}-qty`).val()) || 0;
                const consumption = parseFloat($(this).find(`.${section}-consumption`).val()) || 0;
                const demandInput = section === 'trim' ? $(this).find('.accessories-demand') : $(this).find(`.${section}-demand`);
                const demand = parseFloat(demandInput.val()) || 0;

                totalQty += qty;
                totalConsumption += (qty * consumption);
                totalDemand += demand;
            });

            $(`.total-${section}-qty`).text(totalQty.toFixed(3));
            $(`#${section}_qty`).val(totalQty.toFixed(3));
            $(`.total-${section}-consumption`).text(totalConsumption.toFixed(3));
            $(`#${section}_consumption`).val(totalConsumption.toFixed(3));

            if (section === 'trim') {
                $(`.total-accessories-demand`).text(totalDemand.toFixed(3));
                $(`#accessories_demand`).val(totalDemand.toFixed(3));
            } else {
                $(`.total-${section}-demand`).text(totalDemand.toFixed(3));
                $(`#${section}_demand`).val(totalDemand.toFixed(3));
            }
        }

        // Event handlers for dynamic calculations
        $(document).on('input', '.fabric-qty, .fabric-consumption', function() {
            const row = $(this).closest('.fabric-row');
            calculateRowTotal(row, 'fabric');
            updateFooterTotals('fabric');
        });

        $(document).on('input', '.fabric-demand', function() {
            updateFooterTotals('fabric');
        });

        $(document).on('input', '.job-qty, .job-consumption', function() {
            const row = $(this).closest('.job-row');
            calculateRowTotal(row, 'job');
            updateFooterTotals('job');
        });

        $(document).on('input', '.job-demand', function() {
            updateFooterTotals('job');
        });

        $(document).on('input', '.trim-qty, .trim-consumption', function() {
            const row = $(this).closest('.trim-row');
            calculateRowTotal(row, 'trim');
            updateFooterTotals('trim');
        });

        $(document).on('input', '.accessories-demand', function() {
            updateFooterTotals('trim');
        });

        // Handle order selection change
        $('#order').on('change', function() {
            var orderId = $(this).val();
            var url = $('#get-order').val();

            // Store current demand values before resetting
            const fabricDemands = [];
            $('.fabric-row').each(function() {
                fabricDemands.push($(this).find('.fabric-demand').val() || '0');
            });
            const jobDemands = [];
            $('.job-row').each(function() {
                jobDemands.push($(this).find('.job-demand').val() || '0');
            });
            const trimDemands = [];
            $('.trim-row').each(function() {
                trimDemands.push($(this).find('.accessories-demand').val() || '0');
            });

            $.ajax({
                type: "GET",
                url: url + `?order_id=` + orderId,
                dataType: "json",
                success: function(response) {
                    console.log(response);

                    // Reset form and clear totals
                    $('.ajaxform_instant_reload').trigger('reset');
                    $('.clear').text('0');

                    // Populate order details
                    $('.order-class').val(orderId);
                    $('#payment').val(response.order.payment_mode);
                    $('#party_name').val(response.order.party.name);
                    $('#party_id').val(response.order.party.id);
                    $('#party_type').val(response.order.party.type);
                    $('#order_image').attr('src', response.order.image);

                    // Calculate totals from order details
                    let totalTotalPrice = 0;
                    let totalUnitPrice = 0;
                    let totalQty = 0;
                    let numberOfOptions = response.details.length;

                    response.details.forEach(function(detail) {
                        totalTotalPrice += parseFloat(detail.total_price);
                        totalUnitPrice += parseFloat(detail.unit_price);
                        totalQty += parseFloat(detail.qty);
                    });

                    $('#quantity').val(totalQty.toFixed(3));
                    $('#lc').val(totalTotalPrice.toFixed(3));
                    let averageUnitPrice = numberOfOptions ? (totalUnitPrice / numberOfOptions) : 0;
                    $('#unit_price').val(averageUnitPrice.toFixed(3));
                    $('#unit_price').closest('td').prev().text('Avg. Unit Price:');

                    // Populate Fabric Table
                    $('#fabric-body').empty();
                    let initialFabricQty = 0;
                    let initialFabricConsumption = 0;
                    let fabricIndex = 0;

                    response.fabrics.forEach(function(fabric) {
                        fabric.sizes.forEach(function(size) {
                            const qty = parseFloat(size.order_details.qty) || 0;
                            const consumption = parseFloat(size.consumption) || 0;
                            const totalConsumption = (qty * consumption).toFixed(2);
                            const demand = fabricDemands[fabricIndex] || '0';

                            initialFabricQty += qty;
                            initialFabricConsumption += parseFloat(totalConsumption);

                            let val = `
                                <tr class="fabric-row">
                                    <td style="display: none;"><input type="text" value="${size.id}" name="fabric_size_id[]" class="form-control clear-input mt-2"></td>
                                    <td style="display: none;"><input type="text" value="${size.fabric_id}" name="fabric_id[]" class="form-control clear-input mt-2"></td>
                                    <td><input type="text" value="${fabric.fabric_for}" name="fab_for[]" class="form-control clear-input mt-2" placeholder="Fabric For"></td>
                                    <td><input type="text" value="${fabric.fabric_name}" name="fabric_name[]" class="form-control clear-input mt-2" placeholder="Fabric Name"></td>
                                    <td><input type="text" value="${size.size}" name="fabric_size[]" class="form-control clear-input mt-2" placeholder="Size"></td>
                                    <td><input type="text" value="${size.consumption}" name="fabric_consumption[]" class="form-control clear-input mt-2 fabric-consumption" placeholder="Consumption"></td>
                                    <td><input type="text" value="${qty}" name="fabric_qty[]" class="form-control clear-input fabric-qty" placeholder="Quantity"></td>
                                    <td><input type="text" value="${totalConsumption}" name="fabric_st_consumption[]" class="form-control clear-input fabric-total count-total" placeholder="Total Fabric Consumption" readonly></td>
                                    <td><input type="number" value="${demand}" name="fabric_demand[]" class="form-control fabric-demand" placeholder="Total Fabric Cost"></td>
                                </tr>
                            `;
                            $('#fabric-body').append(val);
                            fabricIndex++;
                        });
                    });

                    // Add fabric footer
                    let fabricFooter = `
                        <tr class="fabric-footer">
                            <td colspan="4"><b>Total Fabric Cost</b></td>
                            <td><b class="total-fabric-qty clear">${initialFabricQty.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialFabricQty.toFixed(3)}" name="fabric_qty_total" id="fabric_qty">
                            <td><b class="total-fabric-consumption clear">${initialFabricConsumption.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialFabricConsumption.toFixed(3)}" name="fabric_total_consumption" id="fabric_consumption">
                            <td><b class="total-fabric-demand clear">${fabricDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}</b></td>
                            <input type="hidden" value="${fabricDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}" name="fabric_total_demand" id="fabric_demand">
                            <input type="hidden" value="0" name="pre_cost_desc[fabric]" id="pre_cost_desc_fabric">
                        </tr>
                    `;
                    $('#fabric-body').append(fabricFooter);

                    // Populate Job Table
                    $('#job-body').empty();
                    let initialJobQty = 0;
                    let initialJobConsumption = 0;
                    let jobIndex = 0;

                    response.jobs.forEach(function(job) {
                        job.sizes.forEach(function(size) {
                            const qty = parseFloat(size.order_details.qty) || 0;
                            const consumption = parseFloat(size.consumption) || 0;
                            const totalConsumption = (qty * consumption).toFixed(2);
                            const demand = jobDemands[jobIndex] || '0';

                            initialJobQty += qty;
                            initialJobConsumption += parseFloat(totalConsumption);

                            let val = `
                                <tr class="job-row">
                                    <td style="display: none;"><input type="text" value="${size.id}" name="job_size_id[]" class="form-control clear-input mt-2"></td>
                                    <td style="display: none;"><input type="text" value="${size.job_id}" name="job_id[]" class="form-control clear-input mt-2"></td>
                                    <td><input type="text" value="${job.job_for}" name="job_for[]" class="form-control clear-input mt-2" placeholder="Job For"></td>
                                    <td><input type="text" value="${job.job_name}" name="job_name[]" class="form-control clear-input mt-2" placeholder="Job Name"></td>
                                    <td><input type="text" value="${size.size}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                                    <td><input type="text" value="${size.consumption}" name="job_consumption[]" class="form-control clear-input mt-2 job-consumption" placeholder="Consumption"></td>
                                    <td><input type="text" value="${qty}" name="job_qty[]" class="form-control clear-input job-qty" placeholder="Quantity"></td>
                                    <td><input type="text" value="${totalConsumption}" name="job_st_consumption[]" class="form-control clear-input job-total count-total" placeholder="Total Job Consumption" readonly></td>
                                    <td><input type="number" value="${demand}" name="job_demand[]" class="form-control job-demand" placeholder="Total Job Cost"></td>
                                </tr>
                            `;
                            $('#job-body').append(val);
                            jobIndex++;
                        });
                    });

                    // Add job footer
                    let jobFooter = `
                        <tr class="job-footer">
                            <td colspan="4"><b>Total Job Cost</b></td>
                            <td><b class="total-job-qty clear">${initialJobQty.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialJobQty.toFixed(3)}" name="job_total_qty" id="job_qty">
                            <td><b class="total-job-consumption clear">${initialJobConsumption.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialJobConsumption.toFixed(3)}" name="job_total_consumption" id="job_consumption">
                            <td><b class="total-job-demand clear">${jobDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}</b></td>
                            <input type="hidden" value="${jobDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}" name="job_total_demand" id="job_demand">
                            <input type="hidden" value="0" name="pre_cost_desc[job]" id="pre_cost_desc_job">
                        </tr>
                    `;
                    $('#job-body').append(jobFooter);

                    // Populate Trim Table
                    $('#trim-body').empty();
                    let initialTrimQty = 0;
                    let initialTrimConsumption = 0;
                    let trimIndex = 0;

                    response.trims.forEach(function(trim) {
                        trim.sizes.forEach(function(size) {
                            const qty = parseFloat(size.order_details.qty) || 0;
                            const consumption = parseFloat(size.consumption) || 0;
                            const totalConsumption = (qty * consumption).toFixed(2);
                            const demand = trimDemands[trimIndex] || '0';

                            initialTrimQty += qty;
                            initialTrimConsumption += parseFloat(totalConsumption);

                            let val = `
                                <tr class="trim-row">
                                    <td style="display: none;"><input type="text" value="${size.id}" name="trim_size_id[]" class="form-control clear-input mt-2"></td>
                                    <td style="display: none;"><input type="text" value="${size.trim_id}" name="trim_id[]" class="form-control clear-input mt-2"></td>
                                    <td><input type="text" value="${trim.trim_name}" name="trim_name[]" class="form-control clear-input mt-2" placeholder="Trim Name"></td>
                                    <td><input type="text" value="${trim.trim_details || 'N/A'}" name="trim_details[]" class="form-control clear-input mt-2" placeholder="Trim Details"></td>
                                    <td><input type="text" value="${size.size}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                                    <td><input type="text" value="${size.consumption}" name="trim_consumption[]" class="form-control clear-input mt-2 trim-consumption" placeholder="Consumption"></td>
                                    <td><input type="text" value="${qty}" name="trim_qty[]" class="form-control clear-input trim-qty" placeholder="Quantity"></td>
                                    <td><input type="text" value="${totalConsumption}" name="trim_st_consumption[]" class="form-control clear-input trim-total count-total" placeholder="Total Trim Consumption" readonly></td>
                                    <td><input type="number" value="${demand}" name="accessories_demand[]" class="form-control accessories-demand" placeholder="Total Trim Cost"></td>
                                </tr>
                            `;
                            $('#trim-body').append(val);
                            trimIndex++;
                        });
                    });

                    // Add trim footer
                    let trimFooter = `
                        <tr class="trim-footer">
                            <td colspan="4"><b>Total Trim Cost</b></td>
                            <td><b class="total-accessories-qty clear">${initialTrimQty.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialTrimQty.toFixed(3)}" name="trim_total_qty" id="accessories_qty">
                            <td><b class="total-accessories-consumption clear">${initialTrimConsumption.toFixed(3)}</b></td>
                            <input type="hidden" value="${initialTrimConsumption.toFixed(3)}" name="trim_total_consumption" id="accessories_consumption">
                            <td><b class="total-accessories-demand clear">${trimDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}</b></td>
                            <input type="hidden" value="${trimDemands.reduce((sum, val) => sum + parseFloat(val || 0), 0).toFixed(3)}" name="trim_total_demand" id="accessories_demand">
                            <input type="hidden" value="0" name="pre_cost_desc[accessories]" id="pre_cost_desc_accessories">
                        </tr>
                    `;
                    $('#trim-body').append(trimFooter);

                    // Trigger initial calculations
                    $('.fabric-row').each(function() {
                        calculateRowTotal($(this), 'fabric');
                    });
                    $('.job-row').each(function() {
                        calculateRowTotal($(this), 'job');
                    });
                    $('.trim-row').each(function() {
                        calculateRowTotal($(this), 'trim');
                    });
                    updateFooterTotals('fabric');
                    updateFooterTotals('job');
                    updateFooterTotals('trim');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching order data:', error);
                }
            });
        });

        // Trigger initial calculations for existing data
        $('.fabric-row').each(function() {
            calculateRowTotal($(this), 'fabric');
        });
        $('.job-row').each(function() {
            calculateRowTotal($(this), 'job');
        });
        $('.trim-row').each(function() {
            calculateRowTotal($(this), 'trim');
        });
        updateFooterTotals('fabric');
        updateFooterTotals('job');
        updateFooterTotals('trim');
    });
</script>
@endpush
