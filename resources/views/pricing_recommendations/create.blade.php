<div class="container">
    <h2>Create pricing_recommendations</h2>
    <form action="{{ route('pricing_recommendations.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="product_id" class="form-label">product_id</label>
            <input type="text" class="form-control" name="product_id" value="{{old("product_id")}}">
            @error("product_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="current_price" class="form-label">current_price</label>
            <input type="text" class="form-control" name="current_price" value="{{old("current_price")}}">
            @error("current_price")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="recommended_price" class="form-label">recommended_price</label>
            <input type="text" class="form-control" name="recommended_price" value="{{old("recommended_price")}}">
            @error("recommended_price")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="confidence_score" class="form-label">confidence_score</label>
            <input type="text" class="form-control" name="confidence_score" value="{{old("confidence_score")}}">
            @error("confidence_score")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="expected_sales_lift" class="form-label">expected_sales_lift</label>
            <input type="text" class="form-control" name="expected_sales_lift" value="{{old("expected_sales_lift")}}">
            @error("expected_sales_lift")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="expected_margin_impact" class="form-label">expected_margin_impact</label>
            <input type="text" class="form-control" name="expected_margin_impact" value="{{old("expected_margin_impact")}}">
            @error("expected_margin_impact")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="recommendation_reason" class="form-label">recommendation_reason</label>
            <input type="text" class="form-control" name="recommendation_reason" value="{{old("recommendation_reason")}}">
            @error("recommendation_reason")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="supporting_data" class="form-label">supporting_data</label>
            <input type="text" class="form-control" name="supporting_data" value="{{old("supporting_data")}}">
            @error("supporting_data")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="algorithm_version" class="form-label">algorithm_version</label>
            <input type="text" class="form-control" name="algorithm_version" value="{{old("algorithm_version")}}">
            @error("algorithm_version")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="applied_at" class="form-label">applied_at</label>
            <input type="text" class="form-control" name="applied_at" value="{{old("applied_at")}}">
            @error("applied_at")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="retailer_feedback" class="form-label">retailer_feedback</label>
            <input type="text" class="form-control" name="retailer_feedback" value="{{old("retailer_feedback")}}">
            @error("retailer_feedback")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="actual_performance" class="form-label">actual_performance</label>
            <input type="text" class="form-control" name="actual_performance" value="{{old("actual_performance")}}">
            @error("actual_performance")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>