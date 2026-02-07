@extends('admin.layouts.mainapp')

@section('title', 'Data Berita')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-body">
                    <form onsubmit="doSearch(event)" class="row gx-3 gy-2 align-items-center mb-3">
                        <div class="col-sm-2">
                            <input type="text" name="keyword" class="form-control" id="specificSizeInputName" placeholder="Cari Berita ..." autocomplete="off">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary"><i class="fas fa-search text-white"></i></button>
                            <a href="{{ route('admin.news.create') }}" class="btn btn-md btn-danger"> <i class="fa fa-plus"></i> Tambah Berita</a>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0" id="table">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Gambar</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Judul</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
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
                </div><!-- end card-body -->

            </div><!-- end card -->
        </div><!-- end col -->
    </div>
</div>

</div>
<!-- end row -->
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
            baseURL: `{{ route('admin.news.tables') }}`,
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
                    let editRoute = '{{ route('admin.news.index') }}/' + row.id + '/edit'
                    let showRoute = '{{ route('admin.news.index') }}/' + row.id + '/show'

                    let actionButton = `
                                <a href="${showRoute}" class="btn btn-info font-size-15 m-1"><span class="mdi mdi-eye"></span></a>
                                <a href="${editRoute}" class="btn btn-success font-size-15 m-1"><span class="mdi mdi-pencil"></span></a>
                                <a href="#" onclick="deleteRow(this, event)" data-id="${row.id}" class="btn btn-danger font-size-15 m-1"><span class="mdi mdi-trash-can"></span></a>`
                    
                    let statusBadge = row.status == 'Y' 
                        ? '<span class="badge bg-success">Aktif</span>' 
                        : '<span class="badge bg-danger">Tidak Aktif</span>';

                    // Truncate title if too long
                    let title = row.title;
                    if(title && title.length > 50) {
                        title = title.substring(0, 50) + '...';
                    }

                    // Handle Image Display
                    let imageDisplay = '';
                    if (row.image) {
                         imageDisplay = `<img src="/storage/images/${row.image}" alt="${row.title}" class="img-thumbnail" style="max-width:80px;max-height:80px;object-fit:cover">`;
                    } else {
                         imageDisplay = `<i class="bx bx-image text-primary" style="font-size: 30px;"></i>`;
                    }

                    let htmlRow = $(`

                    <tr class="odd">
                        <td class="text-xs align-middle">${number}</td>
                        <td class="align-middle" align="center">
                            ${imageDisplay}
                        </td>
                        <td class="text-xs align-middle" style="width: 30%"><strong>${title}</strong></td>
                        <td class="text-xs align-middle">${row.category || '-'}</td>
                        <td class="text-xs align-middle">${row.date || '-'}</td>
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
                            url: `{{ route('admin.news.index') }}`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: element.getAttribute('data-id'),
                            }
                        })
                        .then(resultJson => {
                            Swal.close();
                            Swal.fire('Success', 'Data berita berhasil dihapus', 'success');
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

