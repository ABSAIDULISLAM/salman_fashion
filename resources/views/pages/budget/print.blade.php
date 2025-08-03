@extends('layouts.blank')

@section('main_content')
    <div class="section-container print-wrapper p-0 A4-paper">
        <div class="erp-table-section">
            <div class="container-fluid">
                <a target="_blank" onclick="window.print()" class="theme-btn print-btn float-end">
                    <i class="fa fa-print"></i> Print
                </a>

                <div class="table-header justify-content-center border-0 d-block text-center">
                    @include('pages.invoice.header2')
                    <h4 class="mt-2">{{ __('COST BUDGET') }}</h4>
                </div>

                <div class="row">
                    <div class="col-4 mt-30">
                        <table class="table table-bordered small-table clr-black">
                            <tr>
                                <td>{{ __('PRE-COSTING DATE') }}</td>
                                <td>{{ $budget->pre_cost_date }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('POST-COSTING DATE') }}</td>
                                <td>{{ $budget->post_cost_date }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Party Name') }}</td>
                                <td>{{ $budget->order->party->name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Type') }}</td>
                                <td>{{ $budget->order->party->type ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('PAYMENT MODE') }}</td>
                                <td>{{ $budget->order->payment_mode ?? '' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-4 mt-30">
                        <table class="table table-bordered small-table clr-black">
                            <tr>
                                <td>{{ __('STYLE') }}</td>
                                <td>{{ $budget->order_info['style'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('COLOR') }}</td>
                                <td>{{ $budget->order_info['color'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><b>{{ __('QUANTITY') }}</b></td>
                                <td>{{ $budget->order_info['qty'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('UNIT PRICE') }}</td>
                                <td>{{ currency_format($budget->order_info['unit_price'] ?? '') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('LC VALUE') }}</td>
                                <td>{{ currency_format($budget->order_info['lc'] ?? '') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-lg-4 col-4  mt-20">
                        <div class="order-management-image">
                            <label><b>{{ __('Item Picture') }}</b></label>
                            <label id="upload" class="upload-img budget-upload-img">
                                <i>
                                    <img src="{{ asset($budget->order->image ?? 'assets/images/icons/upload.png') }}"
                                        class="img-preview">
                                </i>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="tables mt-4">

                    {{-- Fabric Table --}}
                    @php
                        $order = $budget->order;
                        $allSizes = $order->fabrics
                            ->flatMap(fn($f) => $f->fabric_size->pluck('size'))
                            ->unique()
                            ->sort()
                            ->values();
                        $fabricTotal = 0;
                    @endphp
                    <div class="responsive-table order-details-content mb-4">
                        <table class="table table-sm table-bordered text-center small-table">
                            <thead>
                                <tr>
                                    <th class="p-0">{{ __('Fabric For') }}</th>
                                    <th class="p-0">{{ __('Fabric Name') }}</th>
                                    @foreach ($allSizes as $size)
                                        <th class="p-0">{{ $size }}</th>
                                    @endforeach
                                    <th class="p-0">{{ __('Total Consumption') }}</th>
                                    <th class="p-0">{{ __('Demand') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->fabrics as $fabric)
                                    @php
                                        $rowCons = 0;
                                        foreach ($allSizes as $size) {
                                            $m = $fabric->fabric_size->firstWhere('size', $size);
                                            $c = $m->consumption ?? 0;
                                            $q =
                                                $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                    ?->qty ?? 0;
                                            $rowCons += $c * $q;
                                        }
                                        $fabricTotal += $rowCons;

                                        // Filter budget details for this fabric and current budget/order
                                        $matchedDetails = $budget->details
                                            ->where('budget_cost_id', $budget->id)
                                            ->where('order_id', $order->id)
                                            ->where('fab_id', $fabric->id);
                                    @endphp

                                    <tr>
                                        <td class="p-0">{{ $fabric->fabric_for }}</td>
                                        <td class="p-0">{{ $fabric->name }}</td>

                                        @foreach ($allSizes as $size)
                                            @php
                                                $m = $fabric->fabric_size->firstWhere('size', $size);
                                                $c = $m->consumption ?? 0;
                                                $q =
                                                    $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                        ?->qty ?? 0;
                                            @endphp
                                            <td class="p-0">{{ $c }} * {{ $q }}</td>
                                        @endforeach

                                        <td class="p-0">{{ $rowCons }}</td>

                                        {{-- Show all matched fab_size_demand values --}}
                                        @foreach ($matchedDetails as $detail)
                                            <td class="p-0">{{ currency_format($detail->fab_size_demand ?? 0) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="{{ 2 + count($allSizes) }}" class="p-0"><strong>{{ __('Total Fabric Consumption') }}</strong></td>
                                    <td class="p-0"><strong>{{ $fabricTotal }}</strong></td>
                                    <td class="p-0"><strong>{{ $budget->total_fab_demand }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Job Table --}}
                    @php
                        $jobSizes = $order->jobs
                            ->flatMap(fn($j) => $j->job_size->pluck('size'))
                            ->unique()
                            ->sort()
                            ->values();
                        $jobTotal = 0;
                    @endphp
                    <div class="responsive-table order-details-content mb-4">
                        <table class="table table-sm table-bordered text-center small-table">
                            <thead>
                                <tr>
                                    <th class="p-0">{{ __('Job For') }}</th>
                                    <th class="p-0">{{ __('Job Name') }}</th>
                                    @foreach ($jobSizes as $size)
                                        <th class="p-0">{{ $size }}</th>
                                    @endforeach
                                    <th class="p-0">{{ __('Total Consumption') }}</th>
                                    <th class="p-0">{{ __('Demand') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->jobs as $job)
                                    @php
                                        $rowCons = 0;
                                        foreach ($jobSizes as $size) {
                                            $m = $job->job_size->firstWhere('size', $size);
                                            $c = $m->consumption ?? 0;
                                            $q =
                                                $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                    ?->qty ?? 0;
                                            $rowCons += $c * $q;
                                        }
                                        $jobTotal += $rowCons;

                                        $matchedDetailsJob = $budget->details
                                            ->where('budget_cost_id', $budget->id)
                                            ->where('order_id', $order->id)
                                            ->where('job_id', $job->id);
                                    @endphp

                                    <tr>
                                        <td class="p-0">{{ $job->job_for }}</td>
                                        <td class="p-0">{{ $job->name }}</td>
                                        @foreach ($jobSizes as $size)
                                            @php
                                                $m = $job->job_size->firstWhere('size', $size);
                                                $c = $m->consumption ?? 0;
                                                $q =
                                                    $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                        ?->qty ?? 0;
                                            @endphp
                                            <td class="p-0">{{ $c }} * {{ $q }}</td>
                                        @endforeach
                                        <td class="p-0">{{ $rowCons }}</td>

                                        {{-- <td class="p-0">{{ currency_format($job->demand ?? 0) }}</td> --}}
                                        @foreach ($matchedDetailsJob as $detail)
                                            <td class="p-0">{{ currency_format($detail->job_size_demand ?? 0) }}</td>
                                        @endforeach

                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="{{ 2 + count($jobSizes) }}" class="p-0"> <strong>{{ __('Total Job Consumption') }}</strong></td>
                                    <td class="p-0"><strong>{{ $jobTotal }}</strong></td>
                                    <td class="p-0"><strong>{{ $budget->total_job_demand }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Trim Table --}}
                    @php
                        $trimSizes = $order->trim
                            ->flatMap(fn($t) => $t->trim_size->pluck('size'))
                            ->unique()
                            ->sort()
                            ->values();
                        $trimTotal = 0;
                    @endphp
                    <div class="responsive-table order-details-content mb-4">
                        <table class="table table-sm table-bordered text-center small-table">
                            <thead>
                                <tr>
                                    <th class="p-0">{{ __('Trim & Accessory') }}</th>
                                    <th class="p-0">{{ __('Details') }}</th>
                                    @foreach ($trimSizes as $size)
                                        <th class="p-0">{{ $size }}</th>
                                    @endforeach
                                    <th class="p-0">{{ __('Total Consumption') }}</th>
                                    <th class="p-0">{{ __('Demand') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->trim as $trm)
                                    @php
                                        $rowCons = 0;
                                        foreach ($trimSizes as $size) {
                                            $m = $trm->trim_size->firstWhere('size', $size);
                                            $c = $m->consumption ?? 0;
                                            $q =
                                                $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                    ?->qty ?? 0;
                                            $rowCons += $c * $q;
                                        }
                                        $trimTotal += $rowCons;

                                        $matchedDetailsTrim = $budget->details
                                            ->where('budget_cost_id', $budget->id)
                                            ->where('order_id', $order->id)
                                            ->where('trim_id', $trm->id);
                                    @endphp
                                    <tr>
                                        <td class="p-0">{{ $trm->accessory->name ?? 'N/A' }}</td>
                                        <td class="p-0">{{ $trm->trim_details }}</td>
                                        @foreach ($trimSizes as $size)
                                            @php
                                                $m = $trm->trim_size->firstWhere('size', $size);
                                                $c = $m->consumption ?? 0;
                                                $q =
                                                    $order->orderDetails->firstWhere('id', $m->order_detail_id ?? 0)
                                                        ?->qty ?? 0;
                                            @endphp
                                            <td class="p-0">{{ $c }} * {{ $q }}</td>
                                        @endforeach
                                        <td class="p-0">{{ $rowCons }}</td>
                                        @foreach ($matchedDetailsTrim as $detail)
                                            <td class="p-0">{{ currency_format($detail->trim_size_demand ?? 0) }}</td>
                                        @endforeach

                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="{{ 2 + count($trimSizes) }}" class="p-0"> <strong>{{ __('Total Trim Consumption') }}</strong></td>
                                    <td class="p-0"><strong>{{ $trimTotal }}</strong></td>
                                    <td class="p-0"><strong>{{ $budget->total_trim_demand }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="signature-section">
                        <div class="signature-block">
                            <div class="line"></div>
                            <div class="label">Merchandiser</div>
                        </div>
                        <div class="signature-block">
                            <div class="line"></div>
                            <div class="label">Asst. Manager of Merchandising</div>
                        </div>
                        <div class="signature-block">
                            <div class="line"></div>
                            <div class="label">Head of Merchandising</div>
                        </div>
                        <div class="signature-block">
                            <div class="line"></div>
                            <div class="label">Managing Director</div>
                        </div>
                    </div>

                    <style>
                        .signature-section {
                            display: flex;
                            justify-content: space-between;
                            margin-top: 50px;
                            padding: 0 40px;
                            font-family: Arial, sans-serif;
                            gap: 20px; /* Add spacing between each block */
                        }

                        .signature-block {
                            text-align: center;
                            width: 200px;
                            padding: 0 10px;
                        }

                        .signature-block .line {
                            border-top: 1px solid #000;
                            margin-bottom: 10px;
                            margin-top: 60px; /* Increase top margin for more spacing */
                            height: 1px;
                        }

                        .signature-block .label {
                            font-weight: bold;
                            font-size: 14px;
                            color: #000;
                            margin-top: 5px;
                        }

                        @media print {
                            .signature-section {
                                page-break-inside: avoid;
                                gap: 30px; /* Ensure spacing in print */
                            }

                            .signature-block {
                                padding: 0 15px;
                            }

                            .signature-block .line {
                                margin-top: 70px; /* Ensure proper spacing when printed */
                            }
                        }
                    </style>

                </div>

            </div>
        </div>
    </div>
@endsection
