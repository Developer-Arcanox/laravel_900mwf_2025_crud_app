<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Dashboard</h1>

    <a href="/addProductForm">
        <button>Add Product</button>
    </a>

    <br><br>

    <table border="1">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Product Category</th>
            <th>Product Update</th>
            <th>Product Delete</th>
        </tr>

        @foreach($data as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->ProductName }}</td>
            <td>{{ $product->ProductPrice }}</td>
            <td>{{ $product->ProductCategory }}</td>
            <td>
                <a href="/updateProductForm/{{$product->id}}">
                    <button>Update</button>
                </a>
            </td>
            <td>
                <form action="/deleteProduct/{{$product->id}}" method="post">
                    @csrf
                    @method("DELETE")

                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
