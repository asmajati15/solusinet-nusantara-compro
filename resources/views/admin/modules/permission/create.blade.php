<div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.permission.store') }}" method="POST" onsubmit="createOrUpdate(this, event)">
                @csrf
                <input type="hidden" name="id">
                <input type="hidden" name="_method">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Nama Permssion <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Masukan nama permission">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
        </div>
    </div>
</div>
</div>