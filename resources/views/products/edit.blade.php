<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('product.update', $product->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ $product->name }}" />
        </div>
        <div>
            <label>Qty</label>
            <input type="text" name="qty" value="{{ $product->qty }}" />
        </div>
        <div>
            <label>Price</label>
            <input type="text" name="price" value="{{ $product->price }}" />
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" value="{{ $product->description }}" />
        </div>
        <div>
            <input type="submit" value="Update Product" />
        </div>
    </form>
</body>
</html>
