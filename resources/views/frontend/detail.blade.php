@extends('layouts.eshop')
@section('title', $service->service_name . ' - My Health')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-8">
     
        <span class="badge bg-secondary mb-2">{{ $service->category->category_name ?? '-' }}</span>
        
       
        <h1 class="display-5 fw-bolder">{{ $service->service_name }}</h1>
        
       
        <div class="fs-4 mb-4">
            <span class="fw-bold text-primary">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
        </div>
        
      
        <p class="lead mb-4">{{ $service->description }}</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="bg-light p-4 rounded-3 border">
            <form method="POST" action="{{ route('service-selection.put', $service->id) }}">
                @csrf
                @method('PUT')
                <div class="d-flex align-items-center gap-3">
                    <input name="quantity" type="hidden" value="1" />
                    
                    <button class="btn btn-primary flex-shrink-0" type="submit">
                        <i class="bi-clipboard2-plus me-1"></i> Pilih Layanan Ini
                    </button>
                </div>
            </form>
        </div>

      
        <div class="mt-4">
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </div>
</div>
@endsection