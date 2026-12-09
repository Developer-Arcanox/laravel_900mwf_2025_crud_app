<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Update Product</h1>

    <form action="/updateProduct" method="post">
        @csrf
        @method("PUT")
        <input type="hidden" name="id" value="{{$product->id}}">
        <input type="text" name="productName" placeholder="Product name" value="{{$product->ProductName}}">
        <br><br>
        <input type="text" name="productPrice" placeholder="Product price" value="{{$product->ProductPrice}}">
        <br><br>
        <input type="text" name="productCategory" placeholder="Product category" value="{{$product->ProductCategory}}">
        <br><br>

        <input type="submit">
    </form>
</body>
</html>