<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Add Product</h1>

    <form action="/addProduct" method="post">
        @csrf
        <input type="text" name="productName" placeholder="Product name">
        <br><br>
        <input type="text" name="productPrice" placeholder="Product price">
        <br><br>
        <input type="text" name="productCategory" placeholder="Product category">
        <br><br>

        <input type="submit">
    </form>
</body>
</html>