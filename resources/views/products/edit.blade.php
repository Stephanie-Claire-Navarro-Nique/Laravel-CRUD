<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">

    <div class="bg-white rounded-xl shadow p-8 w-full max-w-md">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Product</h1>

        @if($errors->any())
            <ul class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                @foreach($errors->all() as $error)
                    <li class="text-red-600 text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Product Name</label>
                <input type="text" name="productname" value="{{ $product->productname }}" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Price</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Quantity</label>
                <input type="number" name="quantity" value="{{ $product->quantity }}" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <button type="submit" class="w-full bg-yellow-400 text-white py-2 rounded-lg hover:bg-yellow-500 font-medium">Update</button>
        </form>

        <a href="{{ route('products.index') }}" class="block text-center text-gray-500 hover:text-gray-700 mt-4">Back</a>

    </div>

</body>
</html>