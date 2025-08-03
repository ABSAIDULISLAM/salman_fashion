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
                <form action="{{ route('rm.category.update',$edit->id) }}" method="post" enctype="multipart/form-data" class="ajaxform_instant_reload">
                    @csrf
                    <div class="row">

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Category Name')}}</label>
                            <input type="text" name="name" value="{{ $edit->name }}" required class="form-control" placeholder="Category Name">
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label>{{__('Description')}}</label>
                            <textarea name="description" class="form-control" placeholder="Description">{{ $edit->description }}</textarea>
                        </div>

                        <div class="col-lg-12">
                            <div class="button-group text-center mt-5">
                                <a href="{{ route('rm.category.index') }}" class="theme-btn border-btn m-2">{{__('Cancel')}}</a>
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
