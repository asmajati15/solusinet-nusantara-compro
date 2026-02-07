<div class="modal-header">
    <h5 class="modal-title"></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
{{-- <div class="modal-body">
    <div class="form-group">
        <label for="name">Nama Role <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Masukan nama role">
    </div>
</div> --}}

<div class="modal-body">
    <div class="form-group">
        <label for="name">Permission <span class="text-danger">*</span></label>
        <div class="row container">
            <table class="table" style="width: 45%; border: 1px solid; margin-right: 10%; font-size : 10px;">
                <thead>
                    <tr style="height: 20px;">
                        <th colspan="2" style="text-align: center;">--></th>
                    </tr>
                </thead>
                <tbody style="display: block;
                                height: 300px;
                                
                                overflow-y: auto;">
                    @foreach ($all_perm as $item)
                    <tr>
                        <td style="width: 100%;">{{ $item['name'] }}</td>
                        <td>
                            <button type="button" onclick="AddPermissiontoRoles({{ $role->id }}, '{{ $item['name'] }}')"
                                class="btn btn-sm btn-info">Add</button>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            <table class="table" style="width: 45%; border: 1px solid; font-size : 10px;">
                <thead>
                    <tr style="height: 20px;">
                        <th colspan="2" style="text-align: center;">
                            <-- </th>
                    </tr>
                </thead>
                <tbody style=" display: block;
                                height: 300px;
                                overflow: auto;">
                    @foreach ($role_perm as $item)
                    <tr>
                        <td style="width: 100%;">{{ $item['name'] }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info"
                                onclick="RemovePermissiontoRoles({{ $role->id }}, '{{ $item['name'] }}')">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
{{-- <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-danger">Simpan</button>
</div> --}}
{{-- </div>
</div>
</div>
</div> --}}