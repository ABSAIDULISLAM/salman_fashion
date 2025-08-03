@extends('layouts.master')

@section('title')
    {{ __('Edit Measurement') }}
@endsection

@section('main_content')
<div class="container-fluid mt-3">
    <div class="table-header">
        <h4>{{ __('Edit Measurement') }}</h4>
    </div>
    <div class="order-form-section">
        <form action="{{ route('mesurment.update', $data->id) }}" method="POST" enctype="multipart/form-data" class="ajaxform_instant_reload4">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-4 mt-2 order-lg-last">
                    <div class="order-management-image">
                        <label><b>{{ __('Upload Item Image') }}</b></label>
                        <label for="upload" class="upload-img">
                            <input type="file" name="image" id="upload" accept="image/*" class="d-none file-input-change" data-id="image">
                            <i>
                                <img src="{{ asset('assets/images/icons/upload.png') }}" id="image" class="img-preview" style="height: 200px; width:200px">
                            </i>
                        </label>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-6 mt-2">
                            <label class="table-select-lebel">{{ __('Order') }}</label>
                            <div class="input-group">
                                <select name="order_no" required class="form-control" id="order_no">
                                    <option value="">{{ __('Select an Order') }}</option>
                                    @foreach($order as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == $data->order_id ? 'selected' : '' }}>
                                            {{ $item->order_no }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <a href="{{ route('orders.index') }}" class="modal-btn-ctg input-group-text"><i class="fal fa-plus"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{ __('Item Title') }}</label>
                            <input type="text" name="title" required class="form-control" placeholder="Enter Item Title" value="{{ $data->title }}">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{ __('Date') }}</label>
                            <input type="date" name="date" class="form-control" value="{{ \Carbon\Carbon::parse($data->date)->format('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr><td>Party Name</td><td id="party_name">Null</td></tr>
                                    <tr><td>Type</td><td id="types">Buyer</td></tr>
                                    <tr><td>Merchandiser</td><td id="merchendise">Null</td></tr>
                                    <tr><td>Delivery Date</td><td id="delivery_date">Null</td></tr>
                                    <tr><td>Total Quantity</td><td id="qty">Null</td></tr>
                                    <tr><td>Total Price</td><td id="total_price">Null</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Measurement Table -->
            <div class="row new-order-wrapper">
                <div class="col-lg-12 mt-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>{{ __('Measurement Details') }}</span>
                            <div>
                                <button type="button" class="btn btn-success btn-sm text-white" id="addRowFabric">+ Add Row</button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div id="fabric-container">
                                @php
                                    $names = json_decode($data->size_name, true)??[];
                                    $labels = json_decode($data->size_label, true)??[];
                                    $values = json_decode($data->size_value, true)??[];
                                    $num_labels = is_array($labels) ? count($labels) : 0;
                                    $rows = count($names);
                                @endphp

                                @for ($i = 0; $i < $rows; $i++)
                                    <div class="row fabric-row mt-2">
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="iteam_name[]" placeholder="Enter Item Name" value="{{ $names[$i] }}">
                                        </div>
                                        <div class="col-md-5 d-flex gap-2 extra-fields">
                                            @for ($j = 0; $j < $num_labels; $j++)
                                                @if ($i == 0)
                                                    <div class="d-flex flex-column colmns">
                                                        <input type="text" class="form-control form-control-sm" name="iteam_label[]" placeholder="Size" value="{{ $labels[$j] }}">
                                                        <input type="text" class="form-control form-control-sm" name="iteam_value[]" placeholder="Value" value="{{ $values[$j + $i * $num_labels] }}">
                                                        <button type="button" class="btn btn-danger btn-sm remove-fabric_clmn">X</button>
                                                    </div>
                                                @else
                                                    <div class="d-flex flex-column single_colm">
                                                        <input type="text" class="form-control form-control-sm" name="iteam_value[]" placeholder="Value" value="{{ $values[$j + $i * $num_labels] }}">
                                                        <button type="button" class="btn btn-danger btn-sm remove-fabric_val">X</button>
                                                    </div>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-primary btn-sm add-column_f text-white">+ Add Column</button>
                                            <button type="button" class="btn btn-danger btn-sm remove-fabric_row">X</button>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 mt-0">
                    <div class="button-group text-center">
                        <a href="{{ route('orders.index') }}" class="theme-btn border-btn m-2">{{ __('Cancel') }}</a>
                        <button class="theme-btn m-2 submit-btn">{{ __('Update') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/js/custom/booking.js') }}"></script>
<script>
    $(document).ready(function () {
        $("#addRowFabric").click(function () {
            let newRow = `<div class="row fabric-row mt-2">
                <div class="col-md-2">
                    <input type="text" class="form-control" name="iteam_name[]" placeholder="Enter Item Name">
                </div>
                <div class="col-md-5 d-flex gap-2 extra-fields"></div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-primary btn-sm add-column_f text-white">+ Add Column</button>
                    <button type="button" class="btn btn-danger btn-sm remove-fabric_row">X</button>
                </div>
            </div>`;
            $("#fabric-container").append(newRow);
        });

        $(document).on("click", ".add-column_f", function () {
            let row = $(this).closest(".fabric-row");
            if (row.is(":first-child")) {
                row.find(".extra-fields").append(`
                    <div class="d-flex flex-column colmns">
                        <input type="text" class="form-control form-control-sm" name="iteam_label[]" placeholder="Size">
                        <input type="text" class="form-control form-control-sm" name="iteam_value[]" placeholder="Value">
                        <button type="button" class="btn btn-danger btn-sm remove-fabric_clmn">X</button>
                    </div>
                `);
            } else {
                row.find(".extra-fields").append(`
                    <div class="d-flex flex-column single_colm">
                        <input type="text" class="form-control form-control-sm" name="iteam_value[]" placeholder="Value">
                        <button type="button" class="btn btn-danger btn-sm remove-fabric_val">X</button>
                    </div>
                `);
            }
        });

        $(document).on("click", ".remove-fabric_row", function () {
            $(this).closest(".fabric-row").remove();
        });
        $(document).on("click", ".remove-fabric_clmn", function () {
            $(this).closest(".colmns").remove();
        });
        $(document).on("click", ".remove-fabric_val", function () {
            $(this).closest(".single_colm").remove();
        });

        $('#order_no').on('change', function () {
            let order_no = $(this).val();
            $.ajax({
                url: "{{ route('get_order_image') }}",
                data: { 'order_no': order_no },
                success: function (data) {
                    $('#image').attr('src', data.image);
                    $('#party_name').text(data.party);
                    $('#merchendise').text(data.merchent);
                    $('#delivery_date').text(data.delivery_date);
                    $('#qty').text(data.qty);
                    $('#total_price').text('৳ ' + data.total_price);
                }
            });
        });
    });
</script>
@endpush
