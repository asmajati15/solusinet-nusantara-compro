<?php

namespace App\Domain\Admin\Content\Subscription;

use App\Domain\Admin\Content\Subscription\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubscriptionRequestController extends Controller
{
    protected $configrepo;

    public function __construct(SubscriptionRequestRepositoryEloquent $configrepo)
    {
        $this->configrepo = $configrepo;
    }

    public function index()
    {
        return view('admin.modules.subscription.index');
    }

    public function tables(Request $request)
    {
        $requestData = [
            'keyword' => $request->keyword,
            'status'  => $request->status,
        ];

        return $this->configrepo->getCmsTable($requestData);
    }

    /**
     * Show subscription request detail
     */
    public function show($id)
    {
        $data = $this->configrepo->findDetail($id);

        if (!$data) {
            abort(404);
        }

        return view('admin.modules.subscription.show', [
            'data' => $data,
        ]);
    }

    /**
     * Update subscription request status
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Subscription Request Status');
        $requestData = $request->validated();

        $updateData = [
            'status' => $requestData['status'],
        ];

        if ($requestData['status'] === 'completed') {
            $updateData['active_at'] = now();
        }

        $update = $this->configrepo->update($requestData['id'], $updateData);

        return ['status' => 'success'];
    }

    public function delete(Request $request)
    {
        createLogs('Delete Subscription Request');
        $data = $this->configrepo->find($request->id);

        if (is_null($data)) {
            abort(404);
        }

        $this->configrepo->delete($request->id);

        return ['status' => 'success'];
    }
}
