<div class="container">
    <h2>Edit retailer</h2>
    <form action="{{ route('retailers.update', $retailer->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="company_name" class="form-label">company_name</label>
            <input type="text" class="form-control" name="company_name" value="{{old("company_name", $retailer["company_name"])}}">
            @error("company_name")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="business_type" class="form-label">business_type</label>
            <input type="text" class="form-control" name="business_type" value="{{old("business_type", $retailer["business_type"])}}">
            @error("business_type")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="size_category" class="form-label">size_category</label>
            <input type="text" class="form-control" name="size_category" value="{{old("size_category", $retailer["size_category"])}}">
            @error("size_category")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="primary_location" class="form-label">primary_location</label>
            <input type="text" class="form-control" name="primary_location" value="{{old("primary_location", $retailer["primary_location"])}}">
            @error("primary_location")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="subscription_tier" class="form-label">subscription_tier</label>
            <input type="text" class="form-control" name="subscription_tier" value="{{old("subscription_tier", $retailer["subscription_tier"])}}">
            @error("subscription_tier")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="api_key" class="form-label">api_key</label>
            <input type="text" class="form-control" name="api_key" value="{{old("api_key", $retailer["api_key"])}}">
            @error("api_key")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="is_active" class="form-label">is_active</label>
            <input type="text" class="form-control" name="is_active" value="{{old("is_active", $retailer["is_active"])}}">
            @error("is_active")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>