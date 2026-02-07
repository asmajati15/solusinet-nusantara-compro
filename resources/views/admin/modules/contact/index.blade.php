@extends('admin.layouts.mainapp')

@section('title', 'Data Kontak Masuk')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <form onsubmit="doSearch(event)" class="row gx-3 gy-2 align-items-center mb-3">
                        <div class="col-sm-2">
                            <input type="text" name="keyword" class="form-control" id="searchKeyword" placeholder="Cari Pesan ..." autocomplete="off">
                        </div>
                        <div class="col-sm-2">
                             <select class="form-select" id="filterStatus" name="status" onchange="doSearch(event)">
                                <option value="">Semua Status</option>
                                <option value="unread">Belum Dibaca</option>
                                <option value="read">Sudah Dibaca</option>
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
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Pengirim</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subjek</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data populated by JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-12 bg-light pt-2 pb-2 d-flex justify-content-between" style="width : 100%; ">
                        <div class="col-8">
                            <nav aria-label="Page navigation example" id="pagination-container">
                            </nav>
                        </div>
                    </div>
                </div><!-- end card-body -->
            </div><!-- end card -->
        </div><!-- end col -->
    </div>
</div>
@endsection

@push('stylesheets')
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        /**
         * Do Search
         */
        const doSearch = (event) => {
            event.preventDefault();
            table.loadDataTables();
        };

        const table = {
            baseURL: `{{ route('admin.contact.tables') }}`,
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

                if (resultJson.length === 0) {
                     this.element.find('tbody').html(`
                        <tr>
                            <td colspan="${this.element.find('thead th').length}" class="text-center">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    `);
                    return;
                }

                // Subject mapping
                const subjectLabels = {
                    'info': 'Informasi Paket',
                    'support': 'Support Teknis',
                    'complaint': 'Keluhan',
                    'other': 'Lainnya'
                };

                resultJson.forEach(row => {
                    let showRoute = '{{ route('admin.contact.index') }}/' + row.id + '/show'
                    
                    let actionButton = `
                                <a href="${showRoute}" class="btn btn-info font-size-15 m-1" title="Lihat Detail"><span class="mdi mdi-eye"></span></a>
                                <a href="#" onclick="deleteRow(this, event)" data-id="${row.id}" class="btn btn-danger font-size-15 m-1" title="Hapus"><span class="mdi mdi-trash-can"></span></a>`
                    
                    let statusBadge = row.status == 'unread' 
                        ? '<span class="badge bg-danger">Belum Dibaca</span>' 
                        : '<span class="badge bg-success">Sudah Dibaca</span>';

                    let subjectLabel = row.subject ? (subjectLabels[row.subject] || row.subject) : '-';

                    let createdDate = new Date(row.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });

                    let htmlRow = $(`
                    <tr class="odd">
                        <td class="text-xs align-middle text-center">${number}</td>
                        <td class="text-xs align-middle">
                            <h6 class="mb-0 text-sm">${row.name}</h6>
                            <p class="text-xs text-secondary mb-0">${row.email}</p>
                        </td>
                        <td class="text-xs align-middle">${subjectLabel}</td>
                        <td class="text-xs align-middle">${createdDate}</td>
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
                            url: `{{ route('admin.contact.delete') }}`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: element.getAttribute('data-id'),
                            }
                        })
                        .then(resultJson => {
                            Swal.close();
                            Swal.fire('Success', 'Data kontak berhasil dihapus', 'success');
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
