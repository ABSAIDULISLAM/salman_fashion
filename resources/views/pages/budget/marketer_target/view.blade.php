@extends('layouts.blank')
<style>
    /* Ensure row borders are visible */
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6 !important;
    }
</style>
@php
    $order = $budget->order;
@endphp
@section('main_content')
    <div class="section-container print-wrapper p-0 erp-new-invice">
        <div class="erp-table-section">
            <button class="print-window theme-btn print-btn float-end"><i class="fa fa-print"></i> Print</button>
            <div class="container p-0">
                {{-- @include('pages.invoice.header', ['title' => 'Order Details']) --}}
                <div class="table-header border-0 d-flex align-items-center">
                    <img src="{{ asset(get_option('company')['logo']) }}" alt="">
                    <img class="" src="{{ asset($order->image ?? 'assets/images/icons/upload.png') }}" height="80"
                        width="100" alt="">
                </div>
                <div class="invoice-text">
                    <h2>Invoice</h2>
                </div>
                <div class="invice-detaisl">
                    <div class="bill-left-side">
                        <p><strong>Order No:</strong> {{ $order->order_no ?? '' }}</p>
                        <p><strong>Design Number:</strong> {{ $order->design_number ?? '' }}</p>
                        <p><strong>Date:</strong> {{ $budget->created_at ?? '' }}</p>
                        <p><strong>User Name:</strong> {{ $order->design_number ?? '' }}</p>
                    </div>
                </div>
                @php
                    $totalDemand =
                        (float) $budget->total_fabric_demand +
                        (float) $budget->total_job_demand +
                        (float) $budget->total_trim_demand;
                    $totalQty =
                        (float) $budget->total_fabric_qty +
                        (float) $budget->total_job_qty +
                        (float) $budget->total_trim_qty;
                    $totalValue =
                        (float) $budget->total_fabric_total +
                        (float) $budget->total_job_total +
                        (float) $budget->total_trim_total;
                    $totalDiscount =
                        (float) $budget->total_fabric_discount +
                        (float) $budget->total_job_discount +
                        (float) $budget->total_trim_discount;
                    $totalNetValue = $totalValue; //$totalValue - $totalDiscount;
                    $toatalExpense = $budget->budgetmarketerexpense->sum('amount');
                    $grandToatl = $totalNetValue + $toatalExpense;
                @endphp

                <table class="table commercial-invoice text-start table-bordered invoice-two border-0" id="erp-table">
                    <thead>
                        <tr>
                            <th>S.L</th>
                            <th>Item</th>
                            <th>Supplier</th>
                            <th>Demand</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Discount</th>
                            <th>Total</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $serial = 1; @endphp
                        @forelse ($budget->budgetmarketertargetdetails as $item)
                            @php
                                $itemName = '';
                                $supplierName = '';
                                $total = null;

                                if ($item->type === 'fabric') {
                                    $fab = App\Models\Fabrics::find($item->fabric_id);
                                    $supplier = App\Models\Party::find($item->fabric_supplier_id);
                                    $itemName = $fab?->fabric_for ?? $item->fabric_name;
                                    $supplierName = $supplier?->name ?? '';
                                    $total = $item->fabric_total;
                                } elseif ($item->type === 'job') {
                                    $jb = App\Models\Job::find($item->job_id);
                                    $supplier = App\Models\Party::find($item->job_supplier_id);
                                    $itemName = $jb?->name ?? $item->job_name;
                                    $supplierName = $supplier?->name ?? '';
                                    $total = $item->job_total;
                                } elseif ($item->type === 'trim') {
                                    $trm = App\Models\Trim::find($item->trim_id);
                                    $supplier = App\Models\Party::find($item->trim_supplier_id);
                                    $itemName = $trm?->trim_details ?? $item->trim_name;
                                    $supplierName = $supplier?->name ?? '';
                                    $total = $item->trim_total;
                                }
                            @endphp

                            @if (!empty($total))
                            <tr class="text-center">
                                <td>{{ $serial++ }}</td>
                                <td>{{ $itemName }}</td>
                                <td>{{ $supplierName }}</td>
                                <td>{{ $item->fabric_demand ?? $item->job_demand ?? $item->trim_demand }}</td>
                                <td>{{ $item->fabric_qty ?? $item->job_qty ?? $item->trim_qty }}</td>
                                <td>{{ $item->fabric_price ?? $item->job_price ?? $item->trim_price }}</td>
                                <td>{{ $item->fabric_discount ?? $item->job_discount ?? $item->trim_discount }}</td>
                                <td>{{ $total }}</td>
                                <td>
                                    @if($item->payment_status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($item->payment_status === 'unpaid')
                                        <span class="badge bg-danger">Unpaid</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->payment_status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="text-">
                            <td colspan="7" class="p-0  text-end pe-3   "><strong>{{ __('Total With Coast') }}</strong></td>
                            {{-- <td class="p-0 text-"><strong>{{ $totalDemand }}</strong></td>
                            <td class="p-0 text-"><strong>{{ $totalQty }}</strong></td>
                            <td class="p-0 text-"><strong>{{ $totalValue }}</strong></td>
                            <td class="p-0 text-"><strong>{{ $totalDiscount }}</strong></td> --}}
                            <td class="p-0 text-"><strong>{{ $totalNetValue }}+ {{ $toatalExpense }} = {{$grandToatl}}</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>


                <h6 class="mb-4"><b>Amount in word:</b>
                    {{ ucwords(amountInWords($grandToatl)) }} Taka Only </h6>

                {{-- FABRICS TABLE --}}
                {{-- @if ($budget->budgetmarketertargetdetails->where('type', 'fabric')->count())
                    <h5 class="mt-4">Fabrics</h5>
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
                            @foreach ($budget->budgetmarketertargetdetails->where('type', 'fabric') as $fabric)
                            @php
                               $supplier = App\Models\Party::where('type', 'supplier')->where('id', $fabric->fabric_supplier_id)->first();
                               $fab = App\Models\Fabrics::where('id', $fabric->fabric_id)->first();
                            @endphp
                                <tr class="text-center">
                                    <td class="text-center">{{ $supplier->name }}</td>
                                    <td class="text-center">{{ $fab->fabric_for }}</td>
                                    <td class="text-center">{{ $fabric->fabric_name }}</td>
                                    <td class="text-center">{{ $fabric->fabric_demand }}</td>
                                    <td class="text-center">{{ $fabric->fabric_qty }}</td>
                                    <td class="text-center">{{ $fabric->fabric_price }}</td>
                                    <td class="text-center">{{ $fabric->fabric_discount }}</td>
                                    <td class="text-center">{{ $fabric->fabric_total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <td colspan="3" class="p-0  text-end"><strong>{{ __('Total') }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_fabric_demand }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_fabric_qty }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_fabric_pric }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_fabric_discount }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_fabric_total }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                @endif --}}

                {{-- JOBS TABLE --}}
                {{-- @if ($budget->budgetmarketertargetdetails->where('type', 'job')->count())
                    <h5 class="mt-4">Jobs</h5>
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
                            @foreach ($budget->budgetmarketertargetdetails->where('type', 'job') as $job)
                            @php
                               $supplier = App\Models\Party::where('type', 'supplier')->where('id', $job->job_supplier_id)->first();
                               $jb = App\Models\Job::where('id', $job->job_id)->first();
                            @endphp
                                <tr class="text-center">
                                    <td class="text-center">{{ $supplier->name }}</td>
                                    <td class="text-center">{{ $jb->name }}</td>
                                    <td class="text-center">{{ $job->job_name }}</td>
                                    <td class="text-center">{{ $job->job_demand }}</td>
                                    <td class="text-center">{{ $job->job_qty }}</td>
                                    <td class="text-center">{{ $job->job_price }}</td>
                                    <td class="text-center">{{ $job->job_discount }}</td>
                                    <td class="text-center">{{ $job->job_total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <td colspan="3" class="p-0  text-end"><strong>{{ __('Total') }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_job_demand }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_job_qty }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_job_price }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_job_discount }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_job_total }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                @endif --}}

                {{-- TRIMS TABLE --}}
                {{-- @if ($budget->budgetmarketertargetdetails->where('type', 'trim')->count())
                    <h5 class="mt-4">Trims</h5>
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
                            @foreach ($budget->budgetmarketertargetdetails->where('type', 'trim') as $trim)
                            @php
                               $supplier = App\Models\Party::where('type', 'supplier')->where('id', $trim->trim_supplier_id)->first();
                               $trm = App\Models\Trim::where('id', $trim->trim_id)->first();
                            @endphp
                                <tr class="text-center">
                                    <td class="text-center">{{ $supplier->name }}</td>
                                    <td class="text-center">{{ $trm->trim_details }}</td>
                                    <td class="text-center">{{ $trim->trim_name }}</td>
                                    <td class="text-center">{{ $trim->trim_demand }}</td>
                                    <td class="text-center">{{ $trim->trim_qty }}</td>
                                    <td class="text-center">{{ $trim->trim_price }}</td>
                                    <td class="text-center">{{ $trim->trim_discount }}</td>
                                    <td class="text-center">{{ $trim->trim_total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <td colspan="3" class="p-0  text-end"><strong>{{ __('Total') }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_trim_demand }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_trim_qty }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_trim_pric }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_trim_discount }}</strong></td>
                                <td class="p-0 text-center"><strong>{{ $budget->total_trim_total }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                @endif --}}

                <div class="signature">
                    <p>{{ __('Marketer Signature') }}</p>
                    <p>{{ __('Authorized Signature') }}</p>
                </div>
            </div>
        </div>

    </div>
@endsection
