@extends('layouts.master')

@section('title', 'Inventories - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Inventories</li>
@endsection

@section('page-title', 'Inventory Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <h6>Inventories List</h6>
                        <div class="ms-auto">
                            <a href="{{ route('inventories.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Add New Inventory
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SKU</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Current Stock</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Reserved</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Available</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Reorder Point</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Max Level</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Location</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($inventories as $inventory)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $inventory->product->product_name ?? 'N/A' }}</h6>
                                                <p class="text-xs text-secondary mb-0">{{ $inventory->product->brand ?? 'No Brand' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $inventory->product->sku ?? 'N/A' }}</p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $inventory->current_stock }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $inventory->reserved_stock }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($inventory->available_stock > 0)
                                            <span class="badge badge-sm bg-gradient-success">{{ $inventory->available_stock }}</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-danger">{{ $inventory->available_stock }}</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $inventory->reorder_point }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $inventory->max_stock_level }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $inventory->warehouse_location }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('inventories.show', $inventory->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View inventory">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('inventories.edit', $inventory->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit inventory">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="javascript:;" class="text-danger font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Delete inventory" onclick="deleteInventory({{ $inventory->id }})">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this inventory record? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" action="{{route('inventories.destroy',$inventory->id)}}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteInventory(inventoryId) {
            const form = document.getElementById('deleteForm');
            form.action = `/inventories/${inventoryId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
@endpush
