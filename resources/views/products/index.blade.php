@extends('layouts.app')

@section('content')
<div class= "card-header">
    <div class="bg-primary py-3">
        <h3 class="text-white text-center">Product Menu</h3>
    </div>
    <div class="card-header">
        <h4>Product List</h4>
    </div>
    <div class="card-body">
        @session('success')
        <div class="alert alert-success"> {{ $value }}</div>
        @endsession

        <a href="{{ route('products.create') }}" class="btn btn-success sm mb-3"><i class="fas fa-plus"></i> Create New Product</a>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th width="50px">Id</th>
                    <th>Name</th>
                    <th>Detail</th>
                    <th width="250px">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->detail }}</td>
                    <td>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Show</a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection