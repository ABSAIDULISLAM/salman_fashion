<div class="table-header">
    <h4 id="h4">{{__('Add New Mesurement')}}</h4>
</div>
<div class="order-form-section">
    <form action="{{ route('mesurment.store') }}" method="post" enctype="multipart/form-data" class="ajaxform_instant_reload4">
        @csrf
        <div class="row">

            <div class="col-lg-4 mt-2 order-lg-last">
                <div class="order-management-image">
                    <label><b>{{__('Upload Item Image')}}</b></label>
                    <label for="upload" class="upload-img">
                        <input type="file" name="image" id="upload" accept="image/*" class="d-none file-input-change" data-id="image">
                        <i><img src="{{ asset('assets/images/icons/upload.png') }}" id="image" class="img-preview" style="height: 200px; width:200px"></i>
                    </label>
                </div>
            </div>
            <div class="col-lg-8">

                <div class="row">

                    <div class="col-lg-6 mt-2">
                        <label class="table-select-lebel">{{__('Order')}}</label>
                        <div class="input-group">
                            <select name="order_no" required class="form-control" id="order_no">
                                <option value="">{{__('Select a Order')}}</option>
                                @foreach($order as $iteam)
                                    <option value="{{ $iteam->id }}">{{ $iteam->order_no }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <a href="{{ route('orders.index') }}" class="modal-btn-ctg input-group-text"><i class="fal fa-plus"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{__('Iteam Title')}}</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Enter Iteam Title">
                    </div>

                    <div class="col-lg-6 mt-2">
                        <label>{{__('Date')}}</label>
                        <input type="date" name="date" class="form-control" placeholder="Enter Date">
                    </div>

                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <td>Party Name</td>
                                    <td id="party_name">Null</td>
                                </tr>
                                <tr>
                                    <td>Type</td>
                                    <td id="types">Buyer</td>
                                </tr>
                                <tr>
                                    <td>Merchandiser</td>
                                    <td id="merchendise">Null</td>
                                </tr>
                                <tr>
                                    <td>Delivery Date</td>
                                    <td id="delivery_date">Null</td>
                                </tr>
                                <tr>
                                    <td>Total Quantity</td>
                                    <td id="qty">Null</td>
                                </tr>
                                <tr>
                                    <td>Total Price</td>
                                    <td id="total_price">Null</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row new-order-wrapper">

            <div class="col-lg-12 mt-3">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Mesurment Details</span>
                        <div>
                            <button type="button" class="btn btn-success btn-sm text-white" id="addRowFabric">+ Add Row</button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div id="fabric-container">
                            <!-- First Row -->
                            <div class="row fabric-row">
                                <div class="col-md-2">
                                    <label class="form-label">Iteam Name</label>
                                    <input type="text" class="form-control" name="iteam_name[]" placeholder="Enter Iteam Name">
                                </div>

                                <div class="col-md-5 d-flex gap-2 extra-fields">
                                </div>
                                <div class="col-md-2">
                                    <button  type="button" class="btn btn-primary btn-sm add-column_f btn-primary text-white">+ Add Column</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-0">
                <div class="button-group text-center">
                    <a href="{{ route('orders.index') }}" class="theme-btn border-btn m-2">{{__('Cancel')}}</a>
                    <button class="theme-btn m-2 submit-btn">{{__('Save')}}</button>
                </div>
            </div>
        </div>
    </form>
</div>


