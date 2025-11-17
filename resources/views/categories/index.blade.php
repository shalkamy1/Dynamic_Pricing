@extends('layouts.master')

@section('title', 'Categories - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Categories</li>
@endsection

@section('page-title', 'Categories Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <h6>Categories List</h6>
                        <div class="ms-auto">
                            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Add New Category
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category</th>
{{--                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Parent Category</th>--}}
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Description</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Seasonal Factor</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $item->category_name }}</h6>
                                            </div>
                                        </div>
                                    </td>
{{--                                    <td>--}}
{{--                                        <p class="text-xs font-weight-bold mb-0">--}}
{{--                                            {{ $item->parent_category_id ? $item->parent->category_name ?? 'ID: ' . $item->parent_category_id : 'Root Category' }}--}}
{{--                                        </p>--}}
{{--                                    </td>--}}
                                    <td>
                                        <p class="text-xs text-secondary mb-0">{{ $item->description ?? 'No description' }}</p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $item->seasonal_factor ?? 'N/A' }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('categories.show', $item->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View category">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('categories.edit', $item->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit category">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="javascript:;" class="text-danger font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Delete category" onclick="deleteCategory({{ $item->id }})">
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
                    Are you sure you want to delete this category? This action cannot be undone.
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
        function deleteCategory(categoryId) {
            const form = document.getElementById('deleteForm');
            form.action = `/categories/${categoryId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
@endpush
