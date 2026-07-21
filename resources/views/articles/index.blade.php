@extends($layout)
@section('title', 'Artikel Kesehatan')

@section('page_title') <i class="bi bi-journal-medical me-2"></i>Artikel Kesehatan @endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Artikel</li>
@endsection

@push('styles')
    <style>
        .article-grid {
            display: grid;
            gap: 2rem;
            margin-top: 2rem;
            padding: 0.5rem 0;
        }

        @media (min-width: 1200px) {
            .article-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 768px) and (max-width: 1199px) {
            .article-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767px) {
            .article-grid {
                grid-template-columns: 1fr;
            }
        }

        .article-card {
            border: none;
            border-radius: 0.5rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f5f7fa;
            display: block;
        }

        .article-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #e8f1fb 0%, #d4e4f7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .article-card .card-body {
            padding: 1.75rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .article-card .btn-sm {
            padding: 0.4rem 0.6rem;
            font-size: 0.85rem;
        }

        .article-card .card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 2.8rem;
            /* pindah dari inline style ke sini */
        }

        .article-card .card-meta {
            margin-top: 0.25rem;
        }
    </style>
@endpush

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
        <form method="GET" action="{{ route('articles.index') }}" class="d-flex gap-2 flex-grow-1"
            style="max-width: 400px;">
            <input type="text" name="search" class="form-control" placeholder="Cari artikel..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            @if(!empty($search))
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        @can('delete-permission')
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#btnFormModal">
                <i class="bi bi-plus-circle me-1"></i> Artikel Baru
            </button>
        @endcan
    </div>


    @if($articles->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-1 d-block mb-3 opacity-25"></i>
            <p>{{ !empty($search) ? 'Artikel tidak ditemukan untuk "' . $search . '"' : 'Belum ada artikel.' }}</p>
        </div>
    @else
        <div class="article-grid" id="articleGrid">
            @foreach ($articles as $a)
                @if($a->status === 'published' || auth()->user()->can('delete-permission'))
                    <div id="tr_{{ $a->id }}">
                        <div class="article-card">

                            @if ($a->image && $a->image !== 'default-image.png')
                                <img src="{{ asset('img/categories/' . $a->image) }}" class="article-image" alt="{{ $a->title }}">
                            @else
                                <div class="article-placeholder">
                                    <i class="bi bi-journal-medical text-primary" style="font-size: 3rem; opacity: 0.3;"></i>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                                    <span
                                        class="badge {{ $a->status == 'published' ? 'bg-success' : ($a->status == 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                    @can('delete-permission')
                                        <small class="text-muted">#{{ $a->id }}</small>
                                    @endcan
                                </div>

                                <h6 class="card-title fw-bold mb-2 flex-grow-1" id="td_title_{{ $a->id }}"
                                    style="line-height: 1.4; min-height: 2.8rem;">{{ $a->title }}</h6>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-person me-1"></i>{{ $a->user->name ?? 'Unknown' }}
                                </p>

                                <div class="d-flex gap-2 flex-wrap mt-auto">
                                    <a href="{{ route('articles.show', $a->id) }}" class="btn btn-primary btn-sm flex-grow-1">
                                        <i class="bi bi-book me-1"></i> Baca
                                    </a>
                                    @can('delete-permission')
                                        <button class="btn btn-outline-secondary btn-sm show-image" data-id="{{ $a->id }}"
                                            data-title="{{ $a->title }}" title="Lihat Gambar">
                                            <i class="bi bi-image"></i>
                                        </button>
                                        <button class="btn btn-outline-info btn-sm" onclick="getEditFormB({{ $a->id }})"
                                            data-bs-toggle="modal" data-bs-target="#modalEditB" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm"
                                            onclick="if(confirm('Hapus artikel ini?')) deleteDataRemove({{ $a->id }})" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

@endsection

@push('modals')

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalTitle">Gambar Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="articleImage" src="" class="img-fluid rounded" alt="Article Image" style="max-height: 350px;">
                </div>
            </div>
        </div>
    </div>

    @can('delete-permission')
}
        <div class="modal fade" id="btnFormModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('articles.store') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Artikel Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="title" class="form-control" placeholder="Judul artikel..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konten</label>
                                <textarea name="content" class="form-control" rows="5" placeholder="Tulis konten artikel..."
                                    required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditB" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body" id="modalContentB">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endpush

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function getEditFormB(id) {
            $('#modalContentB').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
            $.ajax({
                type: 'POST',
                url: '{{ route('articles.getEditFormB') }}',
                data: { '_token': '{{ csrf_token() }}', 'id': id },
                success: function (data) { $('#modalContentB').html(data.msg); }
            });
        }

        function saveDataUpdate(id) {
            var title = $('#etitle').val();
            var content = $('#econtent').val();
            var status = $('#estatus').val();
            $.ajax({
                type: 'POST',
                url: '{{ route('articles.saveDataUpdate') }}',
                data: { '_token': '{{ csrf_token() }}', 'id': id, 'title': title, 'content': content, 'status': status },
                success: function (data) {
                    if (data.status == "oke") {
                        $('#td_title_' + id).html(title);
                        bootstrap.Modal.getInstance(document.getElementById('modalEditB')).hide();
                    }
                }
            });
        }

        function deleteDataRemove(id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('articles.deleteData') }}',
                data: { '_token': '{{ csrf_token() }}', 'id': id },
                success: function (data) {
                    if (data.status == "oke") $('#tr_' + id).remove();
                }
            });
        }

        $(document).on('click', '.show-image', function () {
            let id = $(this).data('id');
            $.ajax({
                url: '/articles/' + id + '/image',
                type: 'GET',
                success: function (res) {
                    $('#articleImage').attr('src', '{{ asset('img/categories/') }}/' + res.image);
                    $('#imageModal').modal('show');
                }
            });
        });
    </script>
@endsection