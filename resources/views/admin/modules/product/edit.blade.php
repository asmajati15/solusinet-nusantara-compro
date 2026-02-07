@extends('admin.layouts.mainapp')

@section('title', 'Edit Produk')

@section('content')
<!-- end page title -->
<div class="row d-flex justify-content-center my-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <form action="{{ route('admin.product.update') }}" method="POST" enctype="multipart/form-data" onsubmit="doSubmit(this, event)">
                            @csrf
                            <input name="id" type="hidden" value="{{ $data['id'] }}">
                            <div class="mb-3">
                                <label for="input-name" class="form-label"><strong>Nama Produk</strong><span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="name" id="input-name" value="{{ $data['name'] }}" placeholder="Nama Produk">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="input-price" class="form-label"><strong>Harga</strong><span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="price" id="input-price" value="{{ $data['price'] }}" placeholder="Contoh: Rp 30.000 / Bulan">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="input-badge" class="form-label"><strong>Badge</strong></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="badge" id="input-badge" value="{{ $data['badge'] }}" placeholder="Contoh: Best Seller">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Fitur</strong><span class="text-danger">*</span></label>
                                <div id="features-container">
                                    @php
                                        $features = is_string($data['features']) ? json_decode($data['features'], true) : $data['features'];
                                        if(!is_array($features)) $features = [];
                                    @endphp
                                    
                                    @forelse($features as $feature)
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="features[]" value="{{ $feature }}" placeholder="Fitur">
                                        <button type="button" class="btn btn-danger" onclick="removeFeature(this)"><i class="fa fa-trash"></i></button>
                                    </div>
                                    @empty
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="features[]" placeholder="Fitur">
                                        <button type="button" class="btn btn-danger" onclick="removeFeature(this)"><i class="fa fa-trash"></i></button>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" class="btn btn-sm btn-info" onclick="addFeature()"><i class="fa fa-plus"></i> Tambah Fitur</button>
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

        // Pre-select icon
        var savedIcon = "{{ $data['icon'] }}";
        if (savedIcon) {
            $('.select2').val(savedIcon).trigger('change');
        }
    });

    function formatIcon (state) {
        if (!state.id) {
            return state.text;
        }
        return '<i class="' + state.id + ' select2-result-icon"></i> ' + state.text;
    }

    const addFeature = () => {
        const template = `
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="features[]" placeholder="Fitur">
                <button type="button" class="btn btn-danger" onclick="removeFeature(this)"><i class="fa fa-trash"></i></button>
            </div>
        `;
        $('#features-container').append(template);
    }

    const removeFeature = (btn) => {
        $(btn).closest('.input-group').remove();
    }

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
        formDataUpdate.append('name', $element.find('[name="name"]').val());
        formDataUpdate.append('price', $element.find('[name="price"]').val());
        formDataUpdate.append('badge', $element.find('[name="badge"]').val());
        formDataUpdate.append('status', $element.find('[name="status"]').val());
        formDataUpdate.append('icon', $element.find('[name="icon"]').val());

         // Features
         $element.find('[name="features[]"]').each(function() {
            if($(this).val()) {
                formDataUpdate.append('features[]', $(this).val());
            }
        });

        axios.post('/admin/product', formDataUpdate, {
            headers: {
                'Content-Type': 'application/form-data',
                'Accept': 'application/json'
            }
        })
        .then(resultJson => {
            Swal.fire('Berhasil', 'Data produk berhasil disimpan', 'success');
            if(resultJson.data.redirect){
                document.location.href = resultJson.data.redirect;
            }else{
                document.location.href = '/admin/product';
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
