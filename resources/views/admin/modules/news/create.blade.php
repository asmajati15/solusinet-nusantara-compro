@extends('admin.layouts.mainapp')

@section('title', 'Tambah Berita')

@section('content')
<div class="row d-flex justify-content-center my-5 h-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <div class="mb-3">
                                <label for="input-title" class="form-label"><strong>Judul Berita</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="title" id="input-title" placeholder="Judul Berita">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="input-image" class="form-label"><strong>Gambar</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input name="image" type="file" class="dropify" data-height="200" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg webp"/>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="input-date" class="form-label"><strong>Tanggal</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="date" class="form-control" name="date" id="input-date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="input-category" class="form-label"><strong>Kategori</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select name="category" class="form-select" id="input-category">
                                            <option value="">Pilih Kategori</option>
                                            <option value="TEKNOLOGI">TEKNOLOGI</option>
                                            <option value="LAYANAN">LAYANAN</option>
                                            <option value="PERUSAHAAN">PERUSAHAAN</option>
                                            <option value="INFORMASI">INFORMASI</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="input-slug" class="form-label"><strong>Slug</strong> <small class="text-muted">(Opsional)</small></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="slug" id="input-slug" placeholder="judul-berita-url-friendly">
                                </div>
                                <small class="text-muted">URL friendly untuk detail berita (otomatis dari judul jika kosong)</small>
                            </div>

                            <div class="mb-3">
                                <label for="input-status" class="form-label"><strong>Status</strong></label>
                                <div class="input-group">
                                    <select name="status" class="form-select">
                                        <option value="Y">Aktif</option>
                                        <option value="N">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-success waves-effect waves-light">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('stylesheet')
    <style>
        p.dropify-infos-message{
            font-size: 14px;
        }
    </style>
@endpush

@push('scripts')
<script>
    $('.dropify').dropify();
    
    const doSubmit = (element, event) => {
        event.preventDefault();
        $element = $(element);

        $element.find('[type="submit"]')
            .addClass('disabled')
            .attr('disabled', 'disabled')
            .html('Sedang Mengirim Data');

        let formDataCreate = new FormData();
        formDataCreate.append('_token', '{{ csrf_token() }}');
        formDataCreate.append('title', $element.find('[name="title"]').val());
        
        // Get the image input element
        const imageInput = $element.find('[name="image"]')[0];
        if (imageInput.files.length > 0) {
            formDataCreate.append('image', imageInput.files[0]);
        }
        
        formDataCreate.append('date', $element.find('[name="date"]').val());
        formDataCreate.append('category', $element.find('[name="category"]').val());
        formDataCreate.append('slug', $element.find('[name="slug"]').val());
        formDataCreate.append('status', $element.find('[name="status"]').val());

        axios.post('/admin/news', formDataCreate, {
            headers: {
                'Content-Type': 'application/form-data',
                'Accept': 'application/json'
            }
        })
        .then(resultJson => {
            Swal.fire('Berhasil', 'Data berita berhasil disimpan', 'success');
            if(resultJson.data.redirect){
                document.location.href = resultJson.data.redirect;
            }else{
                document.location.href = '/admin/news';
            }
        })
        .catch(errorResponse => {
            handleErrorRequest(errorResponse);
        })
        .then(() => {
            $element.find('[type="submit"]')
                .removeClass('disabled')
                .removeAttr('disabled')
                .html('Simpan Data');
        });
    };
</script>
@endpush

