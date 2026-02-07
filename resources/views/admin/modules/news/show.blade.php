@extends('admin.layouts.mainapp')

@section('title', 'Detail Berita')

@section('content')
<!-- end page title -->
<div class="row d-flex justify-content-center my-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Judul</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="title" value="{{ $data['title'] }}" placeholder="Judul" disabled>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Gambar</strong></label>
                            <div class="input-group">
                                @if (isset($data['image']) && $data['image'])
                                <div class="w-100">
                                    <img src="{{ asset('storage/images/'.$data['image']) }}" alt="{{ $data['title'] }}" class="img-thumbnail" style="max-width:100%;max-height:400px;object-fit:cover">
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/images/'.$data['image']) }}" target="_blank" class="btn btn-sm btn-primary">Lihat Gambar</a>
                                    </div>
                                </div>
                                @else
                                <p class="text-muted">Tidak ada gambar</p>
                                @endif
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="example-text-input" class="form-label"><strong>Kategori</strong></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="{{ $data['category'] ?? '-' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="example-text-input" class="form-label"><strong>Tanggal</strong></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="{{ $data['date'] ?? '-' }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Slug</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="{{ $data['slug'] ?? '-' }}" disabled>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Status</strong></label>
                            <div class="input-group">
                                @if(($data['status'] ?? 'Y') == 'Y')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                        <div class="mb-3">
                            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Kembali</a>
                            <a href="{{ route('admin.news.index') }}/{{ $data['id'] }}/edit" class="btn btn-success">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

