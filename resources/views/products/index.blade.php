@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Products</h2>
        <p class="text-sm text-gray-500">Manage your warehouse items</p>
    </div>

    <a href="{{ route('products.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">
        + Add Product
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

    @if($products->count() > 0)

    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="p-4 text-left">Product</th>
                <th class="p-4 text-left">Stock</th>
                <th class="p-4 text-left">Price</th>
                <th class="p-4 text-right">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($products as $product)
            <tr class="border-t hover:bg-gray-50">

                <td class="p-4">
                    <div class="font-semibold">{{ $product->name }}</div>
                    <div class="text-xs text-gray-400">ID: {{ $product->id }}</div>
                </td>

                <td class="p-4">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                        {{ $product->stock }} in stock
                    </span>
                </td>

                <td class="p-4 font-medium">
                    ${{ number_format($product->price, 2) }}
                </td>

                <td class="p-4 text-right space-x-2">

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-lg">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')

                        <button class="px-3 py-1 bg-red-100 text-red-600 rounded-lg">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    @else

    <div class="text-center py-12">
        <p class="text-gray-500 mb-4">No products yet</p>

        <a href="{{ route('products.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
            + Add Product
        </a>
    </div>

    @endif

</div>

@endsection