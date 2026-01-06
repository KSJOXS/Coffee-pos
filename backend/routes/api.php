<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- 1. Public Routes (ລູກຄ້າທົ່ວໄປ ແລະ ໜ້າ Menu ເຂົ້າເຖິງໄດ້ທັນທີ) ---
Route::get('/', function () {
    return response()->json([
        'message' => 'Coffee Shop POS API',
        'status' => 'Connected'
    ]);
});

// Route ສຳລັບໃຫ້ໜ້າ Frontend ດຶງໄປໂຊ (Public)
Route::get('products', [ProductController::class, 'index']);
Route::get('categories', [CategoryController::class, 'index']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);


// --- 2. Protected Routes (ຕ້ອງມີ Token/Login ເທົ່ານັ້ນ) ---
Route::middleware('auth:sanctum')->group(function () {

    // Profile & Logout
    Route::get('/profile', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // ການຈັດການ Order (Cashier & Admin)
    Route::apiResource('orders', OrderController::class);
    Route::post('orders/{order}/process', [OrderController::class, 'process']);
    Route::post('orders/{order}/complete', [OrderController::class, 'complete']);

    // --- 3. Admin Only Routes (ສະເພາະ Admin ເທົ່ານັ້ນ) ---
    Route::middleware('role:admin')->group(function () {

        // ສະຖິຕິ Dashboard
        Route::get('/dashboard-stats', [DashboardController::class, 'getStats']);

        // ການຈັດການ User (CRUD)
        Route::apiResource('users', UserController::class);

        // ການຈັດການສິນຄ້າ (CUD) - ຍົກເວັ້ນ Read ທີ່ເຮົາເປີດ Public ໄວ້ຂ້າງເທິງແລ້ວ
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);

        // ການຈັດການໝວດໝູ່ (CUD)
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
    });
});
