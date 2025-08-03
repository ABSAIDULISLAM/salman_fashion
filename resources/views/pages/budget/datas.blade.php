@foreach ($budgets as $budget)
    <tr>
        <td>{{ $loop->iteration }} <i class="{{ request('id') == $budget->id ? 'fas fa-bell text-red' : '' }}"></i></td>
        <td class="fw-bold"><a href="{{ route('budget.print', $budget->id) }}" target="_blank"
                class="text-primary">{{ $budget->order->order_no ?? '' }}</a></td>
        <td>{{ $budget->order->design_number ?? '' }}</td>
        <td>
            @can('budgets-create')
                {{ $budget->order->party->name ?? '' }}
            @endcan
        </td>
        <td>{{ $budget->order->party->type ?? '' }}</td>
        <td class="fw-bold text-dark">
            @can('budgets-create')
                {{ $budget->order_quantity ?? '' }}
            @endcan
        </td>
        <td class="fw-bold text-dark">
            @can('budgets-create')
                {{ currency_format((float) ($budget->avg_regular_price ?? 0)) }}
            @endcan
        </td>
        <td class="fw-bold text-dark">
            @can('budgets-create')
                {{ currency_format((float) ($budget->lc ?? 0)) }}
            @endcan
        </td>
        <td>
            @can('budgets-update')
                <button class="btn btn-sm btn-success add-budget text-white" data-bs-toggle="modal"
                    data-bs-target="#AssignUser_{{ $budget->id }}"><i class="fas fa-plus"></i>Add</button>
            @endcan

        </td>
        {{-- <td class="fw-bold text-dark">{{ $budget->user->name ?? '' }}</td> --}}
        <td class="fw-bold text-dark">
            @php
                $assignedUserIds = json_decode($budget->assigned_user, true);
                $assignedUsers = \App\Models\User::whereIn('id', $assignedUserIds ?? [])->get();
            @endphp

            @foreach ($assignedUsers as $user)
                <span class="badge bg-secondary">{{ $user->name }}</span> <br>
            @endforeach
        </td>

        <td>
            <span
                class="
                {{ $budget->status == 'pending'
                    ? 'badge bg-warning'
                    : ($budget->status == 'approved'
                        ? 'badge bg-primary'
                        : ($budget->status == 'rejected'
                            ? 'badge bg-success'
                            : 'badge bg-danger')) }}"
                title="{{ $budget->meta['reason'] ?? '' }}">
                {{ $budget->status == 'pending' ? 'Pending' : ($budget->status == 'approved' ? 'Approved' : 'Reject') }}
            </span>
        </td>
        <td>
            @can('budgets-read')

                    <a href="{{ route('budgets.target.create', ['id' => $budget->id]) }}" target="_blank" title="{{ __('Create Budget Buying') }}"><i
                                    class="fas fa-plus"></i>
                                {{ __('Create') }}</a>
            @endcan

        </td>
        <td class="print-d-none">
            <div class="dropdown table-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @can('budgets-create')
                        <li><a href="{{ route('budget.print', $budget->id) }}" target="_blank"><i class="fas fa-print"></i>
                                {{ __('Print') }}</a></li>
                    @endcan
                    @if ($budget->status == 'pending')
                        <li>
                            <a href="javascript:void(0)"
                                action="{{ route('budget.status', ['id' => $budget->id, 'status' => 2]) }}"
                                class="change-status">
                                <i class="far fa-check-circle"></i>
                                {{ __('Approved') }}
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                action="{{ route('budget.status', ['id' => $budget->id, 'status' => 0]) }}"
                                class="change-status">
                                <i class="far fa-times-circle"></i>
                                {{ __('Reject') }}
                            </a>
                        </li>
                    @endif
                    @if (check_permission($budget->created_at, 'budgets', $budget->user_id))
                        @can('budgets-update')
                            <li><a
                                    href="{{ route('budget.order.edit', ['id' => $budget->id, 'order_no' => $budget->order->id]) }}"><i
                                        class="fal fa-pencil-alt"></i> {{ __('Edit') }} </a></li>
                        @endcan
                        @can('budgets-delete')
                            <li>
                                <a href="{{ route('budgets.destroy', $budget->id) }}" class="confirm-action"
                                    data-method="DELETE">
                                    <i class="fal fa-trash-alt"></i>
                                    {{ __('Delete') }}
                                </a>
                            </li>
                        @endcan
                    @elseif ($budget->user_id == auth()->id())
                        <li>
                            <a href="{{ route('notifications.send-request', ['id' => $budget->id, 'model' => 'Costbudget']) }}"
                                class="confirm-action" data-method="GET">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ __('Permission Request') }}
                            </a>
                        </li>
                    @endif
                    {{-- @can('budgets-read')
                        <li><a href="{{ route('budgets.target.create', ['id' => $budget->id]) }}" target="_blank"><i
                                    class="fas fa-plus"></i>
                                {{ __('Create target Budget') }}</a></li>
                    @endcan --}}
                </ul>
            </div>
        </td>
    </tr>

    <!-- Modal -->
    <div class="modal fade" id="AssignUser_{{ $budget->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Budget Asign a User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('budgets.assign-user', $budget->id) }}" method="post">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-12 my-3">
                                <label for="user_id" class="col-form-label">Order id</label>
                                <input type="text" readonly name="order_no" class="form-control"
                                    value="{{ $budget->order->order_no ?? '' }}">
                            </div>
                            <div class="col-md-12">
                                <input type="hidden" name="id" value="{{ $budget->id }}" hidden>
                                <label for="user_id" class="col-form-label">User</label>
                                 <select name="user_id[]" class="form-control select2" multiple="multiple" style="width: 100%;">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            @if (in_array($user->id, json_decode($budget->assigned_user ?? '[]', true))) selected @endif>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-secondary text-white"
                                data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary text-white">Assign User</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endforeach

@push('modal')
    @include('pages.components.approve-reject-modal')
@endpush
@push('js')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS + JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Init Script -->
<script>
    $(document).ready(function () {
        $('.select2').select2({
            placeholder: "Select Users",
            allowClear: true,
            width: '100%'
        });
    });
</script>

@endpush
