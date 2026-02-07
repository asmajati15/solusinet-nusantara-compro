<?php

namespace App\Domain\Admin\Content\Product;

use App\Domain\Admin\Content\Product\Request\EditRequest;
use App\Domain\Admin\Content\Product\Request\StoreRequest;
use App\Domain\Admin\Content\Product\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $configrepo;

    public function __construct(ProductRepositoryEloquent $configrepo)
    {
        $this->configrepo = $configrepo;
    }

    public function index()
    {
        return view('admin.modules.product.index');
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
        return view('admin.modules.product.create');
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

        return view('admin.modules.product.show', [
            'data' => $data,
        ]);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Store Product');
        $requestData = $request->validated();

        // Convert features array to JSON if it's an array
        if (isset($requestData['features']) && is_array($requestData['features'])) {
            $requestData['features'] = json_encode($requestData['features']);
        }

        $store = $this->configrepo->create($requestData);

        return ['status' => 'success'];
    }

    /**
     * Edit
     */
    public function edit(EditRequest $request)
    {
        return view('admin.modules.product.edit', [
            'data' => $request->data,
        ]);
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Product');
        $requestData = $request->validated();

        // Convert features array to JSON if it's an array
        if (isset($requestData['features']) && is_array($requestData['features'])) {
            $requestData['features'] = json_encode($requestData['features']);
        }

        $update = $this->configrepo->update($requestData['id'], $requestData);

        return ['status' => 'success'];
    }

    public function delete(Request $request)
    {
        createLogs('Delete Product');
        $data = $this->configrepo->find($request->id);

        if (is_null($data)) {
            abort(404);
        }

        $this->configrepo->delete($request->id);

        return ['status' => 'success'];
    }
}
