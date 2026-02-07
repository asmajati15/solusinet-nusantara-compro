<?php

namespace App\Domain\Admin\Content\Gallery;

use App\Domain\Admin\Content\Gallery\Request\EditRequest;
use App\Domain\Admin\Content\Gallery\Request\StoreRequest;
use App\Domain\Admin\Content\Gallery\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    protected $configrepo;

    public function __construct(GalleryRepositoryEloquent $configrepo)
    {
        $this->configrepo = $configrepo;
    }

    public function index()
    {
        return view('admin.modules.gallery.index');
    }

    public function tables(Request $request)
    {
        $requestData['keyword'] = $request->keyword;

        return $this->configrepo->getCmsTable($requestData);
    }

    /**
     * Create
     */
    public function create()
    {
        return view('admin.modules.gallery.create');
    }

    /**
     * Show
     */
    public function show($id)
    {
        $data = $this->configrepo->findDetail($id);

        if(!$data){
            abort(404);
        }

        return view('admin.modules.gallery.show', [
            'data' => $data,
        ]);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Store Gallery');
        $requestData = $request->validated();

        // Handle file upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('images', $imageName, 'public');
            $requestData['image'] = $imageName;
        }

        $store = $this->configrepo->create($requestData);

        return ['status' => 'success'];
    }

    /**
     * Edit
     */
    public function edit(EditRequest $request)
    {
        return view('admin.modules.gallery.edit', [
            'data' => $request->data,
        ]);
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Gallery');
        $requestData = $request->validated();

        // Get existing data
        $existingData = $this->configrepo->find($requestData['id']);

        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($existingData && $existingData->image) {
                Storage::disk('public')->delete('images/' . $existingData->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('images', $imageName, 'public');
            $requestData['image'] = $imageName;
        } else {
            // Keep existing image if no new file uploaded
            if ($existingData && $existingData->image) {
                $requestData['image'] = $existingData->image;
            }
        }

        $update = $this->configrepo->update($requestData['id'], $requestData);

        return ['status' => 'success'];
    }

    public function delete(Request $request)
    {
        createLogs('Delete Gallery');
        $data = $this->configrepo->find($request->id);

        if (is_null($data)) {
            abort(404);
        }

        // Delete image file
        if ($data->image) {
            Storage::disk('public')->delete('images/' . $data->image);
        }

        $this->configrepo->delete($request->id);

        return ['status' => 'success'];
    }
}

