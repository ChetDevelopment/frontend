@extends('layouts.app')
@section('content')
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input name ="name" value = "{{ $product->name }}" type="text" class="form-control"
                            id="name">
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price:</label>
                        <input name="price" type="number" step="0.01" class="form-control" id="price" value="{{ $product->price }}">
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category:</label>
                        <select name="category_id" class="form-control" id="category_id">
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="size" class="form-label">Size:</label>
                        <input name="size" type="text" class="form-control" id="size" value="{{ $product->size }}">
                    </div>
                    <div class="mb-3">
                        <label for="desc" class="form-label">Descrition</label>
                        <div class="form-floating">
                            <textarea name="desc" style="height: 150px"class="form-control" id="desc">{{ $product->desc }}</textarea>
                            <label for="desc">Descrition</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
@endsection
