@foreach($datas as $data)
<tr>
    <td>{{ $data->country->name ?? 'N/A' }}</td>
    <td>{{ PriceHelper::adminCurrencyPrice($data->first_item_charge) }}</td>
    <td>{{ PriceHelper::adminCurrencyPrice($data->additional_item_charge) }}</td>
    <td>
        <div class="action-list">
            <a class="btn btn-secondary btn-sm" href="{{ route('back.delivery.edit', $data->id) }}">
                <i class="fas fa-edit"></i>
            </a>
            <a class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirm-delete" href="javascript:;"
               data-href="{{ route('back.delivery.destroy', $data->id) }}">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </td>
</tr>
@endforeach
