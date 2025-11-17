<div class="container">
<h2>retailers List</h2>
<a href="{{ route('retailers.create') }}" class="btn btn-primary mb-3">Create retailers</a>
<table class="table">
    <thead>
        <tr><th>company_name</th><th>business_type</th><th>size_category</th><th>primary_location</th><th>subscription_tier</th><th>api_key</th><th>is_active</th></tr>
    </thead>
    <tbody>
        @foreach ($retailers as $item)
                <tr>
                    <td>{{$item->company_name}}</td>
<td>{{$item->business_type}}</td>
<td>{{$item->size_category}}</td>
<td>{{$item->primary_location}}</td>
<td>{{$item->subscription_tier}}</td>
<td>{{$item->api_key}}</td>
<td>{{$item->is_active}}</td>
<td>
                        <a href="{{ route('retailers.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('retailers.destroy', $item->id) }}" method="POST" style="display:inline;">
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