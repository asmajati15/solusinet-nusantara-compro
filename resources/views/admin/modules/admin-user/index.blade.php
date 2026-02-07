@extends('admin.layouts.mainapp')

@section('title', 'Data Pengguna')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <form onsubmit="doSearch(event)" class="row gx-3 gy-2 align-items-center mb-3">
                        <div class="col-sm-2">
                            <input type="text" name="keyword" class="form-control" id="specificSizeInputName"
                                placeholder="Cari Data Pengguna ..." autocomplete="off">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary"><i class="fas fa-search text-white"></i></button>
                            <a href="#" onclick="showCreateModal(event)" class="btn btn-danger"><i
                                    class="fas fa-plus"></i>
                                Buat Pengguna Baru</a>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0" id="table">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Username</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Role</th>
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

    @include('admin.modules.admin-user.create')

    @include('admin.modules.admin-user.change-password')

@endsection

@push('scripts')
    <script>
        const modalElement = document.querySelector('#modal');
        const modalBootstrap = new bootstrap.Modal(modalElement);
        const $modalElement = $(modalElement);

        var modalChangePassword = new bootstrap.Modal(document.getElementById('change-password'));
        var $modalChangePassword = $(modalChangePassword._element);

        /**
         * Change Password
         */
        const changePassword = (element, event) => {
            event.preventDefault();
            let userId = element.getAttribute('data-id');
            $modalChangePassword.find('input[name="id"]').val(userId)
                .promise()
                .done(() => {
                    modalChangePassword.show();
                });
        };

        /**
         * Do Change Password
         */
        const doChangePassword = (element, event) => {
            event.preventDefault();
            element = $(element);
            element.find('button[type="submit"]')
                .addClass('disabled')
                .attr('disabled', 'disabled')
                .html(`<i class="fa fw-fw fa-circle-notch fa-spin"></i> Sedang mengirim data`);

            axios({
                    url: element.attr('action'),
                    method: 'POST',
                    data: element.serialize()
                })
                .then(resultJson => {
                    Swal.fire('Berhasil', 'Password Akun berhasil di reset', 'success');

                    element.find('input[name="id"]').val('');
                    element.find('input[name="password"]').val('');
                    element.find('input[name="password_confirmation"]').val('');

                    element.find('button[type="submit"]')
                        .removeClass('disabled')
                        .removeAttr('disabled')
                        .html(`Simpan`);

                    modalChangePassword.hide();
                })
                .catch(errorResponse => {
                    element.find('button[type="submit"]')
                        .removeClass('disabled')
                        .removeAttr('disabled')
                        .html(`Simpan`);

                    handleErrorRequest(errorResponse);
                })
        }

        /**
         * Show Create Modal
         */
        const showCreateModal = (event) => {
            event.preventDefault();

            $modalElement.find('.modal-title').html('Tambah Pengguna Baru');
            $modalElement.find('[name="id"]').val('');
            $modalElement.find('[name="_method"]').val('POST');
            $modalElement.find('[name="name"]').val('');
            $modalElement.find('[name="email"]').val('');
            $modalElement.find('[name="username"]').val('');
            $modalElement.find('[name="role_id"]').val('');
            $modalElement.find('[name="password"]').val('');
            $modalElement.find('[name="password_confirmation"]').val('');

            $modalElement.find('#input-password')
                .addClass('d-block')
                .removeClass('d-none');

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
                    Swal.fire('Berhasil', 'Data Pengguna Berhasil Ditambahkan', 'success');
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

            $modalElement.find('.modal-title').html('Edit Pengguna');
            $modalElement.find('[name="id"]').val(json.id);
            $modalElement.find('[name="_method"]').val('PUT');
            $modalElement.find('[name="name"]').val(json.name);
            $modalElement.find('[name="email"]').val(json.email);
            $modalElement.find('[name="username"]').val(json.username);

            if (json.roles.length > 0) {
                $modalElement.find('[name="role_id"]').val(json.roles[0].id);
            } else {
                $modalElement.find('[name="role_id"]').val('');
            }

            $modalElement.find('#input-password')
                .addClass('d-none')
                .removeClass('d-block');

            modalBootstrap.show();

            checkDynamicField()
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
                                url: `/admin/admin-user`,
                                method: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    id: element.getAttribute('data-id')
                                }
                            })
                            .then(resultJson => {
                                Swal.close();
                                Swal.fire('Success', 'Data Pengguna Berhasil Dihapus', 'success');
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
            baseURL: `{{ route('admin.admin-user.tables') }}`,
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
                const roleName = row.roles.length > 0 ? row.roles[0].name : '';
                let badgeClass = '';

                switch (roleName) {
                    case "Super Admin":
                        badgeClass = 'badge bg-warning';
                        break;
                    default:
                        badgeClass = 'badge bg-secondary'; // Set a default value if roleName doesn't match any case
                }

                let htmlRow = $(`
                    <tr>
                        <td><input type="checkbox" value="${row.id}" name="id[]" /></td>
                        <td class="text-xs">${row.name}</td>
                        <td class="text-xs">${row.username}</td>
                        <td class="text-xs">${row.email}</td>
                        <td class="text-xs text-center">
                            <span class="${badgeClass}">${roleName}</span> <!-- Display the role name with the appropriate badge class -->
                        </td>
                        <td class="text-center">
                            <a href="#" onclick="editRow(this, event)" data-json='${DOMPurify.sanitize(JSON.stringify(row))}' class="btn btn-sm btn-success">
                                <i class="fa fa-fw fa-edit"></i>
                            </a>
                            <a href="#" data-id="${row.id}" onclick="deleteRow(this, event)" class="btn btn-sm btn-danger">
                                <i class="fa fa-fw fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                `);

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
