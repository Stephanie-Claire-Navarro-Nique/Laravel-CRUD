<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 p-10">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">Product List</h1>

    @if(session('success'))
        <p class="text-green-600 mb-4">{{ session('success') }}</p>
    @endif

    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg 
    hover:bg-blue-600">Add Product</a>

    <table class="w-full mt-6 bg-white rounded-xl shadow">
        <tr class="bg-gray-100 text-left">
            <th class="p-4">ID</th>
            <th class="p-4">Product Name</th>
            <th class="p-4">Price</th>
            <th class="p-4">Quantity</th>
            <th class="p-4">Actions</th>
        </tr>

        @foreach($products as $product)
        <tr class="border-t">
            <td class="p-4">{{ $product->id }}</td>
            <td class="p-4">{{ $product->productname }}</td>
            <td class="p-4">{{ $product->price }}</td>
            <td class="p-4">{{ $product->quantity }}</td>
            <td class="p-4 flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-400 
                text-white px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded 
                    hover:bg-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</body>
</html>