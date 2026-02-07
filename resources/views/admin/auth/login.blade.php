@extends('admin.auth.layout')

@section('title', 'Login')

@section('content')
<div class="w-100">
    <div class="d-flex flex-column h-100">
        <div class="auth-content my-auto">
            
            @include('admin.auth.partials.logo')
    
            <div class="text-center">
                <h5 class="mb-0">Selamat Datang !</h5>
                <p class="text-muted mt-2">Silahkan login untuk melanjutkan.</p>
            </div>
            
            <form class="mt-4 pt-2" action="{{ route('admin.auth.login.process') }}"
                method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" value="{{ old('username') }}" name="username"
                        autocomplete="off"
                        class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                        id="username" placeholder="Masukan username">
                    @if ($errors->has('username'))
                        <div class="invalid-feedback">
                            {{ $errors->first('username') }}
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-start">
                        <div class="grow">
                            <label class="form-label">Password</label>
                        </div>
                    </div>
                    <div class="input-group auth-pass-inputgroup">
                        <input type="password" value="{{ old('password') }}" name="password"
                            autocomplete="off"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Masukan password" aria-label="Password"
                            aria-describedby="password-addon">
                        <button class="btn btn-light shadow-none ms-0" type="button"
                            id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                        @if ($errors->has('password'))
                            <div class="invalid-feedback">
                                {{ $errors->first('password') }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <button class="btn btn-danger w-100 waves-effect waves-light"
                        type="submit">Log In</button>
                </div>
            </form>

            @include('admin.auth.partials.footer')

        </div>
    </div>
</div>
@endsection

@push('scripts')
  <script type="text/javascript">
    @if(Session::has('message'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ Session::get('message') }}', // Mengambil pesan dari session
        });
    @endif

    @if(Session::has('info'))
        Swal.fire({
            icon: 'info',
            title: 'Berhasil!',
            text: '{{ Session::get('info') }}', // Mengambil pesan dari session
        });
    @endif

    @if(Session::has('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ Session::get('error') }}', // Mengambil pesan dari session
        });
    @endif
@endpush
