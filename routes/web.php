<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, "showWelcomePage"]);

Route::get("/addProductForm", [ProductController::class, "showAddProductForm"]);

Route::post("/addProduct", [ProductController::class, "addProduct"]);

Route::get('/updateProductForm/{id}', [ProductController::class, "showUpdateProductForm"]);

Route::put("/updateProduct", [ProductController::class, "updateProduct"]);

Route::delete("/deleteProduct/{id}", [ProductController::class, "deleteProduct"]);