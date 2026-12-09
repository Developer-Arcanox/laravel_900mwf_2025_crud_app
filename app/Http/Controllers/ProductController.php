<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    function showWelcomePage() {
        $data = Product::all();

        return view("welcome", compact("data"));
    }

    function showAddProductForm() {
        return view("addProductForm");
    }

    function addProduct(Request $request) {
        $newProduct = new Product();

        $newProduct->ProductName = $request->productName;
        $newProduct->ProductPrice = $request->productPrice;
        $newProduct->ProductCategory = $request->productCategory;

        $newProduct->save();

        return redirect("/");
    }

    function showUpdateProductForm($id){
        $product = Product::find($id);

        return view("updateProductForm", compact("product"));
    }

    function updateProduct(Request $request) {
        $product = Product::find($request->id);

        $product->ProductName = $request->productName;
        $product->ProductPrice = $request->productPrice;
        $product->ProductCategory = $request->productCategory;

        $product->save();

        return redirect("/");
    }

    function deleteProduct($id) {
        $product = Product::find($id);

        $product->delete();

        return redirect("/");
    }
}
