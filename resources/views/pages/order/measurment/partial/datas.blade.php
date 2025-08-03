@foreach($mesurment as $iteam)
    <tr>
        <td>{{ $loop->iteration }} <i class="{{ request('id') == $iteam->order_id ? 'fas fa-bell text-red' : '' }}"></i></td>

        <td>
            <a href="{{ route('orders.show', optional($iteam->order)->id ?? '') }}" target="_blank" class="text-primary">
                {{ optional($iteam->order)->order_no }}
            </a>
        </td>
        <td>{{ optional($iteam->order)->design_number ?? '' }}</td>
        <td>
            <img class="table-img" src="{{ asset(optional($iteam->order)->image ?? 'assets/images/user-img/3.png') }}" alt="not found">
        </td>

        <td>{{ $iteam->title ?? ''  }}</td>

        <td class="print-d-none">
            <div class="dropdown table-action custom-dropdown-action">
                <button type="button" data-bs-toggle="dropdown">
                    <i class="far fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a href="{{ route('measurement.print',$iteam->id) }}" target="_blank"><i class="fas fa-print"></i>
                            {{__('Print')}}
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('measurement.edit',$iteam->id) }}"><i class="fal fa-pencil-alt"></i>
                            {{('Edit')}}
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('measurement.destroy', $iteam->id) }}" class=""><i class="fal fa-trash-alt"></i>
                            {{ __('Delete') }}
                        </a>
                    </li>
                </ul>
            </div>
        </td>
    </tr>
@endforeach

@push('modal')
    @include('pages.components.approve-reject-modal')
@endpush
