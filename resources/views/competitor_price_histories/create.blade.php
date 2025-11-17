<div class="container">
    <h2>Create competitor_price_histories</h2>
    <form action="{{ route('competitor_price_histories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="competitor_product_id" class="form-label">competitor_product_id</label>
            <input type="text" class="form-control" name="competitor_product_id" value="{{old("competitor_product_id")}}">
            @error("competitor_product_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="price" class="form-label">price</label>
            <input type="text" class="form-control" name="price" value="{{old("price")}}">
            @error("price")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="original_price" class="form-label">original_price</label>
            <input type="text" class="form-control" name="original_price" value="{{old("original_price")}}">
            @error("original_price")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="currency" class="form-label">currency</label>
            <input type="text" class="form-control" name="currency" value="{{old("currency")}}">
            @error("currency")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="availability_status" class="form-label">availability_status</label>
            <input type="text" class="form-control" name="availability_status" value="{{old("availability_status")}}">
            @error("availability_status")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="stock_level" class="form-label">stock_level</label>
            <input type="text" class="form-control" name="stock_level" value="{{old("stock_level")}}">
            @error("stock_level")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="promotion_details" class="form-label">promotion_details</label>
            <input type="text" class="form-control" name="promotion_details" value="{{old("promotion_details")}}">
            @error("promotion_details")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="scraped_at" class="form-label">scraped_at</label>
            <input type="text" class="form-control" name="scraped_at" value="{{old("scraped_at")}}">
            @error("scraped_at")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="source_url" class="form-label">source_url</label>
            <input type="text" class="form-control" name="source_url" value="{{old("source_url")}}">
            @error("source_url")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>