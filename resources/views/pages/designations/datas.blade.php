@foreach($designations as $designation)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $designation->department->name ?? '' }}</td>
        <td>{{ $designation->name }}</td>
        <td>{{ $designation->description }}</td>
        <td class="print-d-none">
            <div class="dropdown table-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @can('designations-update')
                    {{-- <li><a href="#edit-designation" class="edit-btn" data-bs-toggle="modal"
                           data-url="{{ url('/designations') }}"
                           id="edit_{{ $designation->id }}" data-id="{{ $designation->id }}"
                           data-department_id="{{ $designation->department_id }}"
                           data-name="{{ $designation->name }}"
                           data-description="{{ $designation->description }}">
                            <i class="fal fa-pencil-alt"></i>
                            {{ __('Edit') }}
                        </a>
                    </li> --}}

                    <a class="" data-bs-toggle="modal" data-bs-target="#editModal{{ $designation->id }}"> <i class="fa fa-pencil"></i>Edit</a>


                    @endcan
                    @can('designations-delete')
                    <li>
                        <a href="{{ route('designations.destroy', $designation->id) }}" class="confirm-action" data-method="DELETE">
                            <i class="fal fa-trash-alt"></i>
                            {{ __('Delete') }}
                        </a>
                    </li>
                    @endcan
                </ul>
            </div>
        </td>
    </tr>

    <div class="modal fade" id="editModal{{ $designation->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">{{__('Edit Designation')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body order-form-section">
                <form action="{{route('designations.update', $designation->id)}}" method="post" class="" >
                    @csrf
                    @method('put')
                    <div class="add-suplier-modal-wrapper">
                        <div class="row">

                            <div class="col-lg-12 mt-1">
                                <label>{{ __('Department Name *') }}</label>
                                <select name="department_id" class="form-control" required>
                                    <option value="">Select Employee Department</option>
                                    @forelse ($departments as $item)
                                        <option value="{{ $item->id }}" {{$item->id == $designation->department_id ? 'selected': ''}}>{{ $item->name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="col-lg-12 mt-1">
                                <label>{{__('Designation Name *')}}</label>
                                <input type="text" name="name" id="designation_edit_name" value="{{$designation->name}}" required class="form-control" placeholder="Enter Designation Name">
                            </div>
                            <div class="col-lg-12 mt-1">
                                <label>{{__('Description')}}</label>
                                <textarea name="description" id="designation_edit_description" class="form-control" placeholder="Enter Description">{{$designation->description}}</textarea>
                            </div>
                            <div class="col-lg-12">
                                <div class="button-group text-center mt-3">
                                    <button type="reset" class="theme-btn border-btn m-2">{{__('Reset')}}</button>
                                    <button class="theme-btn m-2 submit-btn">{{__('Save')}}</button>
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
