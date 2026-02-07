@extends('admin.layouts.mainapp')

@section('content')
<div class="container-fluid py-4">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Detail Pesan</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.contact.index') }}">Data Kontak Masuk</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Informasi Pengirim</h4>

                    <div class="table-responsive">
                        <table class="table table-nowrap mb-0">
                            <tbody>
                                <tr>
                                    <th scope="row" style="width: 200px;">Nama Lengkap</th>
                                    <td>{{ $data['name'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Email</th>
                                    <td><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></td>
                                </tr>
                                <tr>
                                    <th scope="row">No. Telepon</th>
                                    <td>{{ $data['phone'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Waktu Pengiriman</th>
                                    <td>{{ \Carbon\Carbon::parse($data['created_at'])->format('d F Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Status</th>
                                    <td>
                                        @if($data['status'] == 'read')
                                            <span class="badge bg-success">Sudah Dibaca</span>
                                        @else
                                            <span class="badge bg-danger">Belum Dibaca</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Isi Pesan</h4>
                    
                    <div class="mb-3">
                        <label class="text-muted">Subjek</label>
                        <div class="font-size-16 font-weight-bold">
                            @php
                                $subjectLabels = [
                                    'info' => 'Informasi Paket',
                                    'support' => 'Support Teknis',
                                    'complaint' => 'Keluhan',
                                    'other' => 'Lainnya'
                                ];
                                $subject = $data['subject'] ?? null;
                                echo $subject ? ($subjectLabels[$subject] ?? $subject) : 'Tanpa Subjek';
                            @endphp
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">Pesan</label>
                        <div class="p-3 bg-light rounded text-break">
                            {!! nl2br(e($data['message'])) !!}
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.contact.index') }}" class="btn btn-secondary">Kembali</a>
                        <a href="mailto:{{ $data['email'] }}" class="btn btn-primary"><i class="bx bx-envelope me-1"></i> Balas Email</a>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $data['phone'])) }}" target="_blank" class="btn btn-success"><i class="bx bxl-whatsapp me-1"></i> Balas WhatsApp</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- end row -->
</div>
@endsection
