@extends('admin.layouts.mainapp')

@section('title', 'Edit Galeri')

@section('content')
<!-- end page title -->
<div class="row d-flex justify-content-center my-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.gallery.update') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <input name="id" type="hidden" value="{{ $data['id'] }}">
                            <div class="mb-3">
                                <label for="input-title" class="form-label"><strong>Judul/Keterangan</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="title" id="input-title" value="{{ $data['title'] }}" placeholder="Judul atau Keterangan Gambar">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="input-image" class="form-label"><strong>Gambar</strong></label>
                                <div class="input-group">
                                    @if (isset($data['image']) && $data['image'])
                                    <input name="image" type="file" class="dropify" data-height="200" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg webp" data-default-file="{{ asset('storage/images/'.$data['image']) }}"/>
                                    @else
                                    <input name="image" type="file" class="dropify" data-height="200" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg webp"/>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="input-category" class="form-label"><strong>Kategori</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select name="category" class="form-select" id="input-category">
                                            <option value="">Pilih Kategori</option>
                                            <option value="Infrastruktur" {{ $data['category'] == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                                            <option value="Event" {{ $data['category'] == 'Event' ? 'selected' : '' }}>Event</option>
                                            <option value="Tim" {{ $data['category'] == 'Tim' ? 'selected' : '' }}>Tim</option>
                                            <option value="Lainnya" {{ $data['category'] == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="input-status" class="form-label"><strong>Status</strong></label>
                                    <div class="input-group">
                                        <select name="status" class="form-select">
                                            <option value="Y" {{ ($data['status'] ?? 'Y') == 'Y' ? 'selected' : '' }}>Aktif</option>
                                            <option value="N" {{ ($data['status'] ?? 'Y') == 'N' ? 'selected' : '' }}>Tidak Aktif</option>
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

        let formDataUpdate = new FormData();
        formDataUpdate.append('_method', `PUT`);
        formDataUpdate.append('_token', '{{ csrf_token() }}');
        formDataUpdate.append('id', $element.find('[name="id"]').val());
        formDataUpdate.append('title', $element.find('[name="title"]').val());
        
        // Get the image input element
        const imageInput = $element.find('[name="image"]')[0];
        if (imageInput.files.length > 0) {
            formDataUpdate.append('image', imageInput.files[0]);
        }
        
        formDataUpdate.append('category', $element.find('[name="category"]').val());
        formDataUpdate.append('status', $element.find('[name="status"]').val());

        axios.post('/admin/gallery', formDataUpdate, {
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

