@extends('layouts.master')

@section('title')
    {{ __('Accessories Order List') }}
@endsection

@section('main_content')
    <div class="erp-table-section">
        <div class="container-fluid">
            <form action="{{ isset($editMaterial) ? route('materials.update', $editMaterial->id) : route('materials.save') }}" method="post">
                @csrf
                @if(isset($editMaterial))
                    @method('PUT')
                @endif
                <div class="cards">
                    <div class="col-lg-12 mt-3">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span>{{ isset($editMaterial) ? 'Edit Material' : 'Insert Materials' }}</span>
                            </div>
                            <div class="card-body">
                                <div class="row" id="variationDetail-container">
                                    <div class="col-lg-3 fabric-column">
                                        <div class="form-group">
                                            <label for="">Materials Name</label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Materials Name" value="{{ $editMaterial->name ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 fabric-column">
                                        <label class="table-select-lebel">Type</label>
                                        <div class="input-group">
                                            <select name="type" required class="form-control table-select remove-bg-table-select">
                                                <option value="1" {{ isset($editMaterial) && $editMaterial->type == '1' ? 'selected' : '' }}>Fabric</option>
                                                <option value="2" {{ isset($editMaterial) && $editMaterial->type == '2' ? 'selected' : '' }}>Job Sequence</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (session('success'))
                            <p style="color: green;">{{ session('success') }}</p>
                        @endif
                    </div>
                    <div class="col-lg-12 mt-0">
                        <div class="button-group text-center">
                            <button class="theme-btn m-2 submit-btn">{{ isset($editMaterial) ? 'Update' : 'Save' }}</button>
                            @if(isset($editMaterial))
                                <a href="{{ route('materials.index') }}" class="theme-btn m-2 btn-secondary">Cancel</a>
                            @endif
                        </div>
                    </div>
                </form>

                    <div class="col-lg-12 table-form-section">
                        <div class="table-responsive responsive-table mt-4 pb-3">
                            <table class="table table-two daily-production-table-print mw-1000" id="erp-table">
                                <thead>
                                    <tr>
                                        <th><strong>ID</strong></th>
                                        <th><strong>Name</strong></th>
                                        <th><strong>Type</strong></th>
                                        <th><strong>Action</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($Materials as $index => $material)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $material->name }}</td>
                                        <td>{{ $material->type == '1' ? 'Fabric' : 'Job Sequence' }}</td>
                                        <td>
                                            <a href="{{ route('materials.edit', $material->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('materials.delete', $material->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/js/custom/accessories.js') }}"></script>
@endpush
