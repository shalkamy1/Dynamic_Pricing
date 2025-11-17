<div class="container">
    <h2>Edit inventory</h2>
    <form action="{{ route('inventories.update', $inventory->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="product_id" class="form-label">product_id</label>
            <input type="text" class="form-control" name="product_id" value="{{old("product_id", $inventory["product_id"])}}">
            @error("product_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="current_stock" class="form-label">current_stock</label>
            <input type="text" class="form-control" name="current_stock" value="{{old("current_stock", $inventory["current_stock"])}}">
            @error("current_stock")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="reserved_stock" class="form-label">reserved_stock</label>
            <input type="text" class="form-control" name="reserved_stock" value="{{old("reserved_stock", $inventory["reserved_stock"])}}">
            @error("reserved_stock")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="available_stock" class="form-label">available_stock</label>
            <input type="text" class="form-control" name="available_stock" value="{{old("available_stock", $inventory["available_stock"])}}">
            @error("available_stock")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="reorder_point" class="form-label">reorder_point</label>
            <input type="text" class="form-control" name="reorder_point" value="{{old("reorder_point", $inventory["reorder_point"])}}">
            @error("reorder_point")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="max_stock_level" class="form-label">max_stock_level</label>
            <input type="text" class="form-control" name="max_stock_level" value="{{old("max_stock_level", $inventory["max_stock_level"])}}">
            @error("max_stock_level")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="warehouse_location" class="form-label">warehouse_location</label>
            <input type="text" class="form-control" name="warehouse_location" value="{{old("warehouse_location", $inventory["warehouse_location"])}}">
            @error("warehouse_location")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="last_updated" class="form-label">last_updated</label>
            <input type="text" class="form-control" name="last_updated" value="{{old("last_updated", $inventory["last_updated"])}}">
            @error("last_updated")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>