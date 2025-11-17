<div class="container">
    <h2>Edit competitorProduct</h2>
    <form action="{{ route('competitor_products.update', $competitorProduct->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="competitor_id" class="form-label">competitor_id</label>
            <input type="text" class="form-control" name="competitor_id" value="{{old("competitor_id", $competitorProduct["competitor_id"])}}">
            @error("competitor_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="our_product_id" class="form-label">our_product_id</label>
            <input type="text" class="form-control" name="our_product_id" value="{{old("our_product_id", $competitorProduct["our_product_id"])}}">
            @error("our_product_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="competitor_sku" class="form-label">competitor_sku</label>
            <input type="text" class="form-control" name="competitor_sku" value="{{old("competitor_sku", $competitorProduct["competitor_sku"])}}">
            @error("competitor_sku")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="competitor_product_name" class="form-label">competitor_product_name</label>
            <input type="text" class="form-control" name="competitor_product_name" value="{{old("competitor_product_name", $competitorProduct["competitor_product_name"])}}">
            @error("competitor_product_name")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="competitor_url" class="form-label">competitor_url</label>
            <input type="text" class="form-control" name="competitor_url" value="{{old("competitor_url", $competitorProduct["competitor_url"])}}">
            @error("competitor_url")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="match_confidence" class="form-label">match_confidence</label>
            <input type="text" class="form-control" name="match_confidence" value="{{old("match_confidence", $competitorProduct["match_confidence"])}}">
            @error("match_confidence")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="is_active" class="form-label">is_active</label>
            <input type="text" class="form-control" name="is_active" value="{{old("is_active", $competitorProduct["is_active"])}}">
            @error("is_active")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>