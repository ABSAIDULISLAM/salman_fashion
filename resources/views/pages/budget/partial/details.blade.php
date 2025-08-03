<div class="col-lg-12 mt-30 my-4">
    <div class="mt-3" style="width: 100%;">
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
                            <td class="text-center"> {{ $rowConsumption }}</td>
                            <input type="hidden" name="fabrics[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">
                            <td><input type="number" name="fabrics[{{ $i }}][demand]" step="any" class="form-control fabric-demand" placeholder="Total Fabric Cost"></td>
                            @php $fabricTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($allSizes) }}"><strong>Total Fabric Consumption</strong></td>
                        <td class="text-center"><strong>{{ $fabricTotalConsumption }}</strong></td>
                        <input type="hidden" name="fabric_total_consumption" value="{{ $fabricTotalConsumption }}">
                        <td><strong class="fabric-demand-total">0</strong></td>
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
                            <td class="text-center">  {{ $rowConsumption }} </td>
                            <input type="hidden" name="jobs[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">
                            <td><input type="number" name="jobs[{{ $i }}][demand]" step="any" class="form-control job-demand" placeholder="Total Job Cost"></td>
                            @php $jobTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($jobSizes) }}"><strong>Total Job Consumption</strong></td>
                        <td class="text-center"> <strong>{{ $jobTotalConsumption }}</strong> </td>
                        <input type="hidden" name="job_total_consumption" value="{{ $jobTotalConsumption }}">
                        <td> <strong class="job-demand-total">0</strong>  </td>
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

                            <td class="text-center"> {{ $rowConsumption }} </td>
                            <input type="hidden" name="trim[{{ $i }}][total_consumption]" value="{{ $rowConsumption }}">
                            <td><input type="number" name="trim[{{ $i }}][demand]" class="form-control trim-demand" step="any" placeholder="Total trim Cost"></td>
                            @php $trimTotalConsumption += $rowConsumption; @endphp
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="{{ 2 + count($trimSizes) }}"><strong>Total Trim Consumption</strong></td>
                        <td class="text-center"><strong>{{ $trimTotalConsumption }}</strong></td>
                        <input type="hidden" name="trim_total_consumption" value="{{ $trimTotalConsumption }}">
                        <td><strong class="trim-demand-total">0</strong></td>
                        <input type="hidden" name="total_trim_demand" class="trim-demand-total-input" value="0">
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

{{-- ================= Script to auto-calculate demand totals ================= --}}
<script>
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
</script>
