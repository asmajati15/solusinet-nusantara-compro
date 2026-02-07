@extends('admin.layouts.mainapp')

@section('title', 'Tambah Layanan')

@section('content')
<div class="row d-flex justify-content-center my-5 h-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.service.store') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <div class="mb-3">
                                <label for="input-title" class="form-label"><strong>Judul Layanan</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="title" id="input-title" placeholder="Judul Layanan">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="input-description" class="form-label"><strong>Deskripsi</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <textarea class="form-control" name="description" id="input-description" rows="5" placeholder="Deskripsi Layanan"></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="input-icon" class="form-label"><strong>Icon</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select class="form-control select2" name="icon" id="input-icon">
                                            <option value="">Pilih Icon</option>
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

@push('stylesheets')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    <style>
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            padding-left: 12px;
        }
        .select2-container .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
        .select2-result-icon {
            font-size: 20px;
            margin-right: 10px;
            vertical-align: middle;
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('/assets-admin/js/boxicons-list.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            data: boxiconsData,
            templateResult: formatIcon,
            templateSelection: formatIcon,
            escapeMarkup: function(m) { return m; }
        });
    });

    function formatIcon (state) {
        if (!state.id) {
            return state.text;
        }
        return '<i class="' + state.id + ' select2-result-icon"></i> ' + state.text;
    }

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
        formDataCreate.append('description', $element.find('[name="description"]').val());
        formDataCreate.append('status', $element.find('[name="status"]').val());
        formDataCreate.append('icon', $element.find('[name="icon"]').val());

        axios.post('/admin/service', formDataCreate, {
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
                .html('Simpan');
        });
    };
</script>
@endpush
