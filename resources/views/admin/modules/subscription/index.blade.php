@extends('admin.layouts.mainapp')

@section('title', 'Data Pengajuan Langganan')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <form onsubmit="doSearch(event)" class="row gx-3 gy-2 align-items-center mb-3">
                        <div class="col-sm-2">
                            <input type="text" name="keyword" class="form-control" placeholder="Cari nama/telepon/email..." autocomplete="off">
                        </div>
                        <div class="col-sm-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary"><i class="fas fa-search text-white"></i></button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table align-items-center mb-0" id="table">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pelanggan</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Paket</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kota</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 bg-light pt-2 pb-2 d-flex justify-content-between" style="width : 100%; ">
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
@endsection

@push('scripts')
    <script>
        const doSearch = (event) => {
            event.preventDefault();
            table.loadDataTables();
        };

        const table = {
            baseURL: `{{ route('admin.subscription.tables') }}`,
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
                let number = 1;

                resultJson.forEach(row => {
                    let showRoute = '{{ route('admin.subscription.index') }}/' + row.id + '/show';

                    let statusBadge = '';
                    switch(row.status) {
                        case 'pending':
                            statusBadge = '<span class="badge bg-warning text-dark">Pending</span>';
                            break;
                        case 'approved':
                            statusBadge = '<span class="badge bg-info">Approved</span>';
                            break;
                        case 'rejected':
                            statusBadge = '<span class="badge bg-danger">Rejected</span>';
                            break;
                        case 'completed':
                            statusBadge = '<span class="badge bg-success">Completed</span>';
                            break;
                        default:
                            statusBadge = `<span class="badge bg-secondary">${row.status}</span>`;
                    }

                    let createdAt = new Date(row.created_at).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });

                    let actionButton = `
                        <a href="${showRoute}" class="btn btn-info btn-sm m-1"><span class="mdi mdi-eye"></span></a>
                        <a href="#" onclick="deleteRow(this, event)" data-id="${row.id}" class="btn btn-danger btn-sm m-1"><span class="mdi mdi-trash-can"></span></a>
                    `;

                    let htmlRow = $(`
                    <tr class="odd">
                        <td class="text-xs align-middle">${number}</td>
                        <td class="text-xs align-middle">${createdAt}</td>
                        <td class="text-xs align-middle">
                            <strong>${row.name}</strong><br>
                            <small class="text-muted">${row.phone}</small>
                        </td>
                        <td class="text-xs align-middle">${row.product?.name || '-'}</td>
                        <td class="text-xs align-middle">${row.city}</td>
                        <td class="text-xs align-middle" align="center">${statusBadge}</td>
                        <td class="text-xs align-middle" align="center">
                            ${actionButton}
                        </td>
                    </tr>
                    `);

                    htmlRows += '<tr>' + htmlRow.html() + '</tr>';
                    number++;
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
                            status: $('select[name="status"]').val(),
                        }
                    })
                    .then(resultJson => {
                        this.render(resultJson?.data?.data);
                        renderPagination(resultJson?.data?.links, $('#pagination-container'), this);

                    })
                    .catch(errorResponse => {
                        handleErrorRequest(errorResponse);
                    });
            }
        };

        table.loadDataTables();

        const deleteRow = (element, event) => {
            event.preventDefault();
            showDeleteConfirmation()
                .then(result => {
                    if (result.status) {
                        showLoadingSwal();
                        axios({
                            url: `{{ route('admin.subscription.index') }}`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: element.getAttribute('data-id'),
                            }
                        })
                        .then(resultJson => {
                            Swal.close();
                            Swal.fire('Success', 'Data pengajuan berhasil dihapus', 'success');
                            table.loadDataTables();
                        })
                        .catch(errorResponse => {
                            Swal.close();
                            handleErrorRequest(errorResponse);
                        });
                    }
                })
        };
    </script>
@endpush
