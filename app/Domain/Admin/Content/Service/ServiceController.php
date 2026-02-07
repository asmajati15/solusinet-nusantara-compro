<?php

namespace App\Domain\Admin\Content\Service;

use App\Domain\Admin\Content\Service\Request\EditRequest;
use App\Domain\Admin\Content\Service\Request\StoreRequest;
use App\Domain\Admin\Content\Service\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $configrepo;

    public function __construct(ServiceRepositoryEloquent $configrepo)
    {
        $this->configrepo = $configrepo;
    }

    public function index()
    {
        return view('admin.modules.service.index');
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
        return view('admin.modules.service.create');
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

        return view('admin.modules.service.show', [
            'data' => $data,
        ]);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Store Service');
        $requestData = $request->validated();

        $store = $this->configrepo->create($requestData);

        return ['status' => 'success'];
    }

    /**
     * Edit
     */
    public function edit(EditRequest $request)
    {
        return view('admin.modules.service.edit', [
            'data' => $request->data,
        ]);
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Service');
        $requestData = $request->validated();

        $update = $this->configrepo->update($requestData['id'], $requestData);

        return ['status' => 'success'];
    }

    public function delete(Request $request)
    {
        createLogs('Delete Service');
        $data = $this->configrepo->find($request->id);

        if (is_null($data)) {
            abort(404);
        }

        $this->configrepo->delete($request->id);

        return ['status' => 'success'];
    }
}
