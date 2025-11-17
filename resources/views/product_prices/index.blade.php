@extends('layouts.master')

@section('title', 'Product Prices - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Product Prices</li>
@endsection

@section('page-title', 'Product Prices Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <span class="alert-icon"><i class="ni ni-like-2"></i></span>
                    <span class="alert-text">{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-0">Product Prices List</h6>
                            <p class="text-sm mb-0">Manage product pricing strategies and history</p>
                        </div>
                        <div class="ms-auto">
                            <a href="{{ route('product_prices.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Create Price Entry
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="card-body pt-2 pb-2">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-control-label">Filter by Product</label>
                                <select class="form-control form-control-sm" id="product-filter">
                                    <option value="">All Products</option>
                                    <!-- Add product options dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-control-label">Price Type</label>
                                <select class="form-control form-control-sm" id="price-type-filter">
                                    <option value="">All Types</option>
                                    <option value="retail">Retail</option>
                                    <option value="wholesale">Wholesale</option>
                                    <option value="promotional">Promotional</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-control-label">Status</label>
                                <select class="form-control form-control-sm" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="expired">Expired</option>
                                    <option value="upcoming">Upcoming</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-control-label">&nbsp;</label>
                                <button class="btn btn-outline-primary btn-sm d-block" id="apply-filters">
                                    <i class="fas fa-filter me-1"></i>Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="prices-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Price Info</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Margin</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Effective Period</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($product_prices as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Product ID: {{ $item->product_id }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    @if($item->auto_generated)
                                                        <i class="fas fa-robot me-1"></i>Auto Generated
                                                    @else
                                                        <i class="fas fa-user me-1"></i>Manual Entry
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                        <span class="text-sm font-weight-bold mb-0">
                                            {{ $item->currency }} {{ number_format($item->price, 2) }}
                                        </span>
                                            @if($item->original_price && $item->original_price != $item->price)
                                                <span class="text-xs text-secondary">
                                            <s>{{ $item->currency }} {{ number_format($item->original_price, 2) }}</s>
                                        </span>
                                            @endif
                                            @if($item->strategy_id)
                                                <span class="text-xs text-info">Strategy: {{ $item->strategy_id }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm
                                        @switch($item->price_type)
                                            @case('retail') bg-gradient-primary @break
                                            @case('wholesale') bg-gradient-info @break
                                            @case('promotional') bg-gradient-warning @break
                                            @default bg-gradient-secondary
                                        @endswitch">
                                        {{ ucfirst($item->price_type) }}
                                    </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($item->margin_percent)
                                            <span class="text-sm font-weight-bold
                                        @if($item->margin_percent >= 30) text-success
                                        @elseif($item->margin_percent >= 15) text-warning
                                        @else text-danger @endif">
                                        {{ number_format($item->margin_percent, 1) }}%
                                    </span>
                                        @else
                                            <span class="text-xs text-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="d-flex flex-column">
                                            <span class="text-xs text-secondary">From:</span>
                                            <span class="text-xs font-weight-bold">
                                            {{ $item->effective_from ? \Carbon\Carbon::parse($item->effective_from)->format('M d, Y') : 'N/A' }}
                                        </span>
                                            @if($item->effective_to)
                                                <span class="text-xs text-secondary">To:</span>
                                                <span class="text-xs font-weight-bold">
                                            {{ \Carbon\Carbon::parse($item->effective_to)->format('M d, Y') }}
                                        </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="align-middle text-center">
                                        @php
                                            $now = now();
                                            $effectiveFrom = $item->effective_from ? \Carbon\Carbon::parse($item->effective_from) : null;
                                            $effectiveTo = $item->effective_to ? \Carbon\Carbon::parse($item->effective_to) : null;

                                            if (!$effectiveFrom) {
                                                $status = 'inactive';
                                                $statusText = 'Inactive';
                                                $badgeClass = 'bg-gradient-secondary';
                                            } elseif ($effectiveFrom > $now) {
                                                $status = 'upcoming';
                                                $statusText = 'Upcoming';
                                                $badgeClass = 'bg-gradient-info';
                                            } elseif ($effectiveTo && $effectiveTo < $now) {
                                                $status = 'expired';
                                                $statusText = 'Expired';
                                                $badgeClass = 'bg-gradient-dark';
                                            } else {
                                                $status = 'active';
                                                $statusText = 'Active';
                                                $badgeClass = 'bg-gradient-success';
                                            }
                                        @endphp
                                        <span class="badge badge-sm {{ $badgeClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="dropdown">
                                            <button class="btn btn-link text-secondary mb-0 p-2" type="button" id="dropdownMenuButton{{ $item->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fa fa-ellipsis-v text-xs"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $item->id }}">
                                                <li><a class="dropdown-item" href="{{ route('product_prices.show', $item->id) }}">
                                                        <i class="fas fa-eye me-2"></i>View Details
                                                    </a></li>
                                                <li><a class="dropdown-item" href="{{ route('product_prices.edit', $item->id) }}">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a></li>
                                                @if($item->reason_for_change)
                                                    <li><a class="dropdown-item" href="#" onclick="showChangeReason('{{ addslashes($item->reason_for_change) }}')">
                                                            <i class="fas fa-info-circle me-2"></i>Change Reason
                                                        </a></li>
                                                @endif
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deletePrice({{ $item->id }})">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fas fa-tags fa-3x text-secondary opacity-3 mb-3"></i>
                                            <h6 class="text-secondary">No product prices found</h6>
                                            <p class="text-xs text-secondary mb-3">Start by creating your first price entry</p>
                                            <a href="{{ route('product_prices.create') }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-plus me-2"></i>Create First Price Entry
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

{{--                    @if(isset($product_prices) && $product_prices->hasPages())--}}
{{--                        <div class="px-3 py-3">--}}
{{--                            {{ $product_prices->links() }}--}}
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
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h6>Are you sure you want to delete this price entry?</h6>
                        <p class="text-sm text-secondary">This action cannot be undone and may affect pricing history.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Delete Price Entry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Reason Modal -->
    <div class="modal fade" id="reasonModal" tabindex="-1" aria-labelledby="reasonModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reasonModalLabel">Change Reason</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="changeReasonText" class="text-sm"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deletePrice(priceId) {
            const form = document.getElementById('deleteForm');
            form.action = `/product_prices/${priceId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function showChangeReason(reason) {
            document.getElementById('changeReasonText').textContent = reason;
            const modal = new bootstrap.Modal(document.getElementById('reasonModal'));
            modal.show();
        }

        // Filter functionality
        document.getElementById('apply-filters').addEventListener('click', function() {
            const productFilter = document.getElementById('product-filter').value;
            const priceTypeFilter = document.getElementById('price-type-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            // Build query string
            const params = new URLSearchParams();
            if (productFilter) params.append('product', productFilter);
            if (priceTypeFilter) params.append('price_type', priceTypeFilter);
            if (statusFilter) params.append('status', statusFilter);

            // Redirect with filters
            const url = params.toString() ? `?${params.toString()}` : window.location.pathname;
            window.location.href = url;
        });

        // Auto-refresh data every 30 seconds for active prices
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                // Optional: Add AJAX refresh functionality here
            }
        }, 30000);
    </script>
@endpush

@push('styles')
    <style>
        .table td {
            white-space: nowrap;
        }

        .badge {
            font-size: 0.65em;
        }

        .dropdown-menu {
            min-width: 160px;
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .table td {
                white-space: normal;
                font-size: 0.8rem;
            }
        }
    </style>
@endpush
