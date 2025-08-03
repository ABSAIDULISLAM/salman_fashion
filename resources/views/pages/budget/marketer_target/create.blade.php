@extends('layouts.master')

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="table-header">
                <h4>{{ __('Create budget Target') }}</h4>
            </div>



<form action="{{ route('budget.target.store') }}" method="post" >
    @csrf
    <div class="col-lg-12 mt-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Marketer Purchase</span>
            </div>
            <div class="card-body">
                <div class="row" id="variationDetail-container">
                    <div class="responsive-table m-0 order-details-content" style="min-block-size: 20px;">
                        <table class="table table-bordered text-center small-table" id="">
                            <thead>
                                <tr>
                                    <th class="p-1" style="width:2%;">SL.</th>
                                    <th class="p-1" style="width:5%;">Order No</th>
                                    <th class="p-1" style="width:6%;">Design No</th>
                                    <th class="p-1" style="width:5%;">Item Name</th>
                                    <th class="p-1" style="width:5%;">Demand</th>
                                    <th class="p-1" style="width:10%;">Qty</th>
                                    <th class="p-1" style="width:10%;">Rate</th>
                                    <th class="p-1" style="width:10%;">Discount</th>
                                    <th class="p-1" style="width:10%;">Total</th>
                                    <th class="p-1" style="width:10%;">Supplier</th>
                                    <th class="p-1" style="width:15%;">C_Note</th>
                                    <th class="p-1" style="width:5%;">C_amount</th>
                                    <th class="p-1" style="width:5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="orderBody">
                                <!-- Initial Row -->
                                <tr class="order-row">
                                    <td class="sl">1</td>
                                    <td><select name="data[0][order_no]" class="w-100 order-no" required style="border: 1px solid rgb(102, 98, 98) ">
                                            <option value="" disabled selected>{{ __('Select an Order') }}</option>
                                            @foreach ($orders as $order)
                                                <option value="{{ $order->id }}">{{ $order->order_no }}</option>
                                            @endforeach
                                        </select></td>
                                    <td><input type="number" class="w-100 design_number" name="data[0][design_number]" readonly value="" style="backgound: 1px solid rgb(160, 157, 157) "></td>
                                    <td><select name="data[0][item_id]" class="w-100 item-id" required>
                                            <option value="" disabled selected>{{ __('Select an Item') }}</option>
                                        </select></td>
                                    <td><input type="number" class="w-100 demand" name="data[0][demand]" readonly value="" style="backgound: 1px solid rgb(160, 157, 157) "></td>
                                    <td><input type="number" class="w-100 qty" name="data[0][qty]" required value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><input type="number" class="w-100 rate" name="data[0][rate]" required value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><input type="number" class="w-100 discount" name="data[0][discount]" value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><input type="number" class="w-100 total" name="data[0][total]" readonly value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><select name="data[0][supplier_id]" class="w-100 supplier_id" required style="background: rgb(241, 241, 241)">
                                            <option value="" disabled selected>{{ __('Select an Supplier') }}</option>
                                            @foreach ($suppliers as $suplier)
                                                <option value="{{ $suplier->id }}">{{ $suplier->name }}</option>
                                            @endforeach
                                        </select></td>
                                    <td><input type="text" class="w-100 c_note" name="data[0][c_note]" value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><input type="number" class="w-100 c_amount" name="data[0][c_amount]" value="" style="background: rgb(241, 241, 241)"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm text-white remove-row">x</button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5"><button type="button" class="btn btn-success btn-sm text-white" id="addRow">+ Add More</button></td>
                                    <td id="qty_total">0</td>
                                    <td id="price_total">0</td>
                                    <td id="discount_total">0</td>
                                    <td id="total_total">0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <hr>
                {{-- <div class="col-lg-12 mt">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Expense Details</span>
                        </div>
                        <div class="card-body">

                            <div class="responsive-table m-0 order-details-content" style="min-block-size: 20px;">
                                <table class="table table-bordered text-center small-table" id="">
                                    <thead>
                                        <tr>
                                            <th class="p-1" style="width:5%;">SL.</th>
                                            <th class="p-1" style="width:50%;">Expense Note</th>
                                            <th class="p-1" style="width:55%;">Expense Amount</th>
                                            <th class="p-1" style="width:55%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ExpenseBody">
                                        <!-- Initial Row -->
                                        <tr class="order-row">
                                            <td class="sl">1</td>
                                            <td><input type="text" class="w-100 expense_note" name="expense[0][expense_note]" value="" style="background: rgb(241, 241, 241)"></td>
                                            <td><input type="number" class="w-100 expense_amount" name="expense[0][expense_amount]" value="" style="background: rgb(241, 241, 241)"></td>
                                            <td><button type="button" class="btn btn-danger btn-sm text-white remove-row">x</button></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4"><button type="button" class="btn btn-success btn-sm text-white" id="addExpenseRow">+ Add More</button></td>
                                            <td id="total">0</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> --}}


                <div class="col-lg-12 mt-5">
                    <div class="button-group text-center">
                        <button type="submit" class="theme-btn m-2 save">{{ __('Save') }}</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

@push('js')
<script>
    $(document).ready(function () {
        $(document).on('change', '.order-no', function () {
            let selectedValue = $(this).val();
            let row = $(this).closest('tr'); // get the row
            $.ajax({
                url: "{{ route('get-order-marketer-purchase') }}",
                type: 'GET',
                data: {
                    order_id: selectedValue
                },
                success: function (data) {
                    console.log(data);
                    // Set design number
                    row.find('.design_number').val(data.desnNumber);

                    // Populate item dropdown
                    let itemDropdown = row.find('.item-id');
                    itemDropdown.empty();
                    itemDropdown.append('<option value="" disabled selected>Select an Item</option>');

                    data.items.forEach(function (item) {
                        itemDropdown.append(`<option value="${item.id}">${item.name}</option>`);
                    });
                }
            });
        });
        $(document).on('change', '.item-id', function () {
            let row = $(this).closest('tr');
            let order_id = row.find('.order-no').val();
            let selectedValue = $(this).val();

            $.ajax({
                url: "{{ route('marketer-purchase-item') }}",
                type: 'GET',
                data: {
                    id: selectedValue,
                    order_id: order_id,
                },
                success: function (data) {
                    console.log(data);
                    row.find('.demand').val(data.demand); // Assuming 'demand' is a key from backend
                }
            });
        });


    });

</script>
<script>
    let rowCount = 1;
    function updateTotals() {
        let totalQty = 0, totalRate = 0, totalDiscount = 0, totalTotal = 0;

        $('#orderBody tr').each(function () {
            const qty = parseFloat($(this).find('.qty').val()) || 0;
            const rate = parseFloat($(this).find('.rate').val()) || 0;
            const discount = parseFloat($(this).find('.discount').val()) || 0;

            const total = (qty * rate) - discount;
            $(this).find('.total').val(total.toFixed(2));

            totalQty += qty;
            totalRate += rate;
            totalDiscount += discount;
            totalTotal += total;
        });

        $('#qty_total').text(totalQty.toFixed(2));
        $('#price_total').text(totalRate.toFixed(2));
        $('#discount_total').text(totalDiscount.toFixed(2));
        $('#total_total').text(totalTotal.toFixed(2));
    }

    $('#addRow').click(function () {
        const newRow = $('#orderBody tr:first').clone();
        rowCount++;

        newRow.find('select, input').each(function () {
            const name = $(this).attr('name');
            if (name) {
                const newName = name.replace(/\d+/, rowCount);
                $(this).attr('name', newName).val('');
            }
        });

        newRow.find('.total').val('0');
        newRow.find('.sl').text(rowCount);
        $('#orderBody').append(newRow);
    });

    $('#orderBody').on('click', '.remove-row', function () {
        if ($('#orderBody tr').length > 1) {
            $(this).closest('tr').remove();
            updateSerialNumbers();
            updateTotals();
        }
    });

    function updateSerialNumbers() {
        $('#orderBody tr').each(function (index) {
            $(this).find('.sl').text(index + 1);
        });
    }

    $('#orderBody').on('input', '.qty, .rate, .discount', function () {
        updateTotals();
    });

    $(document).ready(function () {
        updateTotals();
    });
</script>

<script>
    $(document).ready(function () {
        let rowIndex = 1;

        $('#addExpenseRow').click(function () {
            let newRow = $('#ExpenseBody .order-row:first').clone();

            // Increment index
            rowIndex++;

            // Clear input values and update names
            newRow.find('input').each(function () {
                let name = $(this).attr('name');
                let updatedName = name.replace(/\[\d+\]/, `[${rowIndex}]`);
                $(this).attr('name', updatedName).val('');
            });

            // Update serial number
            newRow.find('.sl').text(rowIndex);

            $('#ExpenseBody').append(newRow);
        });

        // Handle row removal
        $('#ExpenseBody').on('click', '.remove-row', function () {
            if ($('#ExpenseBody .order-row').length > 1) {
                $(this).closest('.order-row').remove();
                updateSerialNumbers();
            }
        });

        // Update serial numbers after removal
        function updateSerialNumbers() {
            $('#ExpenseBody .order-row').each(function (index) {
                $(this).find('.sl').text(index + 1);
            });
        }
    });
</script>
@endpush



        </div>
    </div>
@endsection
