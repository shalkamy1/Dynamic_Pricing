<div class="container">
<h2>inventory_movements List</h2>
<a href="{{ route('inventory_movements.create') }}" class="btn btn-primary mb-3">Create inventory_movements</a>
<table class="table">
    <thead>
        <tr><th>product_id</th><th>movement_type</th><th>quantity</th><th>unit_cost</th><th>reference_id</th><th>notes</th></tr>
    </thead>
    <tbody>
        @foreach ($inventory_movements as $item)
                <tr>
                    <td>{{$item->product_id}}</td>
<td>{{$item->movement_type}}</td>
<td>{{$item->quantity}}</td>
<td>{{$item->unit_cost}}</td>
<td>{{$item->reference_id}}</td>
<td>{{$item->notes}}</td>
<td>
                        <a href="{{ route('inventory_movements.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('inventory_movements.destroy', $item->id) }}" method="POST" style="display:inline;">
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