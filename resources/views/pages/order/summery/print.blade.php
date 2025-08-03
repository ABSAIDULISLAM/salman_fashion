@extends('layouts.blank')
<style>
    /* Ensure row borders are visible */
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6 !important;
    }
</style>
@section('main_content')
    <div class="section-container print-wrapper p-0 erp-new-invice">
        <div class="erp-table-section">
            <button class="print-window theme-btn print-btn float-end"><i class="fa fa-print"></i> Print</button>
            <div class="container p-0">
                {{-- @include('pages.invoice.header', ['title' => 'Order Details']) --}}
                <div class="table-header border-0 d-flex align-items-center">
                    <img src="{{ asset(get_option('company')['logo']) }}" alt="">
                    <img class="" src="{{ asset($order->image ?? 'assets/images/icons/upload.png') }}" height="100" width="100" alt="">
                </div>
                <div class="invoice-text">
                    <h2>Order Details</h2>
                </div>
                <div class="invice-detaisl">
                    <div class="bill-left-side">
                        <p><strong>Party Name:</strong> {{ $order->party->name ?? '' }}</p>
                        <p><strong>Address:</strong> {{ $order->party->address ?? '' }}</p>
                        <p><strong>Consignee & Notify:</strong> {{ $order->invoice_details['consignee'] ?? '' }}</p>
                        <p><strong>Designers:</strong> {{ $order->designer_name ?? '' }}</p>
                        <p><strong>Design Number:</strong> {{ $order->design_number ?? '' }}</p>
                        <p><strong>Requisition Number:</strong> {{ $order->requisition_number ?? '' }}</p>
                    </div>
                    <div class="bill-right-side">
                        <p><b>Order No:</b> {{ $order->order_no }}</p>
                        <p><b>Contact Date:</b>
                            {{ date('d-M-Y', strtotime($order->invoice_details['contact_date'] ?? '')) }}</p>
                        <p><b>Negotiation Period:</b> {{ $order->invoice_details['negotiation'] ?? '' }}</p>
                        <p><b>Port of Loading:</b> {{ $order->invoice_details['loading'] ?? '' }}</p>
                        <p><b>Shipment Date:</b> {{ $order->shipmentDates }}</p>
                        <p><b>Event:</b> {{ $order->season }}</p>
                        {{-- <p><b>Shipment Mode:</b> {{ $order->shipment_mode }}</p> --}}
                    </div>

                </div>
                <table class="table commercial-invoice text-start table-bordered invoice-two border-0" id="erp-table">
                    <thead>
                        <tr>
                            <th>S.L</th>
                            <th>PRODUCT CODE</th>
                            <th>DESCRIPTION</th>
                            <th>SIZE</th>
                            <th>QTY</th>
                            <th>UNIT PRICE</th>
                            <th>TOTAL PRICE</th>
                        </tr>
                    <tbody>
                        @foreach ($order->orderDetails as $detail)
                            <tr>
                                @if ($loop->first)
                                    <td rowspan="{{ $detail->count() }}">{{ $loop->iteration }}</td>
                                @endif
                                <td>{{ $detail->style ?? '' }}</td>
                                <td>{{ $detail->item }}</td>
                                <td>{{ $detail->color }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>
                                    @if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin')
                                        {{ $detail->unit_price }}
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>@if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin')
                                    {{ currency_format($detail->total_price) }}
                                    @else
                                    -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                        <td colspan="5" class="text-end"><b>Total</b></td>
                        <td>
                            @if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin')
                                <b class="total_qty">{{ $order->orderDetails->sum('qty') }}</b>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                        @if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin')
                            <b class="final_total_price">{{ currency_format($order->orderDetails->sum('total_price')) }}</b>
                        @else
                           -
                        @endif
                        </td>
                    </tr>
                </table>
                <h5 class="mb-lg-3"><b>Amount in word:</b>
                    {{ ucwords(amountInWords($order->orderDetails->sum('total_price'))) }} Taka</h5>


                <p><strong>Remark:</strong> {{ $order->invoice_details['remarks'] ?? '' }}</p>

                <div class="card mt-3" style="width: full;">
                    <div class="card-header">Design Instraction</div>
                    <div class="card-body">
                        {{ $order->design_instraction ?? 'null' }}
                    </div>
                </div>

                <div class="card mt-3" style="width: full;">
                    <div class="card-header">Merchandising Note</div>
                    <div class="card-body">
                        {{ $order->mearchandising_note ?? 'null' }}
                    </div>
                </div>

                <div class="mt-3" style="width: 100%;">
                    <h4>Fabric Details</h4>
                    @php
                        // Collect all unique sizes for header
                        $allSizes = $order->fabrics
                            ->flatMap(function ($fabric) {
                                return $fabric->fabric_size->pluck('size');
                            })
                            ->unique()
                            ->sort()
                            ->values();
                    @endphp

                    <table class="table table-bordered text-center bg-light">
                        <thead class="table-dark">
                            <tr>
                                <th class="p-2">Fabric For</th>
                                <th class="p-2">Fabric Name</th>
                                @foreach ($allSizes as $size)
                                    <th class="p-2">{{ $size }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->fabrics as $fabric)
                                <tr>
                                    <td class="align-middle">{{ $fabric->fabric_for }}</td>
                                    <td class="align-middle">{{ $fabric->name }}</td>

                                    @foreach ($allSizes as $size)
                                        @php
                                            $matchingSize = $fabric->fabric_size->firstWhere('size', $size);
                                        @endphp
                                        <td class="align-middle">
                                            {{ $matchingSize ? $matchingSize->consumption : '-' }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Job Sequence --}}
                <div class="mt-3 w-100">
                    <h4>Job Sequence</h4>
                    <table class="table table-bordered text-center bg-light">
                        <thead class="table-dark">
                            <tr>
                                <th class="p-2">Job For</th>
                                <th class="p-2">Job Name</th>
                                @php
                                    $sizes = [];
                                    foreach ($order->jobs as $job) {
                                        foreach ($job->job_size as $size) {
                                            if (!in_array($size->size, $sizes)) {
                                                $sizes[] = $size->size;
                                            }
                                        }
                                    }
                                @endphp
                                @foreach ($sizes as $size)
                                    <th class="p-2">{{ $size }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->jobs as $job)
                                <tr>
                                    <td class="align-middle">{{ $job->job_for }}</td>
                                    <td class="align-middle">{{ $job->name }}</td>
                                    @foreach ($sizes as $sizeLabel)
                                        @php
                                            $found = collect($job->job_size)->firstWhere('size', $sizeLabel);
                                        @endphp
                                        <td class="align-middle">{{ $found->consumption ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Trim & Accessory Details --}}
                <div class="mt-3 w-100">
                    <h4>Trim & Accessory Details</h4>
                    <table class="table table-bordered text-center bg-light">
                        <thead class="table-dark">
                            <tr>
                                <th class="p-2">Trim & Accessory</th>
                                <th class="p-2">Details</th>
                                @php
                                    $trimSizes = [];
                                    foreach ($order->trim as $trm) {
                                        foreach ($trm->trim_size as $size) {
                                            if (!in_array($size->size, $trimSizes)) {
                                                $trimSizes[] = $size->size;
                                            }
                                        }
                                    }
                                @endphp
                                @foreach ($trimSizes as $size)
                                    <th class="p-2">{{ $size }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->trim as $trm)
                                <tr>
                                    <td class="align-middle">{{ $trm->accessory->name ?? 'N/A' }}</td>
                                    <td class="align-middle">{{ $trm->trim_details }}</td>
                                    @foreach ($trimSizes as $sizeLabel)
                                        @php
                                            $found = collect($trm->trim_size)->firstWhere('size', $sizeLabel);
                                        @endphp
                                        <td class="align-middle">{{ $found->consumption ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>




                <h5>Product Variation</h5>
                <table class="table table-bordered text-center bg-light">
                    <thead class="table-dark">
                        <tr>
                            <th class="p-2">Serial</th>
                            <th class="p-2">Variation Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $variation_details = json_decode($order->variation_details, true) ?? [];
                        @endphp

                        @foreach ($variation_details as $index => $detail)
                            <tr>
                                <td class="align-middle">{{ $index + 1 }}</td>
                                <td class="align-middle">{{ $detail }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


                @include('pages.invoice.main-footer')
            </div>
        </div>

    </div>
@endsection
