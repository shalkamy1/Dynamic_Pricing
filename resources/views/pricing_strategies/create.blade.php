<div class="container">
    <h2>Create pricing_strategies</h2>
    <form action="{{ route('pricing_strategies.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="retailer_id" class="form-label">retailer_id</label>
            <input type="text" class="form-control" name="retailer_id" value="{{old("retailer_id")}}">
            @error("retailer_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="strategy_name" class="form-label">strategy_name</label>
            <input type="text" class="form-control" name="strategy_name" value="{{old("strategy_name")}}">
            @error("strategy_name")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="strategy_type" class="form-label">strategy_type</label>
            <input type="text" class="form-control" name="strategy_type" value="{{old("strategy_type")}}">
            @error("strategy_type")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="description" class="form-label">description</label>
            <input type="text" class="form-control" name="description" value="{{old("description")}}">
            @error("description")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="rules_config" class="form-label">rules_config</label>
            <input type="text" class="form-control" name="rules_config" value="{{old("rules_config")}}">
            @error("rules_config")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="priority" class="form-label">priority</label>
            <input type="text" class="form-control" name="priority" value="{{old("priority")}}">
            @error("priority")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="is_active" class="form-label">is_active</label>
            <input type="text" class="form-control" name="is_active" value="{{old("is_active")}}">
            @error("is_active")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>