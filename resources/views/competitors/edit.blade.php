<div class="container">
    <h2>Edit competitor</h2>
    <form action="{{ route('competitors.update', $competitor->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="retailer_id" class="form-label">retailer_id</label>
            <input type="text" class="form-control" name="retailer_id" value="{{old("retailer_id", $competitor["retailer_id"])}}">
            @error("retailer_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="competitor_name" class="form-label">competitor_name</label>
            <input type="text" class="form-control" name="competitor_name" value="{{old("competitor_name", $competitor["competitor_name"])}}">
            @error("competitor_name")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="website_url" class="form-label">website_url</label>
            <input type="text" class="form-control" name="website_url" value="{{old("website_url", $competitor["website_url"])}}">
            @error("website_url")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="business_type" class="form-label">business_type</label>
            <input type="text" class="form-control" name="business_type" value="{{old("business_type", $competitor["business_type"])}}">
            @error("business_type")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="market_position" class="form-label">market_position</label>
            <input type="text" class="form-control" name="market_position" value="{{old("market_position", $competitor["market_position"])}}">
            @error("market_position")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="monitoring_priority" class="form-label">monitoring_priority</label>
            <input type="text" class="form-control" name="monitoring_priority" value="{{old("monitoring_priority", $competitor["monitoring_priority"])}}">
            @error("monitoring_priority")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="scraping_frequency_hours" class="form-label">scraping_frequency_hours</label>
            <input type="text" class="form-control" name="scraping_frequency_hours" value="{{old("scraping_frequency_hours", $competitor["scraping_frequency_hours"])}}">
            @error("scraping_frequency_hours")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="last_scraped_at" class="form-label">last_scraped_at</label>
            <input type="text" class="form-control" name="last_scraped_at" value="{{old("last_scraped_at", $competitor["last_scraped_at"])}}">
            @error("last_scraped_at")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="is_active" class="form-label">is_active</label>
            <input type="text" class="form-control" name="is_active" value="{{old("is_active", $competitor["is_active"])}}">
            @error("is_active")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>