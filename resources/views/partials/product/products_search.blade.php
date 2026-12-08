@foreach($products as $product)
<tr>
    @if($single_select)
        <td><input type="radio" name="fq_bought_product_id" value="{{ $product->id }}"></td>
    @else
        <td><input type="checkbox" name="fq_bought_product_id" value="{{ $product->id }}"></td>
    @endif
    <td>{{ $product->getTranslation('name') }}</td>
</tr>
@endforeach
