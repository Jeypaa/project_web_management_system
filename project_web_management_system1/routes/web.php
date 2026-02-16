<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminIngredientController;
use App\Http\Controllers\WaiterController;

// Customer routes
Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/menu', [CustomerController::class, 'menu'])->name('customer.menu');
Route::get('/book-table', [CustomerController::class, 'bookTable'])->name('customer.book-table');
Route::post('/reservation', [CustomerController::class, 'storeReservation'])->name('customer.store-reservation');
Route::get('/order', [CustomerController::class, 'order'])->name('customer.order');
Route::post('/order/draft', [CustomerController::class, 'storeDraftOrder'])->name('customer.store-draft-order');
Route::post('/order/{id}/confirm', [CustomerController::class, 'confirmOrder'])->name('customer.confirm-order');
Route::delete('/order/{id}/cancel', [CustomerController::class, 'cancelOrder'])->name('customer.cancel-order');
Route::post('/order', [CustomerController::class, 'storeOrder'])->name('customer.store-order');
Route::get('/order/confirmation/{id}', [CustomerController::class, 'orderConfirmation'])->name('customer.order.confirmation');

// Authentication routes
require __DIR__.'/auth.php';

// Logout route
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Dashboard route
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isKitchen()) {
        return redirect()->route('kitchen.dashboard');
    } elseif ($user->isCashier()) {
        return redirect()->route('cashier.dashboard');
    } elseif ($user->isOwner()) {
        return redirect()->route('owner.dashboard');
    } elseif ($user->isWaiter()) {
        return redirect()->route('waiter.dashboard');
    } else {
        return redirect()->route('customer.index');
    }
})->middleware(['auth'])->name('dashboard');


// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Ingredients (Admin only)
    Route::resource('ingredients', AdminIngredientController::class);
    Route::post('/ingredients/update-stock', [AdminIngredientController::class, 'updateStock'])
        ->name('ingredients.update-stock');

    // Ready Count Update
    Route::put('/orders/{id}/ready', [AdminController::class, 'updateReadyStatus'])
        ->name('orders.update-ready');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::put('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');

    Route::get('/reservations', [AdminController::class, 'reservations'])->name('reservations');
    Route::get('/reservations/{id}', [AdminController::class, 'showReservation'])->name('reservations.show');
    Route::put('/reservations/{id}/status', [AdminController::class, 'updateReservationStatus'])->name('reservations.update-status');

    Route::get('/tables', [AdminController::class, 'tables'])->name('tables');
    Route::get('/tables/create', [AdminController::class, 'createTable'])->name('tables.create');
    Route::post('/tables', [AdminController::class, 'storeTable'])->name('tables.store');
    Route::get('/tables/{id}/edit', [AdminController::class, 'editTable'])->name('tables.edit');
    Route::put('/tables/{id}', [AdminController::class, 'updateTable'])->name('tables.update');
    Route::delete('/tables/{id}', [AdminController::class, 'deleteTable'])->name('tables.delete');

    Route::resource('categories', CategoryController::class);
});


// Kitchen routes
Route::middleware(['auth', 'role:kitchen'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu-items', [KitchenController::class, 'menuItems'])->name('menu-items');
    Route::get('/menu-items/create', [KitchenController::class, 'createMenuItem'])->name('menu-items.create');
    Route::post('/menu-items', [KitchenController::class, 'storeMenuItem'])->name('menu-items.store');
    Route::get('/menu-items/{id}/edit', [KitchenController::class, 'editMenuItem'])->name('menu-items.edit');
    Route::put('/menu-items/{id}', [KitchenController::class, 'updateMenuItem'])->name('menu-items.update');
    Route::delete('/menu-items/{id}', [KitchenController::class, 'deleteMenuItem'])->name('menu-items.delete');
    Route::get('/orders', [KitchenController::class, 'orders'])->name('orders');
    Route::put('/orders/{id}/status', [KitchenController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::get('/menu-items/{id}/ingredients', [KitchenController::class, 'menuItemIngredients'])->name('menu-items.ingredients');
    Route::put('/menu-items/{id}/ingredients', [KitchenController::class, 'updateMenuItemIngredients'])->name('menu-items.update-ingredients');
    Route::post('/ingredients/update-stock', [KitchenController::class, 'updateStock'])->name('ingredients.update-stock');
    Route::put('/items/{id}/ready', [KitchenController::class, 'markReady'])->name('items.ready');
});

// Cashier routes
Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [CashierController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [CashierController::class, 'viewOrder'])->name('orders.view');
    Route::put('/orders/{id}/payment', [CashierController::class, 'updatePaymentStatus'])->name('orders.update-payment');
});

// Owner routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/tables', [OwnerController::class, 'tables'])->name('tables');
    Route::get('/menu-items', [OwnerController::class, 'menuItems'])->name('menu-items');
    Route::get('/orders', [OwnerController::class, 'orders'])->name('orders');
    Route::get('/reservations', [OwnerController::class, 'reservations'])->name('reservations');
});

//Waiters routes
Route::middleware(['auth','role:waiter'])->prefix('waiter')->name('waiter.')->group(function () {
    Route::get('/dashboard', [WaiterController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [WaiterController::class, 'orders'])->name('orders');
    Route::get('/orders/data', [WaiterController::class, 'getOrders'])->name('orders.data');
    Route::post('/orders/{id}/complete', [WaiterController::class, 'markCompleted'])->name('orders.complete');
    Route::put('/orders/{id}/status', [WaiterController::class, 'updateStatus'])->name('orders.update-status');
    Route::put('/item/{id}/status', [WaiterController::class, 'updateItemStatus'])->name('item.update-status');
});
    
