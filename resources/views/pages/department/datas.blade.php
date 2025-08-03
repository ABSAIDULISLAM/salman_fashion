@foreach($departments as $designation)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $designation->name }}</td>
        <td>{{ $designation->description }}</td>
        <td class="print-d-none">
            <div class="dropdown table-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @can('designations-update')
                    <li>
                        <a class="edit-btn" data-bs-toggle="modal" data-bs-target="#edit-department_{{ $designation->id }}">
                            <i class="fal fa-pencil-alt"></i>
                            {{ __('Edit') }}
                        </a>
                    </li>
                    @endcan
                    @can('designations-delete')
                    <li>
                        <a href="{{ route('departments.destroy', $designation->id) }}" class="confirm-action" data-method="DELETE">
                            <i class="fal fa-trash-alt"></i>
                            {{ __('Delete') }}
                        </a>
                    </li>
                    @endcan
                </ul>
            </div>
        </td>
    </tr>

    <div class="modal fade" id="edit-department_{{ $designation->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">{{__('Edit Department')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body order-form-section">
                <form action="{{ route('departments.update', $designation->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="add-suplier-modal-wrapper">
                        <div class="row">
                            <input type="hidden" name="id" value="{{ $designation->id }}" hidden class="form-control">
                            <div class="col-lg-12 mt-1">
                                <label>{{__('Designation Name *')}}</label>
                                <input type="text" name="name" value="{{ $designation->name }}" required class="form-control" placeholder="Enter Department Name">
                            </div>
                            <div class="col-lg-12 mt-1">
                                <label>{{__('Description')}}</label>
                                <textarea name="description" class="form-control" placeholder="Enter Description">{{ $designation->description }}</textarea>
                            </div>
                            <div class="col-lg-12">
                                <div class="button-group text-center mt-3">
                                    <button type="reset" class="theme-btn border-btn m-2">{{__('Reset')}}</button>
                                    <button class="theme-btn m-2" type="submit">{{__('Save')}}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endforeach
