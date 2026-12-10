@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Products</h1>
            <p class="mt-1 text-sm text-slate-500">Manage your product catalog, pricing, and stock levels.</p>
        </div>

        <a
            href="{{ route('product.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-indigo-700 transition"
        >
            + Add Product
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        @if ($products->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-base font-medium text-slate-900">No products yet</p>
                <p class="mt-1 text-sm text-slate-500">Get started by adding your first product.</p>
                <div class="mt-6">
                    <a
                        href="{{ route('product.create') }}"
                        class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition"
                    >
                        + Add Product
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">#</th>
                            <th scope="col" class="px-6 py-3.5">Name</th>
                            <th scope="col" class="px-6 py-3.5">Price</th>
                            <th scope="col" class="px-6 py-3.5">Stock</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($products as $product)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-900">
                                    {{ $product->name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-700">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($product->stock > 10)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                            {{ $product->stock }} in stock
                                        </span>
                                    @elseif ($product->stock > 0)
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700">
                                            {{ $product->stock }} low stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700">
                                            Out of stock
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('product.edit', $product->id) }}"
                                            class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('product.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 transition cursor-pointer"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection