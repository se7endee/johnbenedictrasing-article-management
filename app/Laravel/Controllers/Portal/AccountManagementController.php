<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Admin;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\AdminAccountRequest;

class AccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Account Management';
    }



    public function index()
    {

        $this->data['records'] = Admin::paginate(10);
        return view('portal.account-management.index', $this->data);
    }


    public function create(PageRequest $request)
    {
        return view('portal.account-management.create', $this->data);
    }

    public function store(AdminAccountRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin();
            $admin->username = strtoupper($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = bcrypt($request->input('password'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account successfully created!');
            return redirect()->route('portal.account_management.show', $admin);
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }


    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::find($id);

        return view('portal.account-management.show', $this->data);
    }


    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::find($id);

        return view('portal.account-management.edit', $this->data);
    }

    public function update(AdminAccountRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $admin = Admin::find($id);
            $admin->username = strtoupper($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = bcrypt($request->input('password'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account successfully created!');
            return redirect()->route('portal.account_management.show', $admin);
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
