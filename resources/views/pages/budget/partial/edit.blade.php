@extends('layouts.master')

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="table-header">
    <h4>{{ __('Edit budget') }}</h4>
</div>
<form enctype="multipart/form-data" class="" method="POST" action="{{ route('budgets.update',  $budget->id) }}">
    @csrf
    @method('put')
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
        <div class="col-4 mt-30">
            <label>{{ __('Select a order') }}</label>
            <select name="order_id" id="order" class="form-control">
                <option value="">{{ __('Select an Order') }}</option>
                @foreach ($orders as $order)
                    <option value="{{ $order->id }}" {{ $budget->order->id == $order->id ? 'selected' : '' }}>{{ $order->order_no }}</option>
                @endforeach
            </select>
        </div>
        <input type="text" name="order_id" id="order_id" class="form-control" placeholder="Order ID" hidden value="{{ $order->id ?? '' }}">
        <input type="text" name="order_no" id="order_no" class="form-control" placeholder="Order No" hidden value="{{ $order->order_no ?? '' }}">
        <input type="hidden" name="id" value="{{ $budget->id}}">
        <div class="col-4 mt-30">
            <table class="table table-bordered small-table clr-black form-table-sm">
                <tr>
                    <td>{{ __('Payment Mode') }}</td>
                    <input type="text" name="party_id" id="party_id" class="form-control" placeholder="Party ID"
                        hidden>
                    <td><input type="text" readonly id="payment" class="form-control" placeholder="Payment Mode" value=" {{ $order->payment_mode ?? 0 }}"
                            class="form-control clear"></td>
                </tr>
                <tr>
                    <td>{{ __('Party Name') }}</td>
                    <td><input type="text" readonly id="party_name" class="form-control" placeholder="Party Name" value=" {{ $order->party->name ?? 0 }}"
                            class="form-control clear"></td>
                </tr>
                <tr>
                    <td>{{ __('Type') }}</td>
                    <td><input type="text" readonly id="party_type" class="form-control" placeholder="Party Type" value=" {{ $order->party->type ?? 0 }}"
                            class="form-control clear"></td>
                </tr>
                <tr class="all-hide">
                    <td>{{ __('Color') }}</td>
                    <td><input type="text" name="color" readonly id="color" class="form-control clear"
                            placeholder="Color" value="{{ $order->color ?? '' }}"></td>
                </tr>
                <tr class="all-hide">
                    <td>{{ __('Shipment Date') }}</td>
                    <td><input type="text" name="shipment_date" readonly id="shipment_date" value="{{ $order->shipment_date ?? '' }}"
                            class="form-control datepicker clear" placeholder="Shipment Date"></td>
                </tr>
                <tr>
                    <td>{{ __('Quantity') }}</td>

                    {{-- <td> <input type="text" name="qty" readonly id="quantity"  value="{{ $totalQty }}"  class="form-control clear" placeholder="Quantity"> </td> --}}
                    <td><input type="text" name="qty" readonly id="quantity" value="{{ $budget->order_quantity ?? 0 }}"
                            class="form-control clear" placeholder="Quantity"></td>
                </tr>
                <tr>
                    <td>{{ __('Unit Price') }}</td>
                    <td><input type="text" name="avg_price" readonly value="0" id="unit_price" value="{{ $budget->avg_regular_price ?? 0 }}"
                            class="form-control clear" placeholder="Unit Price"></td>
                </tr>
                <tr>
                    <td>{{ __('LC Value') }}</td>
                    <td><input type="text" name="lc" readonly value="0" id="lc" value=" {{ $budget->lc ?? 0 }}"
                            class="form-control clear"></td>
                </tr>
            </table>
        </div>
        <div class="col-lg-4 col-4 mt-30">
            <div class="order-management-image">
                <label><b>{{ __('Order Image') }}</b></label>
                <label id="upload" class="upload-img">
                    <i><img src="{{ asset( $budget->order->image ?? 'assets/images/icons/upload.png') }}" id="order_image"
                            class="img-preview"></i>
                </label>
            </div>
        </div>
    </div>
    <div class="row table-form-section budget-form based-on-order">

        <div class="show" id="order-details-content">
<div class="col-lg-12 mt-30 my-4">
    <div class="mt-3" style="width: 100%;">
         @php
                        $order = $budget->order;
                        $allSizes = $order->fabrics
                            ->flatMap(fn($f) => $f->fabric_size->pluck('size'))
                            ->unique()
                            ->sort()
                            ->values();
                        $fabricTotal = 0;
                    @endphp
        {{-- ================= Fabric Table ================= --}}
        @php
            $allSizes = $order->fabrics->flatMap(fn($f) => $f->fabric_size->pluck('size'))->unique()->sort()->values();
        @endphp

        <div class="responsive-table m-0 order-details-content">
            <table class="table table-bordered text-center small-table">
                <thead>
                    <tr>
                        <th class="p-2">Fabric For</th>
                        <th class="p-2">Fabric Name</th>
                        @foreach ($allSizes as $size)
                            <th class="p-2">{{ $size }}</th>
                        @endforeach
                        <th class="p-2">Total Consumption</th>
                        <th class="p-2">Demand</th>
                    </tr>
                </thead>
                @php $fabricTotalConsumption = 0; @endphp
                <tbody >
                    @foreach ($order->fabrics as $i => $fabric)
                        @php $rowConsumption = 0; @endphp
                        <tr class="text-center">
                            <td  class="text-center">{{ $fabric->fabric_for }}</td>
                            <input type="hidden" name="fabrics[{{ $i }}][fabric_id]" value="{{ $fabric->id }}">
                            <td class="text-center">{{ $fabric->name }}</td>
                            <input type="hidden" name="fabrics[{{ $i }}][name]"value="{{ $fabric->name }}">
                            @foreach ($allSizes as $size)
                                @php
                                    $match = $fabric->fabric_size->firstWhere('size', $size);
                                    $cons = $match->consumption ?? 0;
                                    $qty =
                                        $order->orderDetails->firstWhere('id', $match->order_detail_id ?? null)?->qty ??
                                        0;
                                    $cell = $cons * $qty;
                                    $rowConsumption += $cell;
                                @endphp
                                <td class="text-center">{{ $cons }} * {{ $qty }}</td>
                                <input type="hidden" name="fabrics[{{ $i }}][sizes][{{ $size }}][consumption]" value="{{ $cons }}">
                                <input type="hidden" name="fabrics[{{ $i }}][sizes][{{ $size }}][qty]" value="{{ $qty }}">
                            @endforeach
                            @php
                                // Filter budget details for this fabric and current budget/order
                                        $matchedDetails = $budget->details->where('budget_cost_id', $budget->id)->where('order_id', $order->id)->where('fab_id', $fabric->id);
                            @endphp
                            <td class="text-center"> {{ $rowConsumption }}</td>
                            <input type="hidden" name="fabrics[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">

                            @foreach ($matchedDetails as $detail)
                                <td><input type="number" name="fabrics[{{ $i }}][demand]" value="{{$detail->fab_size_demand}}" class="form-control fabric-demand" placeholder="Total Fabric Cost" value=""></td>
                            @endforeach

                            @php $fabricTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($allSizes) }}"><strong>Total Fabric Consumption</strong></td>
                        <td class="text-center"><strong>{{ $fabricTotalConsumption }}</strong></td>
                        <input type="hidden" name="fabric_total_consumption" value="{{ $fabricTotalConsumption }}">
                        <td><strong class="fabric-demand-total">{{$budget->total_fab_demand}}</strong></td>
                        <input type="hidden" name="total_fabric_demand" class="fabric-demand-total-input" value="0">
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- ================= Job Table ================= --}}
        @php
            $jobSizes = $order->jobs->flatMap(fn($j) => $j->job_size->pluck('size'))->unique()->sort()->values();
        @endphp

        <div class="responsive-table m-0 order-details-content my-4">
            <table class="table table-bordered text-center small-table">
                <thead>
                    <tr>
                        <th class="p-2">Job For</th>
                        <th class="p-2">Job Name</th>
                        @foreach ($jobSizes as $size)
                            <th class="p-2">{{ $size }}</th>
                        @endforeach
                        <th class="p-2">Total Consumption</th>
                        <th class="p-2">Demand</th>
                    </tr>
                </thead>
                @php $jobTotalConsumption = 0; @endphp
                <tbody>
                    @foreach ($order->jobs as $i => $job)
                        @php $rowConsumption = 0; @endphp
                        <tr>
                            <td class="text-center">{{ $job->job_for }}</td>
                            <input type="hidden" name="jobs[{{ $i }}][job_id]" value="{{ $job->id }}">
                            <td class="text-center"> {{ $job->name }}</td>
                            <input type="hidden" name="jobs[{{ $i }}][name]" value="{{ $job->name }}">
                            @foreach ($jobSizes as $size)
                                @php
                                    $match = $job->job_size->firstWhere('size', $size);
                                    $cons = $match->consumption ?? 0;
                                    $qty =
                                        $order->orderDetails->firstWhere('id', $match->order_detail_id ?? null)?->qty ??
                                        0;
                                    $cell = $cons * $qty;
                                    $rowConsumption += $cell;
                                @endphp
                                <td class="text-center"> {{ $cons }} * {{ $qty }} </td>
                                <input type="hidden" name="jobs[{{ $i }}][sizes][{{ $size }}][consumption]" value="{{ $cons }}">
                                <input type="hidden" name="jobs[{{ $i }}][sizes][{{ $size }}][qty]" value="{{ $qty }}">
                            @endforeach
                            @php
                                // Filter budget details for this fabric and current budget/order
                                        $matchedDetailsJob = $budget->details
                                            ->where('budget_cost_id', $budget->id)
                                            ->where('order_id', $order->id)
                                            ->where('job_id', $job->id);
                            @endphp
                            <td class="text-center">  {{ $rowConsumption }} </td>
                            <input type="hidden" name="jobs[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">

                            @foreach ($matchedDetailsJob as $detail)
                            <td><input type="number" name="jobs[{{ $i }}][demand]" value="{{$detail->job_size_demand ?? 0}}" class="form-control job-demand" placeholder="Total Job Cost"></td>
                            @endforeach
                            @php $jobTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($jobSizes) }}"><strong>Total Job Consumption</strong></td>
                        <td class="text-center"> <strong>{{ $jobTotalConsumption }}</strong> </td>
                        <input type="hidden" name="job_total_consumption" value="{{ $jobTotalConsumption }}">
                        <td> <strong class="job-demand-total">{{ $budget->total_job_demand }}</strong>  </td>
                        <input type="hidden" name="total_job_demand" class="job-demand-total-input" value="0">
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- ================= Trim Table ================= --}}
        @php
            $trimSizes = $order->trim->flatMap(fn($t) => $t->trim_size->pluck('size'))->unique()->sort()->values();
        @endphp

        <div class="responsive-table m-0 order-details-content my-4">
            <table class="table table-bordered text-center small-table">
                <thead>
                    <tr>
                        <th class="p-2">Trim & Accessory</th>
                        <th class="p-2">Details</th>
                        @foreach ($trimSizes as $size)
                            <th class="p-2">{{ $size }}</th>
                        @endforeach
                        <th class="p-2">Total Consumption</th>
                        <th class="p-2">Demand</th>
                    </tr>
                </thead>
                @php $trimTotalConsumption = 0; @endphp
                <tbody>
                    @foreach ($order->trim as $i => $trm)
                        @php $rowConsumption = 0; @endphp
                        <tr>
                            <td class="text-center"> {{ $trm->accessory->name ?? 'N/A' }} </td>
                            <input type="hidden" name="trim[{{ $i }}][accessory]" value="{{ $trm->accessory->name ?? 'N/A' }}">
                            <td class="text-center">{{ $trm->trim_details }}</td>
                            <input type="hidden" name="trim[{{ $i }}][trim_id]" value="{{ $trm->id }}">
                            @foreach ($trimSizes as $size)
                                @php
                                    $match = $trm->trim_size->firstWhere('size', $size);
                                    $cons = $match->consumption ?? 0;
                                    $qty =
                                        $order->orderDetails->firstWhere('id', $match->order_detail_id ?? null)?->qty ??
                                        0;
                                    $cell = $cons * $qty;
                                    $rowConsumption += $cell;
                                @endphp
                                <td class="text-center"> {{ $cons }} * {{ $qty }} </td>
                                <input type="hidden" name="trim[{{ $i }}][sizes][{{ $size }}][consumption]" value="{{ $cons }}">
                                <input type="hidden" name="trim[{{ $i }}][sizes][{{ $size }}][qty]" value="{{ $qty }}">
                            @endforeach
                            @php
                                // Filter budget details for this fabric and current budget/order
                                        $matchedDetailsTrim = $budget->details
                                            ->where('budget_cost_id', $budget->id)
                                            ->where('order_id', $order->id)
                                            ->where('trim_id', $trm->id);
                            @endphp
                            <td class="text-center"> {{ $rowConsumption }} </td>
                            <input type="hidden" name="trim[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">

                            @foreach ($matchedDetailsTrim as $detail)
                            <td><input type="number" name="trim[{{ $i }}][demand]" value="{{ $detail->trim_size_demand ?? 0 }}" class="form-control trim-demand" placeholder="Total trim Cost"></td>
                            @endforeach
                            @php $trimTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($trimSizes) }}"><strong>Total Trim Consumption</strong></td>
                        <td class="text-center"><strong>{{ $trimTotalConsumption }}</strong></td>
                        <input type="hidden" name="trim_total_consumption" value="{{ $trimTotalConsumption }}">
                        <td><strong class="trim-demand-total">{{ $budget->total_trim_demand }}</strong></td>
                        <input type="hidden" name="total_trim_demand" class="trim-demand-total-input" value="0">
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

{{-- ================= Script to auto-calculate demand totals ================= --}}
{{-- <script>
    function updateDemandTotal(inputClass, totalClass, hiddenInputClass) {
        let total = 0;
        $('.' + inputClass).each(function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) total += val;
        });

        $('.' + totalClass).text(total.toFixed(2));
        $('.' + hiddenInputClass).val(total.toFixed(2));
    }

    $(document).ready(function() {
        $('.fabric-demand, .job-demand, .trim-demand').on('input', function() {
            updateDemandTotal('fabric-demand', 'fabric-demand-total', 'fabric-demand-total-input');
            updateDemandTotal('job-demand', 'job-demand-total', 'job-demand-total-input');
            updateDemandTotal('trim-demand', 'trim-demand-total', 'trim-demand-total-input');
        });
    });
</script> --}}

        </div>
        <div class="col-lg-12 mt-5">
            <div class="button-group text-center">

                <button type="submit" class="theme-btn m-2 save">{{ __('Save') }}</button>
            </div>
        </div>
    </div>
</form>


{{-- @push('js')
    <script>
        $(document).ready(function() {
            $('#order').on('change', function() {
                let orderId = $(this).val();
                console.log(orderId);

                if (orderId) {
                    $.ajax({
                        url: "{{ route('get.order.details') }}",
                        method: 'GET',
                        data: {
                            order_id: orderId
                        },
                        success: function(response) {
                            $('#order-details-content').html(response.html);
                        },
                        error: function() {
                            alert('Failed to fetch order details.');
                        }
                    });
                } else {
                    $('#order-details-content').html('');
                }
            });

            function updateDemandTotal(inputClass, totalClass, hiddenInputClass) {
        let total = 0;
        $('.' + inputClass).each(function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) total += val;
        });

        $('.' + totalClass).text(total.toFixed(2));
        $('.' + hiddenInputClass).val(total.toFixed(2));
    }

    $(document).ready(function() {
        $('.fabric-demand, .job-demand, .trim-demand').on('input', function() {
            updateDemandTotal('fabric-demand', 'fabric-demand-total', 'fabric-demand-total-input');
            updateDemandTotal('job-demand', 'job-demand-total', 'job-demand-total-input');
            updateDemandTotal('trim-demand', 'trim-demand-total', 'trim-demand-total-input');
        });
    });
        });
    </script>
@endpush --}}
@push('js')
<script>
    // Function to calculate and update totals
    function updateDemandTotal(inputClass, totalClass, hiddenInputClass) {
        let total = 0;
        $('.' + inputClass).each(function () {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) {
                total += val;
            }
        });

        $('.' + totalClass).text(total.toFixed(2));
        $('.' + hiddenInputClass).val(total.toFixed(2));
    }

    $(document).ready(function () {
        // Initial calculation when the form loads (this fixes your issue)
        updateDemandTotal('fabric-demand', 'fabric-demand-total', 'fabric-demand-total-input');
        updateDemandTotal('job-demand', 'job-demand-total', 'job-demand-total-input');
        updateDemandTotal('trim-demand', 'trim-demand-total', 'trim-demand-total-input');

        // Update totals on input change
        $('.fabric-demand, .job-demand, .trim-demand').on('input', function () {
            updateDemandTotal('fabric-demand', 'fabric-demand-total', 'fabric-demand-total-input');
            updateDemandTotal('job-demand', 'job-demand-total', 'job-demand-total-input');
            updateDemandTotal('trim-demand', 'trim-demand-total', 'trim-demand-total-input');
        });

        // AJAX load order details dynamically
        $('#order').on('change', function () {
            let orderId = $(this).val();

            if (orderId) {
                $.ajax({
                    url: "{{ route('get.order.details') }}",
                    method: 'GET',
                    data: {
                        order_id: orderId
                    },
                    success: function (response) {
                        $('#order-details-content').html(response.html);

                        // Recalculate totals after AJAX content is loaded
                        updateDemandTotal('fabric-demand', 'fabric-demand-total', 'fabric-demand-total-input');
                        updateDemandTotal('job-demand', 'job-demand-total', 'job-demand-total-input');
                        updateDemandTotal('trim-demand', 'trim-demand-total', 'trim-demand-total-input');
                    },
                    error: function () {
                        alert('Failed to fetch order details.');
                    }
                });
            } else {
                $('#order-details-content').html('');
            }
        });
    });
</script>
@endpush



        </div>
        </div>
    </div>

@endsection

@push('js')
<script src="{{ asset('assets/js/custom/budget-form.js') }}"></script>
@endpush
