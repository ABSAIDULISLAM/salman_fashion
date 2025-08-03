<div class="table-header">
    <h4>{{ __('Create Target budget') }}</h4>
</div>

<form enctype="multipart/form-data" class=" store" method="POST" action="{{ route('budgets.store') }}">
    @csrf
    <div class="row table-form-section budget-form">
        <div class="col-4 mt-30">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @php
                $budget_orders = \App\Models\BudgetCost::where('assigned_user', auth()->user()->id)->get();
            @endphp
            <label>{{ __('Select a order') }}</label>
            <select name="budget_coast_id" id="orderTarget" class="form-control">
                <option value="">{{ __('Select an Order') }}</option>
                @foreach ($budget_orders as $order)
                    <option value="{{ $order->id }}">{{ $order->order_id }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-4 mt-30">
            <table class="table table-bordered small-table clr-black form-table-sm">
                <tr>
                    <td>{{ __('Payment Mode') }}</td>
                    <input type="text" name="party_id" id="party_id" class="form-control" placeholder="Party ID"
                        hidden>
                    <td><input type="text" readonly id="payment" class="form-control" placeholder="Payment Mode">
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Party Name') }}</td>
                    <td><input type="text" readonly id="party_name" class="form-control" placeholder="Party Name">
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Type') }}</td>
                    <td><input type="text" readonly id="party_type" class="form-control" placeholder="Party Type">
                    </td>
                </tr>
                <tr class="all-hide">
                    <td>{{ __('Color') }}</td>
                    <td><input type="text" name="color" readonly id="color" class="form-control clear"
                            placeholder="Color"></td>
                </tr>
                <tr class="all-hide">
                    <td>{{ __('Shipment Date') }}</td>
                    <td><input type="text" name="shipment_date" readonly id="shipment_date"
                            class="form-control datepicker clear" placeholder="Shipment Date"></td>
                </tr>
                <tr>
                    <td>{{ __('Quantity') }}</td>
                    <td><input type="text" name="qty" readonly id="quantity" value="0"
                            class="form-control clear" placeholder="Quantity"></td>
                </tr>
                <tr>
                    <td>{{ __('Unit Price') }}</td>
                    <td><input type="text" name="avg_price" readonly value="0" id="unit_price"
                            class="form-control clear" placeholder="Unit Price"></td>
                </tr>
                <tr>
                    <td>{{ __('LC Value') }}</td>
                    <td><input type="text" name="lc" readonly value="0" id="lc"
                            class="form-control clear"></td>
                </tr>
            </table>
        </div>
        <div class="col-lg-4 mt-30">
            <div class="order-management-image">
                <label><b>{{ __('Order Image') }}</b></label>
                <label id="upload" class="upload-img">
                    <i><img src="{{ asset('assets/images/icons/upload.png') }}" id="order_image"
                            class="img-preview"></i>
                </label>
            </div>
        </div>

    </div>

    <div class="row table-form-section budget-form based-on-order ">

        <div class="show" id="order-details-content">

        </div>

        <div class="col-lg-12 mt-5">
            <div class="button-group text-center">
                <button type="submit" class="theme-btn m-2 save">{{ __('Save') }}</button>
            </div>
        </div>
    </div>
</form>


@push('js')
    <script>
        $(document).ready(function() {
            $('#orderTarget').on('change', function() {
                let orderId = $(this).val();
                console.log(orderId);

                if (orderId) {
                    $.ajax({
                        url: "{{ route('get.order.details.target') }}",
                        method: 'GET',
                        data: {
                            order_id: orderId
                        },
                        success: function(response) {
                            console.log(response);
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
        });
    </script>
@endpush
