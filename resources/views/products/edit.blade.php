@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">Edit Product</h2>

<div class="bg-white p-6 rounded-2xl shadow-sm border max-w-xl">

<form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="text-sm text-gray-600">Product Name</label>
        <input type="text" name="name" value="{{ $product->name }}"
               class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div>
        <label class="text-sm text-gray-600">Stock</label>
        <input type="number" name="stock" value="{{ $product->stock }}"
               class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div>
        <label class="text-sm text-gray-600">Price</label>
        <input type="text" name="price" value="{{ $product->price }}"
               class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div class="flex justify-end gap-3 pt-4">

        <a href="{{ route('products.index') }}"
           class="px-4 py-2 bg-gray-100 rounded-lg">
            Cancel
        </a>

        <button type="submit"
                class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Update
        </button>

    </div>

</form>

</div>

@endsection