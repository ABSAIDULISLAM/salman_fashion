@extends('layouts.blank')
<style>

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6 !important;
    }
</style>
<style>
@media print {
    @page {
        size: A4 portrait;
        margin: 5mm 10mm; /* উপরে নিচে 5mm, বাঁ ও ডানদিকে 10mm */
    }

    html, body {
        width: 100%;
        margin: 0;
        padding: 0;
        font-size: 10px;
    }

    .container {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 auto !important;
    }

    .table {
        width: 100% !important;
        table-layout: fixed;
        word-wrap: break-word;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        white-space: normal; /* nowrap দিলে content ভেঙে যায় না */
        font-size: 9px;
        padding: 3px 5px !important;
        border: 1px solid #000 !important;
    }

    .print-wrapper {
        overflow: visible !important;
        padding: 0 !important;
    }

    .print-btn {
        display: none !important;
    }
}
</style>


@php
    $details = $data->details;
@endphp
@section('main_content')
    <div class="section-container print-wrapper p-0 erp-new-invice">
        <div class="erp-table-section">
            <button class="print-window theme-btn print-btn float-end"><i class="fa fa-print"></i> Print</button>
            <div class="container p-0">
                <div class="table-header border-0 d-flex align-items-center">
                    <img src="{{ asset(get_option('company')['logo']) }}" alt="">
                </div>
                <div class="invoice-text">
                    <h2>Invoice</h2>
                </div>
                <div class="invice-detaisl">
                    <div class="bill-left-side">
                        <p><strong>Invoice No:</strong> {{ $data->invoice_no ?? '' }}</p>
                        <p><strong>Date:</strong> {{ $data->created_at ?? '' }}</p>
                    </div>
                </div>
                <table class="table commercial-invoice text-start table-bordered invoice-two border-0" id="erp-table">
                    <thead>
                        <tr>
                            <th class="p-1" style="width:5%;">SL.</th>
                            <th class="p-1" style="width:15%;">Order No</th>
                            <th class="p-1" style="width:10%;">Design No</th>
                            <th class="p-1" style="width:15%;">Item Name</th>
                            <th class="p-1" style="width:10%;">Demand</th>
                            <th class="p-1" style="width:10%;">Qty</th>
                            <th class="p-1" style="width:10%;">Rate</th>
                            <th class="p-1" style="width:10%;">Discount</th>
                            <th class="p-1" style="width:10%;">Total</th>
                            <th class="p-1" style="width:10%;">E_Cost</th>
                            <th class="p-1" style="width:10%;" class="font-size:10px;">E_Cost amount</th>
                            <th class="p-1" style="width:10%;">Grand_Total</th>
                            <th class="p-1" style="width:10%;">Supplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalDemand = 0;
                            $totalQty = 0;
                            $totalRate = 0;
                            $totalDiscount = 0;
                            $totalcost = 0;
                            $grandTotal = 0;
                            $total = 0;
                            $totalFooter = 0;
                        @endphp
                        @forelse ($details as $item)
                            @php
                                $totalDemand += $item->demand;
                                $totalQty += $item->qty;
                                $totalRate += $item->rate;
                                $totalDiscount += $item->discount;
                                $totalcost += $item->c_amount;
                                $total += $item->total;
                                $grandTotal = $item->total + $item->c_amount;
                                $totalFooter += $grandTotal;
                            @endphp
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->order_id ?? '' }}</td>
                                <td>{{ $item->design_number ?? '' }}</td>
                                <td>
                                    {{ $item->item_id
                                        ? ($item->fabric
                                            ? $item->fabric->fabric_for
                                            : ($item->job
                                                ? $item->job->name
                                                : ($item->trim
                                                    ? $item->trim->trim_details
                                                    : '')))
                                        : '' }}
                                </td>
                                <td>{{ $item->demand ?? 0 }}</td>
                                <td>{{ $item->qty ?? 0 }}</td>
                                <td>{{ $item->rate ?? 0 }}</td>
                                <td>{{ $item->discount ?? 0 }}</td>
                                <td>{{ $item->total ?? '' }}</td>
                                <td>{{ $item->c_note ?? '' }}</td>
                                <td>{{ $item->c_amount ?? '' }}</td>
                                <td>{{ $grandTotal ?? 0 }}</td>
                                <td>{{ $item->supplier->name ?? '' }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="20" class="text-center">No data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="text-end">
                            <td colspan="4" class="text-end"><strong>Total</strong></td>
                            <td><strong>{{ $totalDemand }}</strong></td>
                            <td><strong>{{ $totalQty }}</strong></td>
                            <td><strong>{{ $totalRate }}</strong></td>
                            <td><strong>{{ $totalDiscount }}</strong></td>
                            <td><strong>{{ $total }}</strong></td>
                            <td><strong></strong></td>
                            <td><strong>{{ $totalcost }}</strong></td>
                            <td><strong>{{ $totalFooter }}</strong></td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>

                </table>

                <h6 class="mb-4"><b>Amount in word:</b>
                    <strong>{{ $totalFooter }}</strong> - ({{ ucwords(amountInWords($totalFooter)) }} Taka Only )
                </h6>
                <div class="signature">
                    <p>{{ __('Marketer Signature') }}</p>
                    <p>{{ __('Authorized Signature') }}</p>
                </div>
            </div>
        </div>

    </div>
@endsection
