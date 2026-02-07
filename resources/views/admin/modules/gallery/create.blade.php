@extends('admin.layouts.mainapp')

@section('title', 'Tambah Galeri')

@section('content')
<div class="row d-flex justify-content-center my-5 h-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <div class="mb-3">
                                <label for="input-title" class="form-label"><strong>Judul/Keterangan</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="title" id="input-title" placeholder="Judul atau Keterangan Gambar">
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
                                    <label for="input-category" class="form-label"><strong>Kategori</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select name="category" class="form-select" id="input-category">
                                            <option value="">Pilih Kategori</option>
                                            <option value="Infrastruktur">Infrastruktur</option>
                                            <option value="Event">Event</option>
                                            <option value="Tim">Tim</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="input-status" class="form-label"><strong>Status</strong></label>
                                    <div class="input-group">
                                        <select name="status" class="form-select">
                                            <option value="Y">Aktif</option>
                                            <option value="N">Tidak Aktif</option>
                                        </select>
                                    </div>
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
        
        formDataCreate.append('category', $element.find('[name="category"]').val());
        formDataCreate.append('status', $element.find('[name="status"]').val());

        axios.post('/admin/gallery', formDataCreate, {
            headers: {
                'Content-Type': 'application/form-data',
                'Accept': 'application/json'
            }
        })
        .then(resultJson => {
            Swal.fire('Berhasil', 'Data galeri berhasil disimpan', 'success');
            if(resultJson.data.redirect){
                document.location.href = resultJson.data.redirect;
            }else{
                document.location.href = '/admin/gallery';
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

