<div class="container">
    <h2>inventory Details</h2>
     <p><strong>product_id:</strong> {{ $inventory ->product_id }}</p>
<p><strong>current_stock:</strong> {{ $inventory ->current_stock }}</p>
<p><strong>reserved_stock:</strong> {{ $inventory ->reserved_stock }}</p>
<p><strong>available_stock:</strong> {{ $inventory ->available_stock }}</p>
<p><strong>reorder_point:</strong> {{ $inventory ->reorder_point }}</p>
<p><strong>max_stock_level:</strong> {{ $inventory ->max_stock_level }}</p>
<p><strong>warehouse_location:</strong> {{ $inventory ->warehouse_location }}</p>
<p><strong>last_updated:</strong> {{ $inventory ->last_updated }}</p>

</div>