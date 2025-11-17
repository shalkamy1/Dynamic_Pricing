@extends('layouts.master')

@section('title', 'Products - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Products</li>
@endsection

@section('page-title', 'Products Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <h6>Products List</h6>
                        <div class="ms-auto">
                            <a href="{{ route('product_prices.index') }}" class="btn btn-info btn-sm me-2">
                                <i class="fas fa-dollar-sign me-2"></i>Product Prices
                            </a>
                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Add New Product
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
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">SKU</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stock</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $product->product_name }}</h6>
                                                <p class="text-xs text-secondary mb-0">{{ $product->brand ?? 'No Brand' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $product->sku }}</p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @if($product->is_active)
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">${{ number_format($product->cost_price, 2) }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $product->stock ?? 'N/A' }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('products.show', $product->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View product">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('products.edit', $product->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit product">
                                            <i class="fas fa-edit"></i>
                                        </a>
{{--                                        <a href="javascript:;" class="text-danger font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Delete product" onclick="deleteProduct({{ $product->id }})">--}}
{{--                                            <i class="fas fa-trash"></i>--}}
{{--                                        </a>--}}
                                    </td>
                                </tr>
{{--                            @empty--}}
{{--                                <tr>--}}
{{--                                    <td colspan="6" class="text-center">--}}
{{--                                        <p class="text-xs text-secondary mb-0">No products found.</p>--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{--                    @if(isset($products) && $products->hasPages())--}}
                    {{--                        <div class="px-3 py-3">--}}
                    {{--                            {{ $products->links() }}--}}
                    {{--                        </div>--}}
                    {{--                    @endif--}}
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
                    Are you sure you want to delete this product? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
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
        function deleteProduct(productId) {
            const form = document.getElementById('deleteForm');
            form.action = `/products/${productId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
@endpush
