@foreach ($marketingPurchases as $item)
    <tr>
        <td>{{ $loop->iteration }} <i class="{{ request('id') == $item->id ? 'fas fa-bell text-red' : '' }}"></i></td>
        <td class="fw-bold"><a href="{{ route('marketing.show', $item->id) }}" target="_blank" class="text-primary">{{ $item->invoice_no ?? '' }}</a></td>
        <td class="fw-bold text-dark">{{ $item->user->name ?? '' }}</td>
        <td>{{ $item->status ?? '' }}</td>
        <td>{{ $item->payment_status ?? '' }}</td>
        <td>{{ $item->created_at->format('d-m-Y') ?? '' }}</td>
        <td>
            @can('marketing-read')
                @php
                    $userRole = auth()->user()->role;
                    $status = $item->status;
                @endphp

                {{-- If user is Marketer --}}
                @if ($userRole == 'Marketer')
                    @if ($status == 'Pending')
                        <a href="{{ route('budget.marketer.submit', ['id' => $item->id, 'status' => 'Submitted']) }}" class="btn btn-sm btn-primary text-white" onclick="return confirm('Are you sure?')"> <i class="fas fa-check"></i> Submit </a>
                    @elseif ($status == 'Submitted')
                        <button class="btn btn-sm btn-secondary text-white" disabled> <i class="fas fa-check"></i> Submitted </button>
                    @elseif ($status == 'Approved')
                        <button class="btn btn-sm btn-success text-white" disabled> <i class="fas fa-check-double"></i> Approved </button>
                    @endif
                {{-- If user is Admin or others --}}
                @elseif ($userRole == 'superadmin')
                    @if ($status == 'Pending')
                        <button class="btn btn-sm btn-secondary text-white" disabled> <i class="fas fa-ban"></i> Not Submitted </button>
                    @elseif ($status == 'Submitted')
                        <a href="{{ route('budget.marketer.submit', ['id' => $item->id, 'status' => 'Approved']) }}" class="btn btn-sm btn-warning text-white" onclick="return confirm('Are you sure?')"> <i class="fas fa-hourglass-half"></i> Waiting for Approval </a>
                    @elseif ($status == 'Approved')
                        <button class="btn btn-sm btn-success text-white" disabled> <i class="fas fa-check-double"></i> Approved </button>
                    @endif
                @endif
            @endcan
        </td>

        <td class="print-d-none">
            <div class="dropdown table-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @can('marketing-create')
                        <li><a href="{{ route('budget.print', $item->id) }}" target="_blank"><i class="fas fa-print"></i>
                                {{ __('Print') }}</a></li>
                    @endcan
                    @if ($item->status == 'pending')
                        <li>
                            <a href="javascript:void(0)"
                                action="{{ route('budget.status', ['id' => $item->id, 'status' => 2]) }}"
                                class="change-status">
                                <i class="far fa-check-circle"></i>
                                {{ __('Approved') }}
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                action="{{ route('budget.status', ['id' => $item->id, 'status' => 0]) }}"
                                class="change-status">
                                <i class="far fa-times-circle"></i>
                                {{ __('Reject') }}
                            </a>
                        </li>
                    @endif
                    @if (check_permission($item->created_at, 'marketing', $item->user_id))
                        @can('marketing-update')
                            <li><a
                                    href=""><i
                                        class="fal fa-pencil-alt"></i> {{ __('Edit') }} </a></li>
                        @endcan
                        @can('marketing-delete')
                            <li>
                                <a href="{{ route('marketing.destroy', $item->id) }}" class="confirm-action"
                                    data-method="DELETE">
                                    <i class="fal fa-trash-alt"></i>
                                    {{ __('Delete') }}
                                </a>
                            </li>
                        @endcan
                    @elseif ($item->user_id == auth()->id())
                        <li>
                            <a href="{{ route('notifications.send-request', ['id' => $item->id, 'model' => 'Costbudget']) }}"
                                class="confirm-action" data-method="GET">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ __('Permission Request') }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </td>
    </tr>

@endforeach

@push('modal')
    @include('pages.components.approve-reject-modal')
@endpush
