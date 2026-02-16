@extends('layouts.app')

@section('title', 'Order Online - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Order - Onsite Dining</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label for="table_id" class="form-label">Select Table (Optional)</label>
                <select class="form-select" id="table_id">
                    <option value="" selected>No table - Direct order only</option>
                    @foreach($tables as $table)
                        <option value="{{ $table->id }}">Table {{ $table->table_number }} (Capacity: {{ $table->capacity }})</option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Select a table for onsite dining.</small>
            </div>

            <h3 class="mb-3">Menu Items</h3>

            @foreach($categories as $category)
                @if($category->menuItems->count() > 0)
                    <div class="mb-4">
                        <h4>{{ $category->name }}</h4>
                        <div class="row">
                            @foreach($category->menuItems as $item)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        @if($item->image)
                                            <img src="{{ asset('images/menu/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 150px; object-fit: cover;">
                                        @endif
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="flex-grow-1">
                                                    <h5 class="card-title">{{ $item->name }}</h5>
                                                    <p class="card-text">{{ $item->description }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="fw-bold">${{ number_format($item->price, 2) }}</span>
                                                        <span class="badge bg-success">In Stock: {{ $item->stock_quantity }}</span>
                                                    </div>
                                                </div>
                                                <div class="ms-3">
                                                    <div class="input-group mb-2" style="width: 120px;">
                                                        <button type="button" class="btn btn-outline-secondary decrement-btn" data-item-id="{{ $item->id }}">-</button>
                                                        <input type="number" class="form-control text-center quantity-input" value="0" min="0" max="{{ $item->stock_quantity }}" data-item-id="{{ $item->id }}" data-price="{{ $item->price }}" readonly>
                                                        <button type="button" class="btn btn-outline-secondary increment-btn" data-item-id="{{ $item->id }}">+</button>
                                                    </div>
                                                    <button type="button" class="btn btn-primary add-to-cart-btn" data-item-id="{{ $item->id }}">Add to Cart</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="col-md-4">
            <form id="order-form" action="{{ route('customer.store-order') }}" method="POST">
                @csrf
                <input type="hidden" id="table_id_hidden" name="table_id" value="">
                <div class="card position-sticky" style="top: 20px;">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div id="order-items" class="mb-3">
                            <p class="text-muted">No items in cart</p>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 id="total-amount">$0.00</h5>
                        </div>
                        <input type="hidden" id="total-amount-input" name="total_amount" value="0">
                        <button type="button" class="btn btn-primary w-100 mt-3" id="place-order-btn" disabled data-bs-toggle="modal" data-bs-target="#billModal">Place Order</button>
                        <button type="button" class="btn btn-secondary w-100 mt-2" id="save-draft-btn" disabled>Save as Draft</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bill Modal -->
    <div class="modal fade" id="billModal" tabindex="-1" aria-labelledby="billModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="billModalLabel">Order Bill</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h3>Restaurant Name</h3>
                        <p class="text-muted">Order Receipt</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Order Date:</strong> <span id="bill-date"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Table:</strong> <span id="bill-table">No table selected</span>
                        </div>
                    </div>

                    <hr>

                    <h6>Order Items:</h6>
                    <div id="bill-items" class="mb-3">
                        <!-- Items will be populated by JavaScript -->
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5>Total Amount:</h5>
                        <h5 id="bill-total">$0.00</h5>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-muted">Thank you for dining with us!</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirm-order-btn">Confirm Order</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const decrementButtons = document.querySelectorAll('.decrement-btn');
        const incrementButtons = document.querySelectorAll('.increment-btn');
        const quantityInputs = document.querySelectorAll('.quantity-input');
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        const orderItemsContainer = document.getElementById('order-items');
        const totalAmountElement = document.getElementById('total-amount');
        const totalAmountInput = document.getElementById('total-amount-input');
        const placeOrderBtn = document.getElementById('place-order-btn');
        const saveDraftBtn = document.getElementById('save-draft-btn');
        const tableSelect = document.getElementById('table_id');
        const tableIdHidden = document.getElementById('table_id_hidden');

        let cart = {}; // {itemId: {name, price, quantity}}

        function updateOrderSummary() {
            let totalAmount = 0;
            let orderItemsHTML = '';
            let hasItems = false;

            for (const itemId in cart) {
                const item = cart[itemId];
                hasItems = true;
                const itemTotal = item.price * item.quantity;
                totalAmount += itemTotal;

                orderItemsHTML += `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>${item.name} x ${item.quantity}</span>
                        <div>
                            <span>$${itemTotal.toFixed(2)}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-item-btn" data-item-id="${itemId}">Remove</button>
                        </div>
                    </div>
                `;
            }

            if (hasItems) {
                orderItemsContainer.innerHTML = orderItemsHTML;
            } else {
                orderItemsContainer.innerHTML = '<p class="text-muted">No items in cart</p>';
            }

            totalAmountElement.textContent = `$${totalAmount.toFixed(2)}`;
            totalAmountInput.value = totalAmount;

            // Enable/disable buttons
            placeOrderBtn.disabled = !hasItems;
            saveDraftBtn.disabled = !hasItems;

            // Update form with cart items
            updateFormInputs();
        }

        function updateFormInputs() {
            // Clear existing inputs
            const existingInputs = document.querySelectorAll('#order-form input[name^="menu_items["]');
            existingInputs.forEach(input => input.remove());

            // Add new inputs for cart items
            for (const itemId in cart) {
                const item = cart[itemId];
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `menu_items[${itemId}][id]`;
                idInput.value = itemId;
                document.getElementById('order-form').appendChild(idInput);

                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `menu_items[${itemId}][quantity]`;
                quantityInput.value = item.quantity;
                document.getElementById('order-form').appendChild(quantityInput);
            }
        }

        decrementButtons.forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.itemId;
                const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
                const currentValue = parseInt(input.value);
                if (currentValue > 0) {
                    input.value = currentValue - 1;
                }
            });
        });

        incrementButtons.forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.itemId;
                const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
                const currentValue = parseInt(input.value);
                const maxValue = parseInt(input.max);
                if (currentValue < maxValue) {
                    input.value = currentValue + 1;
                }
            });
        });

        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.itemId;
                const quantityInput = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
                const quantity = parseInt(quantityInput.value);

                if (quantity > 0) {
                    const itemCard = this.closest('.card');
                    const itemName = itemCard.querySelector('.card-title').textContent;
                    const itemPrice = parseFloat(quantityInput.dataset.price);

                    if (cart[itemId]) {
                        cart[itemId].quantity += quantity;
                    } else {
                        cart[itemId] = {
                            name: itemName,
                            price: itemPrice,
                            quantity: quantity
                        };
                    }

                    // Reset quantity input
                    quantityInput.value = 0;

                    updateOrderSummary();
                } else {
                    alert('Please select a quantity greater than 0.');
                }
            });
        });

        // Remove item from cart
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item-btn')) {
                const itemId = e.target.dataset.itemId;
                delete cart[itemId];
                updateOrderSummary();
            }
        });

        tableSelect.addEventListener('change', function() {
            tableIdHidden.value = this.value;
        });

        // Initialize
        updateOrderSummary();

        // Bill Modal functionality
        const billModal = document.getElementById('billModal');
        const billDate = document.getElementById('bill-date');
        const billTable = document.getElementById('bill-table');
        const billItems = document.getElementById('bill-items');
        const billTotal = document.getElementById('bill-total');
        const confirmOrderBtn = document.getElementById('confirm-order-btn');

        // Populate bill modal when it is shown
        billModal.addEventListener('shown.bs.modal', function() {
            // Populate bill modal with current order data
            const now = new Date();
            billDate.textContent = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();

            // Get selected table
            const selectedTableOption = tableSelect.options[tableSelect.selectedIndex];
            billTable.textContent = selectedTableOption.text;

            // Populate bill items
            let billItemsHTML = '';
            let totalAmount = 0;

            for (const itemId in cart) {
                const item = cart[itemId];
                const itemTotal = item.price * item.quantity;
                totalAmount += itemTotal;

                billItemsHTML += `
                    <div class="d-flex justify-content-between mb-2">
                        <span>${item.name} x ${item.quantity}</span>
                        <span>$${itemTotal.toFixed(2)}</span>
                    </div>
                `;
            }

            billItems.innerHTML = billItemsHTML;
            billTotal.textContent = `$${totalAmount.toFixed(2)}`;
        });

        // Handle order confirmation
        confirmOrderBtn.addEventListener('click', function() {
            // Submit the form
            document.getElementById('order-form').submit();
        });

        // Save as Draft functionality
        saveDraftBtn.addEventListener('click', function() {
            const data = {
                table_id: tableIdHidden.value,
                menu_items: {},
                _token: document.querySelector('#order-form input[name="_token"]').value
            };

            // Collect menu items from cart
            for (const itemId in cart) {
                data.menu_items[itemId] = {
                    id: itemId,
                    quantity: cart[itemId].quantity
                };
            }

            fetch('{{ route("customer.store-draft-order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': data._token
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Draft saved successfully! You can continue editing or confirm the order later.');
                    // Optionally redirect or update UI
                } else {
                    alert('Error saving draft: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving the draft.');
            });
        });
    });
</script>
@endpush
