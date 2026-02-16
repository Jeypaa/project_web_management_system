@extends('layouts.app')

@section('title', 'Edit Menu Item - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Menu Item</h1>
    
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('kitchen.menu-items.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="" disabled>Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $menuItem->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="{{ $menuItem->price }}" required>
                        </div>
                        @error('price')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $menuItem->name }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $menuItem->description }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="stock_quantity" class="form-label">Stock Quantity</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" value="{{ $menuItem->stock_quantity }}" required>
                        @error('stock_quantity')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="is_available" class="form-label">Availability</label>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" {{ $menuItem->is_available ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">
                                Available
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Optional: Upload a new image to replace the current one.</div>
                    
                    @if($menuItem->image)
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="{{ asset('images/menu/' . $menuItem->image) }}" alt="{{ $menuItem->name }}" style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Menu Item</button>
                    <a href="{{ route('kitchen.menu-items') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    {{-- =============================
         HIDE INGREDIENTS SECTION
         ============================= --}}
    @if(false)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Menu Item Ingredients</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('kitchen.menu-items.update-ingredients', $menuItem->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if($menuItem->ingredients->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Ingredient</th>
                                            <th>Quantity Needed</th>
                                            <th>Unit</th>
                                            <th>Current Stock</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($menuItem->ingredients as $ingredient)
                                            <tr>
                                                <td>{{ $ingredient->name }}</td>
                                                <td>
                                                    <input type="number" class="form-control" name="ingredients[{{ $ingredient->id }}][quantity_needed]" value="{{ $ingredient->pivot->quantity_needed }}" step="0.01" min="0" required>
                                                </td>
                                                <td>{{ $ingredient->unit }}</td>
                                                <td>{{ $ingredient->stock_quantity }}</td>
                                                <td>
                                                    @if($ingredient->stock_quantity >= $ingredient->pivot->quantity_needed)
                                                        <span class="badge bg-success">Available</span>
                                                    @else
                                                        <span class="badge bg-danger">Insufficient</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <input type="hidden" name="ingredients[{{ $ingredient->id }}][included]" value="1">
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeIngredient({{ $ingredient->id }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No ingredients assigned to this menu item.</p>
                        @endif

                        <div class="mt-3">
                            <button type="submit" class="btn btn-success">Update Ingredients</button>
                            <a href="{{ route('kitchen.menu-items.ingredients', $menuItem->id) }}" class="btn btn-primary">Manage Ingredients</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function removeIngredient(ingredientId) {
    if (confirm('Are you sure you want to remove this ingredient from the menu item?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("kitchen.menu-items.update-ingredients", $menuItem->id) }}';

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'PUT';
        form.appendChild(method);

        var ingredientInput = document.createElement('input');
        ingredientInput.type = 'hidden';
        ingredientInput.name = 'ingredients[' + ingredientId + '][quantity_needed]';
        ingredientInput.value = '0';
        form.appendChild(ingredientInput);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection


<div>nu bd #$$ document.body appendChild(form)
    <form action="" method="post"></form>
    <address>document ingredientInput.value = 0
        (ingredient inpu.connect)
    </address>
</div>