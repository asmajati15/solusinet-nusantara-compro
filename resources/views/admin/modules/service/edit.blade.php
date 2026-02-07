@extends('admin.layouts.mainapp')

@section('title', 'Edit Layanan')

@section('content')
<!-- end page title -->
<div class="row d-flex justify-content-center my-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.service.update') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <input name="id" type="hidden" value="{{ $data['id'] }}">
                            <div class="mb-3">
                                <label for="input-title" class="form-label"><strong>Judul Layanan</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="title" id="input-title" value="{{ $data['title'] }}" placeholder="Judul Layanan">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="input-description" class="form-label"><strong>Deskripsi</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <textarea class="form-control" name="description" id="input-description" rows="5" placeholder="Deskripsi Layanan">{{ $data['description'] }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="input-icon" class="form-label"><strong>Icon</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        @if (isset($data['icon']))
                                        <input name="icon" type="file" class="dropify" data-height="150" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg webp svg" data-default-file="{{ URL::asset('/storage/images/'.$data['icon']) }}"/>
                                        @else
                                        <input name="icon" type="file" class="dropify" data-height="150" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg webp svg"/>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="input-status" class="form-label"><strong>Status</strong></label>
                                    <div class="input-group">
                                        <select name="status" class="form-select">
                                            <option value="Y" {{ $data['status'] == 'Y' ? 'selected' : '' }}>Aktif</option>
                                            <option value="N" {{ $data['status'] == 'N' ? 'selected' : '' }}>Tidak Aktif</option>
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
        formDataUpdate.append('description', $element.find('[name="description"]').val());
        formDataUpdate.append('status', $element.find('[name="status"]').val());

        // Get the image input element
        const imageInput = $element.find('[name="icon"]')[0];
        // Check if an image has been selected
        if (imageInput.files.length > 0) {
            // Append the image file to the FormData object
            formDataUpdate.append('icon', imageInput.files[0]);
        }

        axios.post('/admin/service', formDataUpdate, {
            headers: {
                'Content-Type': 'application/form-data',
                'Accept': 'application/json'
            }
        })
        .then(resultJson => {
            Swal.fire('Berhasil', 'Data layanan berhasil disimpan', 'success');
            if(resultJson.data.redirect){
                document.location.href = resultJson.data.redirect;
            }else{
                document.location.href = '/admin/service';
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
