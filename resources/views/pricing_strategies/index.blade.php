@extends('layouts.master')

@section('title', 'Pricing Strategies - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Pricing Strategies</li>
@endsection

@section('page-title', 'Pricing Strategies Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <h6>Pricing Strategies List</h6>
                        <div class="ms-auto">
                            <a href="{{ route('pricing_strategies.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Add New Strategy
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Strategy</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Retailer</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Priority</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($pricing_strategies as $strategy)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $strategy->strategy_name }}</h6>
                                                <p class="text-xs text-secondary mb-0">{{ Str::limit($strategy->description, 50) ?? 'No description' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-info">{{ ucfirst($strategy->strategy_type) }}</span>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">ID: {{ $strategy->retailer_id }}</p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $strategy->priority }}</span>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @if($strategy->is_active)
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('pricing_strategies.show', $strategy->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View strategy">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('pricing_strategies.edit', $strategy->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit strategy">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="javascript:;" class="text-danger font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Delete strategy" onclick="deleteStrategy({{ $strategy->id }})">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <p class="text-xs text-secondary mb-0">No pricing strategies found.</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination if needed --}}
                    {{-- @if(isset($pricing_strategies) && $pricing_strategies->hasPages())
                        <div class="px-3 py-3">
                            {{ $pricing_strategies->links() }}
                        </div>
                    @endif --}}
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
                    Are you sure you want to delete this pricing strategy? This action cannot be undone.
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
        function deleteStrategy(strategyId) {
            const form = document.getElementById('deleteForm');
            form.action = `/pricing_strategies/${strategyId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
@endpush
