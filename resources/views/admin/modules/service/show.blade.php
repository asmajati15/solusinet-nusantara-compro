@extends('admin.layouts.mainapp')

@section('title', 'Lihat Rekrutmen')

@section('content')
<!-- end page title -->
<div class="row d-flex justify-content-center my-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Judul</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="title" value="{{ $data['title'] }}" placeholder="Judul" disabled>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Konten</strong></label>
                            <div class="input-group">
                                <textarea name="content" class="form-control" disabled>{!! strip_tags($data['content']) !!}</textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="example-text-input" class="form-label"><strong>Gambar</strong></label>
                                <div class="input-group">
                                    @if (isset($data['picture']))
                                    <input name="picture" type="file" class="dropify" data-height="200" disabled="disabled" data-max-file-size="4M" data-allowed-file-extensions="png jpg jpeg webp" data-default-file="{{ URL::asset('/storage/images/'.$data['picture']) }}"/>
                                    <img class="img-thumbnail" src="{{ URL::asset('/storage/images/'.$data['picture']) }}" alt="" style="width: 50%;">
                                    <a href="{{ URL::asset('/storage/images/'.$data['picture']) }}" target="_blank">{{ $data['file'] }}</a>
                                    @else
                                    <input name="picture" type="file" class="dropify" data-height="200" disabled="disabled" data-max-file-size="4M" data-allowed-file-extensions="png jpg jpeg webp"/>
                                    @endif
                                </div>
                            </div>
                            <div class="col-6">
                                <label for="example-text-input" class="form-label"><strong>File</strong></label>
                                <div class="input-group">
                                    @if (isset($data['file']))
                                    <input name="file" type="file" class="dropify" data-height="200" disabled="disabled" data-max-file-size="6M" data-allowed-file-extensions="pdf doc docx ppt pptx xls xlsx" data-default-file="{{ URL::asset('/storage/documents/'.$data['file']) }}"/>
                                    <a href="{{ URL::asset('/storage/documents/'.$data['file']) }}" target="_blank">{{ $data['file'] }}</a>
                                    @else
                                    <input name="file" type="file" class="dropify" data-height="200" disabled="disabled" data-max-file-size="6M" data-allowed-file-extensions="pdf doc docx ppt pptx xls xlsx"/>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label"><strong>Deskripsi Gambar</strong></label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="picture_description" value="{{ $data['picture_description'] }}" placeholder="Deskripsi Gambar" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection

@push('stylesheet')
    <style>
        p.dropify-infos-message{
            font-size: 14px;
        }
    </style>
@endpush

@push('scripts')
<script>
    $('.dropify').dropify();
</script>
@endpush

@push('scripts')
<!-- ckeditor -->
<script src="{{ asset('assets-admin') }}/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>
{{-- Update Data --}}
<script>
    var CKEditor = null;

    const ckEditor = ClassicEditor.create(document.querySelector("#ckeditor-classic"), {
        ckfinder: {
            uploadUrl: "{{ route('admin.images.store.texteditor') . '?_token=' . csrf_token() }}",
        }
    }).then(function(e) {
        CKEditor = e;
        e.ui.view.editable.element.style.height = "200px"
    }).catch(function(e) {
        console.error(e)
    });
</script>
@endpush
