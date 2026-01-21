@extends('layouts.app')

@section('content')
    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Edit</h4>
        </div>
        <div class="card-body">
           <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back </a>

           <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mt-2">
                    <label for="name">Name:</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" placeholder="Enter Product Name">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-2">
                    <label for="detail">Detail:</label>
                    <textarea name="detail" class="form-control" placeholder="Enter Product Detail">{{ $product->detail }}</textarea>
                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-2">
                <button type="submit" class="btn btn-success btn-sm mt-3"><i class="fas fa-save"></i> Update</button>
                </div>

            </form>
        </div>
    </div>

@endsection