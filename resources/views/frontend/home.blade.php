@extends('layouts.eshop')
@section('title', 'Katalog Layanan - My Health')

@section('content')
<div class="container py-5">
    <div class="row">
       
        @foreach($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100"> 
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $service->category->category_name ?? '-' }}</span>
                        <h5 class="card-title">{{ $service->service_name }}</h5>
                        <p class="text-primary fw-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                        <a href="{{ route('catalog.detail', $service->id) }}" class="btn btn-primary btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection