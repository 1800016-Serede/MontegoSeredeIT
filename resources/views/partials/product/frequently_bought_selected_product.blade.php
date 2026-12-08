@if($products->count())
<div class="table-responsive mb-4">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>{{ translate('Product Name') }}</th>
                <th class="text-right pr-0">{{ translate('Options') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr class="remove-parent">
                <input type="hidden" name="fq_bought_product_ids[]" value="{{ $p->id }}">
                <td>{{ $p->getTranslation('name') }}</td>
                <td class="text-right pr-0">
                    <button type="button" class="btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".remove-parent">
                        <i class="las la-trash"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
