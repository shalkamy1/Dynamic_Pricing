<div class="container">
<h2>competitor_price_histories List</h2>
<a href="{{ route('competitor_price_histories.create') }}" class="btn btn-primary mb-3">Create competitor_price_histories</a>
<table class="table">
    <thead>
        <tr><th>competitor_product_id</th><th>price</th><th>original_price</th><th>currency</th><th>availability_status</th><th>stock_level</th><th>promotion_details</th><th>scraped_at</th><th>source_url</th></tr>
    </thead>
    <tbody>
        @foreach ($competitor_price_histories as $item)
                <tr>
                    <td>{{$item->competitor_product_id}}</td>
<td>{{$item->price}}</td>
<td>{{$item->original_price}}</td>
<td>{{$item->currency}}</td>
<td>{{$item->availability_status}}</td>
<td>{{$item->stock_level}}</td>
<td>{{$item->promotion_details}}</td>
<td>{{$item->scraped_at}}</td>
<td>{{$item->source_url}}</td>
<td>
                        <a href="{{ route('competitor_price_histories.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('competitor_price_histories.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>