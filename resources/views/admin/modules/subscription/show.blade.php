@extends('admin.layouts.mainapp')

@section('title', 'Detail Pengajuan Langganan')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Pengajuan Langganan</h5>
                    <a href="{{ route('admin.subscription.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Customer Info -->
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Informasi Pelanggan</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="35%"><strong>Nama Lengkap</strong></td>
                                    <td>{{ $data->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon</strong></td>
                                    <td>{{ $data->phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>{{ $data->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>User Account</strong></td>
                                    <td>{{ $data->user->name ?? '-' }} ({{ $data->user->email ?? '-' }})</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Package Info -->
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Paket Yang Dipilih</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="{{ $data->product->icon ?? 'bx bx-package' }}" style="font-size: 24px;"></i>
                                </div>
                                <div class="ms-3">
                                    <h5 class="mb-0">{{ $data->product->name ?? '-' }}</h5>
                                    <span class="text-primary font-weight-bold">{{ $data->product->price ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Status: </strong>
                                @switch($data->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                        @break
                                    @case('approved')
                                        <span class="badge bg-info">Approved</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-success">Completed</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $data->status }}</span>
                                @endswitch
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Address Info -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Alamat Pemasangan</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="35%"><strong>Alamat</strong></td>
                                    <td>{{ $data->address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kota</strong></td>
                                    <td>{{ $data->city }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kecamatan</strong></td>
                                    <td>{{ $data->district }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kode Pos</strong></td>
                                    <td>{{ $data->postal_code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Koordinat</strong></td>
                                    <td>{{ $data->latitude }}, {{ $data->longitude }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Lokasi di Peta</h6>
                            <iframe 
                                src="https://maps.google.com/maps?q={{ $data->latitude }},{{ $data->longitude }}&z=15&output=embed"
                                width="100%" 
                                height="250" 
                                frameborder="0" 
                                style="border:0; border-radius: 8px;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <a href="https://www.google.com/maps?q={{ $data->latitude }},{{ $data->longitude }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                                <i class="bx bx-map"></i> Buka di Google Maps
                            </a>
                        </div>
                    </div>

                    @if($data->notes)
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Catatan Tambahan</h6>
                            <p>{{ $data->notes }}</p>
                        </div>
                    </div>
                    @endif

                    <hr>

                    <!-- Update Status -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Update Status</h6>
                            <form id="updateStatusForm">
                                @csrf
                                <input type="hidden" name="id" value="{{ $data->id }}">
                                <div class="input-group">
                                    <select name="status" class="form-control" required>
                                        <option value="pending" {{ $data->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $data->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ $data->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ $data->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Update
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-secondary text-xs font-weight-bolder mb-3">Tanggal Pengajuan</h6>
                            <p>{{ $data->created_at->format('d F Y, H:i') }} WIB</p>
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

    // Update status form
    document.getElementById('updateStatusForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        axios({
            url: '{{ route('admin.subscription.update') }}',
            method: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                id: formData.get('id'),
                status: formData.get('status')
            }
        })
        .then(response => {
            Swal.fire('Success', 'Status berhasil diperbarui', 'success').then(() => {
                window.location.reload();
            });
        })
        .catch(error => {
            handleErrorRequest(error);
        });
    });
</script>
@endpush
