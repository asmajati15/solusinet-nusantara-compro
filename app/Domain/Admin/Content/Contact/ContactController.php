<?php

namespace App\Domain\Admin\Content\Contact;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $repo;

    public function __construct(ContactRepositoryEloquent $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        return view('admin.modules.contact.index');
    }

    public function tables(Request $request)
    {
        $requestData = [
            'keyword' => $request->keyword,
            'status'  => $request->status,
        ];

        return $this->repo->getCmsTable($requestData);
    }

    public function show($id)
    {
        $data = $this->repo->find($id);

        if (!$data) {
            abort(404);
        }

        // Mark as read if unread
        if ($data['status'] == 'unread') {
            $this->repo->update($id, ['status' => 'read']);
            $data['status'] = 'read';
        }

        return view('admin.modules.contact.show', compact('data'));
    }

    public function delete(Request $request)
    {
        createLogs('Delete Contact Message');
        $this->repo->delete($request->id);

        return ['status' => 'success'];
    }
}
