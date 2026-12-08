@foreach($products as $product)
<tr>
    <td><input type="checkbox" name="fq_bought_product_id" value="{{ $product->id }}"></td>
    <td>{{ $product->getTranslation('name') }}</td>
</tr>
@endforeach
