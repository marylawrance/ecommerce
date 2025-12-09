@extends('layouts.app')

@section('title', ' - My Products')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1 text-maroon"><i class="fas fa-boxes me-2"></i>My Products</h2>
                    <p class="text-muted mb-0">Manage your posted products</p>
                </div>
                <a href="{{ route('products.sell') }}" class="btn btn-maroon">
                    <i class="fas fa-plus me-2"></i>Sell New Product
                </a>
            </div>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-maroon">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-maroon text-white">
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th>Orders</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($product->main_image_url)
                                                    <img src="{{ $product->main_image_url }}" class="rounded me-3" style="width:50px;height:50px;object-fit:cover;" alt="{{ $product->name }}">
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-1 text-maroon">{{ Str::limit($product->name, 30) }}</h6>
                                                    <small class="text-muted">SKU: {{ $product->sku ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-maroon">{{ $product->category->name }}</span></td>
                                        <td><strong class="text-maroon">₱{{ number_format($product->price, 2) }}</strong></td>
                                        <td><span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">{{ $product->stock }}</span></td>
                                        <td>
                                            @if($product->is_active)
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Active</span>
                                            @else
                                                <span class="badge bg-secondary"><i class="fas fa-pause me-1"></i>Inactive</span>
                                            @endif
                                            @if($product->is_featured)
                                                <span class="badge bg-warning ms-1"><i class="fas fa-star me-1"></i>Featured</span>
                                            @endif
                                        </td>
                                        <td><span class="text-muted"><i class="fas fa-eye me-1"></i>{{ $product->views }}</span></td>
                                        <td><span class="text-muted"><i class="fas fa-shopping-cart me-1"></i>{{ $product->order_items_count }}</span></td>
                                        <td><small class="text-muted">{{ $product->created_at->format('M d, Y') }}</small></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <!-- View Button -->
                                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-maroon" title="View Product" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <!-- Edit Button -->
                                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-warning" title="Edit Product">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete Product">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm text-center py-5 border-maroon">
                    <div class="mb-4"><i class="fas fa-box-open fa-4x text-muted"></i></div>
                    <h4 class="text-muted mb-3">No Products Yet</h4>
                    <p class="text-muted mb-4">You haven't posted any products for sale. Start selling by creating your first product listing!</p>
                    <a href="{{ route('products.sell') }}" class="btn btn-maroon btn-lg"><i class="fas fa-plus me-2"></i>Sell Your First Product</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
