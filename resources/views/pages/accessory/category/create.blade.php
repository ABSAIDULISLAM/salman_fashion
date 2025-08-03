<div class="table-header">
    <h4>{{__('Create New Category')}}</h4>
</div>
<div class="order-form-section">
    {{-- form start --}}
    <form action="{{ route('rm.category.store') }}" method="post" enctype="multipart/form-data" class="">
        @csrf

        <div class="row">
            <div class="col-lg-6 mt-2">
                <label>{{__('Category Name')}}</label>
                <input type="text" name="name" required class="form-control" placeholder="Category Name">
            </div>

            <div class="col-lg-6 mt-2">
                <label>{{__('Description')}}</label>
                <textarea name="description" class="form-control" placeholder="Description"></textarea>
            </div>

            <div class="col-lg-12">
                <div class="button-group text-center mt-5">
                    <a href="{{ route('rm.category.index') }}" class="theme-btn border-btn m-2">{{__('Cancel')}}</a>
                    <button class="theme-btn m-2 submit-btn">{{__('Save')}}</button>
                </div>
            </div>
        </div>
    </form>
    {{-- from end --}}
</div>

@push('js')
    <script src="{{ asset('assets/js/custom/custom.js') }}"></script>
@endpush
