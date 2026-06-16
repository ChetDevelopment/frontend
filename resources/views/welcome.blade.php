@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12 text-center">
            <h1>Welcome</h1>
            <p class="lead">Select a section to manage</p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Products</a>
                <a href="{{ route('categories.index') }}" class="btn btn-success btn-lg">Categories</a>
                <a href="{{ route('users.index') }}" class="btn btn-info btn-lg">Users</a>
            </div>
        </div>
    </div>
@endsection
