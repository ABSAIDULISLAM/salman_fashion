@extends('layouts.master')

@section('title')
{{ __('Edit Category') }}
@endsection

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <div class="cards">
            <div class="table-header">
                <h4 class="mt-2">{{__('Edit Category')}}</h4>
            </div>
            <div class="order-form-section">
                <form action="{{ route('rm.material.update',$edit->id) }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Material Name')}}</label>
                            <input type="text" name="name" required class="form-control" value="{{ $edit->name }}" placeholder="Material Name">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Code')}}</label>
                            <input type="text" name="code" required class="form-control" value="{{ $edit->code }}" placeholder="Material code ">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Category')}}</label>
                            <select name="category" class="form-control" required>
                                <option value="">Select Category</option>
                                @if (!empty($category))
                                @foreach ($category as $iteam)
                                    @if ($edit->category_id == $iteam->id)
                                    <option value="{{ $iteam->id }}" selected>{{ $iteam->name }}</option>
                                    @else
                                    <option value="{{ $iteam->id }}">{{ $iteam->name }}</option>
                                    @endif
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Unit')}}</label>
                            <select name="unit" class="form-control" required>
                                <option value="">Select Unit</option>
                                @if (!empty($unit))
                                @foreach ($unit as $iteam)
                                @if ($edit->unit_id == $iteam->id)
                                <option value="{{ $iteam->id }}" selected>{{ $iteam->name }}</option>
                                @else
                                <option value="{{ $iteam->id }}">{{ $iteam->name }}</option>
                                @endif
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-lg-12 mt-2">
                            <label>{{__('Rate Per Unit (Purchases)*')}}</label>
                            <input type="text" name="rate_per_unite" required value="{{ $edit->rate_per_unite }}" class="form-control" placeholder="Rate Per Unit">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Opening Stock')}}</label>
                            <input type="text" name="opening_stock" required value="{{ $edit->opening_stock }}" class="form-control" placeholder="Opening Stock">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Alert Level')}}</label>
                            <input type="text" name="alert_level" required value="{{ $edit->alert_level }}" class="form-control" placeholder="Alert Level">
                        </div>

                        <div class="col-lg-12">
                            <div class="button-group text-center mt-5">
                                <a href="{{ route('rm.material.index') }}" class="theme-btn border-btn m-2">{{__('Cancel')}}</a>
                                <button class="theme-btn m-2 submit-btn">{{__('Save')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/js/custom/custom.js') }}"></script>
@endpush
