@extends('layouts.admin')

@section('title', 'Categories Management')

@push('styles')
<style>
/* Maroon Theme */
.text-primary, .card-header h6 { color: #800000 !important; }

.btn-primary, .btn-info, .btn-warning, .btn-danger {
    color: #fff !important;
}

.btn-primary { background-color: #800000; border-color: #800000; }
.btn-primary:hover { background-color: #a00000; border-color: #a00000; }

.btn-info { background-color: #800000; border-color: #800000; }
.btn-info:hover { background-color: #a00000; border-color: #a00000; }

.btn-warning { background-color: #a00000; border-color: #a00000; }
.btn-warning:hover { background-color: #b22222; border-color: #b22222; }

.btn-danger { background-color: #b22222; border-color: #b22222; }
.btn-danger:hover { background-color: #c04040; border-color: #c04040; }

.badge-info { background-color: #800000; }
.badge-success { background-color: #800000; }
.badge-secondary { background-color: #555555; }

.card { border-radius: 0.5rem; }

.form-control:focus, .form-select:focus {
    border-color: #800000;
    box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.25);
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Category
        </a>
    </div>

    <!-- Search Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Search Categories</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="row">
                <div class="col-md-6 mb-3">
                    <label for="search" class="form-label">Search Categories</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Search by name or description...">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Categories List</h6>
            <div class="text-muted">Total: {{ $categories->total() }} categories</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                @if($category->icon)
                                    <i class="{{ $category->icon }} fa-lg"></i>
                                @else
                                    <i class="fas fa-tag text-muted"></i>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if($category->parent)
                                    <br><small class="text-muted">Parent: {{ $category->parent->name }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($category->description, 50) }}</td>
                            <td><span class="badge badge-info">{{ $category->products_count ?? 0 }}</span></td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.categories.show', $category) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                            title="Delete" 
                                            data-category-id="{{ $category->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-tags fa-3x mb-3"></i>
                                <p>No categories found</p>
                                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                                    Add Your First Category
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $categories->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this category? 
                <div class="alert alert-warning mt-2">
                    <strong>Warning:</strong> Deleting this category will also delete all products in this category.
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteCategory(categoryId) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/admin/categories/${categoryId}`;
    $('#deleteModal').modal('show');
}

// Auto-submit search form when dropdowns change
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('select[name], input[name="search"]').forEach(el => {
        el.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });

    // Handle delete buttons
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            deleteCategory(this.getAttribute('data-category-id'));
        });
    });
});
</script>
@endpush
