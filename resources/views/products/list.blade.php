@extends('layouts.app')
@section('content')
        {{-- {{dd($categories)}} --}}
        <a href="{{ route('products.create') }}" class="btn btn-info"> create+</a>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Size</th>
                    <th>Des</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->size }}</td>
                        <td>{{ $product->desc }}</td>
                        <td>
                            <a href="" data-bs-toggle="modal" data-bs-target="#showProduct{{ $product->id }}">
                                <i class="fa-solid fa-eye text-success"></i>
                            </a>
                            |
                            <a href="{{ route('products.edit', $product->id) }}">
                                <i class="fa-solid fa-pen-to-square text-info"></i>
                            </a>
                            |
                            <a href="" data-bs-toggle="modal" data-bs-target="#deleteProduct{{ $product->id }}">
                                <i class="fa-solid fa-trash text-danger"></i>
                            </a>
                            <!-- Modal -->
                            @include('products.show')
                            @include('products.delete')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
@endsection
