<div class="container">
<h2>competitor_products List</h2>
<a href="{{ route('competitor_products.create') }}" class="btn btn-primary mb-3">Create competitor_products</a>
<table class="table">
    <thead>
        <tr><th>competitor_id</th><th>our_product_id</th><th>competitor_sku</th><th>competitor_product_name</th><th>competitor_url</th><th>match_confidence</th><th>is_active</th></tr>
    </thead>
    <tbody>
        @foreach ($competitor_products as $item)
                <tr>
                    <td>{{$item->competitor_id}}</td>
<td>{{$item->our_product_id}}</td>
<td>{{$item->competitor_sku}}</td>
<td>{{$item->competitor_product_name}}</td>
<td>{{$item->competitor_url}}</td>
<td>{{$item->match_confidence}}</td>
<td>{{$item->is_active}}</td>
<td>
                        <a href="{{ route('competitor_products.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('competitor_products.destroy', $item->id) }}" method="POST" style="display:inline;">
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