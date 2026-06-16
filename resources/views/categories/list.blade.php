@extends('layouts.app')
@section('content')
        {{-- {{dd($categories)}} --}}
        <a href="{{ route('categories.create') }}" class="btn btn-info"> create+</a>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Des</th>
                    <th>Products</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->dec }}</td>
                        <td>{{ $category->products_count ?? $category->products->count() }}</td>
                        <td>
                            <a href="" data-bs-toggle="modal" data-bs-target="#showCategory{{ $category->id }}">
                                <i class="fa-solid fa-eye text-success"></i>
                            </a>
                            |
                            <a href="{{ route('categories.edit', $category->id) }}">
                                <i class="fa-solid fa-pen-to-square text-info"></i>
                            </a>
                            |
                            <a href="" data-bs-toggle="modal" data-bs-target="#deleteCategory{{ $category->id }}">
                                <i class="fa-solid fa-trash text-danger"></i>
                            </a>
                            <!-- Modal -->
                            @include('categories.show')
                            @include('categories.delete')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
@endsection
