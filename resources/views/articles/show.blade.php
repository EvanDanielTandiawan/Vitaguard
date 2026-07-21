@extends($layout)
@section('title', $article->title)

@section('page_title') <i class="bi bi-book me-2"></i>Artikel Kesehatan @endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($article->title, 30) }}</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">


                @if ($article->image && $article->image !== 'default-image.png')
                    <img src="{{ asset('img/categories/' . $article->image) }}"
                         class="img-fluid rounded-3 mb-4 w-100"
                         style="max-height: 380px; object-fit: cover;"
                         alt="{{ $article->title }}">
                @endif

 
                <span class="badge {{ $article->status == 'published' ? 'bg-success' : ($article->status == 'draft' ? 'bg-secondary' : 'bg-danger') }} mb-3">
                    {{ ucfirst($article->status) }}
                </span>

                <h1 class="fw-bold fs-3 mb-3">{{ $article->title }}</h1>

                <div class="d-flex align-items-center gap-3 text-muted small mb-4 pb-3 border-bottom">
                    <span><i class="bi bi-person me-1"></i>{{ $article->user->name ?? 'Unknown Author' }}</span>
                    <span><i class="bi bi-calendar me-1"></i>{{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d M Y') : '-' }}</span>
                </div>

           
                <div class="article-content" style="line-height: 1.9; font-size: 1.05rem; color: #333;">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <div class="border-top mt-5 pt-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection