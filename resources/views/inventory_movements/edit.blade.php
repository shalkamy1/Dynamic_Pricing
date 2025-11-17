<div class="container">
    <h2>Edit inventoryMovement</h2>
    <form action="{{ route('inventory_movements.update', $inventoryMovement->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="product_id" class="form-label">product_id</label>
            <input type="text" class="form-control" name="product_id" value="{{old("product_id", $inventoryMovement["product_id"])}}">
            @error("product_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="movement_type" class="form-label">movement_type</label>
            <input type="text" class="form-control" name="movement_type" value="{{old("movement_type", $inventoryMovement["movement_type"])}}">
            @error("movement_type")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="quantity" class="form-label">quantity</label>
            <input type="text" class="form-control" name="quantity" value="{{old("quantity", $inventoryMovement["quantity"])}}">
            @error("quantity")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="unit_cost" class="form-label">unit_cost</label>
            <input type="text" class="form-control" name="unit_cost" value="{{old("unit_cost", $inventoryMovement["unit_cost"])}}">
            @error("unit_cost")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="reference_id" class="form-label">reference_id</label>
            <input type="text" class="form-control" name="reference_id" value="{{old("reference_id", $inventoryMovement["reference_id"])}}">
            @error("reference_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="notes" class="form-label">notes</label>
            <input type="text" class="form-control" name="notes" value="{{old("notes", $inventoryMovement["notes"])}}">
            @error("notes")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>