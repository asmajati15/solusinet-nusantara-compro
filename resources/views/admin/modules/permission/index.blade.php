@extends('admin.layouts.mainapp')

@section('title', 'Permission')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <form onsubmit="doSearch(event)" class="row gx-3 gy-2 align-items-center mb-3">
                        <div class="col-sm-2">
                            <input type="text" name="keyword" class="form-control" id="specificSizeInputName"
                                placeholder="Cari Data Permission ..." autocomplete="off">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button>
                            <a href="#" onclick="showCreateModal(event)" class="btn btn-danger"><i class="fas fa-plus"></i>
                                Buat Permission Baru</a>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0" id="table">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Permission</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                        <div class="col-md-12 bg-light pt-2 pb-2 d-flex justify-content-between">
                            <div class="col-8">
                                <nav aria-label="Page navigation example" id="pagination-container">

                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.modules.permission.create')

@endsection

@push('scripts')
<script>
    const modalElement = document.querySelector('#modal');
        const modalBootstrap = new bootstrap.Modal(modalElement);
        const $modalElement = $(modalElement);

        /**
         * Show Create Modal
         */
        const showCreateModal = (event) => {
            event.preventDefault();

            $modalElement.find('.modal-title').html('Tambah Permission Baru');
            $modalElement.find('[name="id"]').val('');
            $modalElement.find('[name="_method"]').val('POST');
            $modalElement.find('[name="name"]').val('');

            modalBootstrap.show();
        };

        /**
         * Create OR Update
         */
        const createOrUpdate = (form, event) => {
            event.preventDefault();
            $form = $(form);

            $form.find('[type="submit"]')
                .addClass('disabled')
                .attr('disabled', 'disabled')
                .html('Sedang Mengirim Data');

            axios({
                url: $form.attr('action'),
                method: $form.attr('method'),
                data: $form.serialize()
            })
            .then(responseJson => {
                // Show Success Information
                Swal.fire('Berhasil', 'Data Permission Berhasil Ditambahkan', 'success');
                // Close Modal
                modalBootstrap.hide();
                // Refresh Tables
                table.loadDataTables();
            })
            .catch(errorResponse => {
                handleErrorRequest(errorResponse);
            })
            .then(() => {
                $form.find('[type="submit"]')
                    .removeClass('disabled')
                    .removeAttr('disabled')
                    .html('Simpan');
            });
        };

        /**
         * Edit Row
         */
        const editRow = (element, event) => {
            event.preventDefault();

            let json = JSON.parse(element.getAttribute('data-json'));

            $modalElement.find('.modal-title').html('Edit Permission');
            $modalElement.find('[name="id"]').val(json.id);
            $modalElement.find('[name="_method"]').val('PUT');
            $modalElement.find('[name="name"]').val(json.name);

            modalBootstrap.show();
        };

        /**
         * Delete Row
         */
        const deleteRow = (element, event) => {
            event.preventDefault();
            showDeleteConfirmation()
                .then(result => {
                    if (result.status) {
                        showLoadingSwal();
                        axios({
                            url: `/admin/permission`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: element.getAttribute('data-id')
                            }
                        })
                        .then(resultJson => {
                            Swal.close();
                            Swal.fire('Success', 'Data Permission Berhasil Dihapus', 'success');
                            table.loadDataTables();
                        })
                        .catch(errorResponse => {
                            Swal.close();
                            handleErrorRequest(errorResponse);
                        });
                    }
                })
        };

        /**
         * Do Search
         */
        const doSearch = (event) => {
            event.preventDefault();
            table.loadDataTables();
        };

        /**
         * Table
         */
        const table = {
            baseURL: `{{ route('admin.permission.tables') }}`,
            element: $('#table'),
            setLoadingState() {
                this.element.find('tbody').html(`
                    <tr class="text-warning">
                        <td colspan="${this.element.find('thead th').length}">
                            <i class="fa fa-fw fa-circle-notch fa-spin"></i> Mohon tunggu, sedang memuat data ...
                        </td>
                    </tr>
                `);
            },
            render(resultJson) {
                let htmlRows = ``;
                resultJson.forEach(row => {
                    let htmlRow = $(`
                        <tr>
                            <td><input type="checkbox" value="${row.id}" name="id[]" /></td>
                            <td class="text-xs font-weight-bolder td-name"></td>
                            <td class="text-xs text-center">
                                <a href="#" onclick="editRow(this, event)" data-json='${DOMPurify.sanitize(JSON.stringify(row))}' class="btn btn-sm btn-success">
                                    <i class="fa fa-fw fa-edit"></i>
                                </a>
                                <a href="#" data-id="${row.id}" onclick="deleteRow(this, event)" class="btn btn-sm btn-danger ${ row.total > 0 ? 'disabled' : '' }">
                                    <i class="fa fa-fw fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    `);

                    htmlRow.find('.td-name').text(row.name);
                    htmlRow.find('.td-total').html(`<span class="badge bg-danger">${row.total}</span>`);

                    htmlRows += '<tr>' + htmlRow.html() + '</tr>';
                });

                this.element.find('tbody').html(htmlRows);
            },
            loadDataTables() {
                this.setLoadingState();
                axios({
                    url: this.baseURL,
                    method: 'GET',
                    params: {
                        keyword: $('input[name="keyword"]').val(),
                    }
                })
                .then(resultJson => {
                    this.render(resultJson.data.data);
                    renderPagination(resultJson.data.links, $('#pagination-container'), this);
                })
                .catch(errorResponse => {
                    handleErrorRequest(errorResponse);
                });
            }
        };

        table.loadDataTables();

</script>
@endpush
