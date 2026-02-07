@extends('admin.layouts.mainapp')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
  <div class="row mt-1">
    <div class="col">
      <div class="mb-4">
        <h2>Selamat Datang kembali <span class="text-danger">{{ Auth::guard('admin')->user()->name }}</span></h2>
        <hr>
      </div>
      <div class="mb-2">
        <h5 class="text-warning">Statistik Pengunjung</h5>
      </div>
      <div class="row">
        <div class="col-4 mb-xl-0 mb-4">
          <div class="card bg-warning text-white">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-12">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold"><strong>Hari Ini</strong></p>
                    <h3 class="font-weight-bolder text-white" id="count_today"></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-4 mb-xl-0 mb-4">
          <div class="card bg-info text-white">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-12">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold"><strong>Bulan Ini</strong></p>
                    <h3 class="font-weight-bolder text-white" id="count_month"></h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-4 mb-xl-0 mb-4">
          <div class="card bg-danger text-white">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-12">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold"><strong>Total</strong></p>
                    <h3 class="font-weight-bolder text-white" id="count_total"></h3>
                  </div>
                </div>
              </div>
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
  $('#count_today').html('42');
  $('#count_month').html('1023');
  $('#count_total').html('4567');
</script>
@endpush
