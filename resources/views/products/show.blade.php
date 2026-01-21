@extends('layouts.app')

@section('content')
    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Show</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back </a>
            
                <div class="mb-4">
                    <p><strong>Name:</strong> {{ $product->name }}</p>
                    <p><strong>Detail:</strong> {{ $product->detail }}</p>
                </div>
        </div>
    </div>
@endsection