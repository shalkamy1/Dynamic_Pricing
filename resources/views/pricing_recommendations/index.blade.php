<div class="container">
<h2>pricing_recommendations List</h2>
<a href="{{ route('pricing_recommendations.create') }}" class="btn btn-primary mb-3">Create pricing_recommendations</a>
<table class="table">
    <thead>
        <tr><th>product_id</th><th>current_price</th><th>recommended_price</th><th>confidence_score</th><th>expected_sales_lift</th><th>expected_margin_impact</th><th>recommendation_reason</th><th>supporting_data</th><th>algorithm_version</th><th>applied_at</th><th>retailer_feedback</th><th>actual_performance</th></tr>
    </thead>
    <tbody>
        @foreach ($pricing_recommendations as $item)
                <tr>
                    <td>{{$item->product_id}}</td>
<td>{{$item->current_price}}</td>
<td>{{$item->recommended_price}}</td>
<td>{{$item->confidence_score}}</td>
<td>{{$item->expected_sales_lift}}</td>
<td>{{$item->expected_margin_impact}}</td>
<td>{{$item->recommendation_reason}}</td>
<td>{{$item->supporting_data}}</td>
<td>{{$item->algorithm_version}}</td>
<td>{{$item->applied_at}}</td>
<td>{{$item->retailer_feedback}}</td>
<td>{{$item->actual_performance}}</td>
<td>
                        <a href="{{ route('pricing_recommendations.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pricing_recommendations.destroy', $item->id) }}" method="POST" style="display:inline;">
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