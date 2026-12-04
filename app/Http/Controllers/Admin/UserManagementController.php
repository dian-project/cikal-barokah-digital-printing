<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\UserController as ApiUserController;
use App\Http\Controllers\Api\AdminController as ApiAdminController;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    // =========================
    // CRUD USER
    // =========================

    public function index()
    {
        return view('admin.users.index');
    }

    public function data()
    {
        return app(ApiUserController::class)->index();
    }

    public function store(Request $request)
    {
        return app(ApiUserController::class)->store($request);
    }

    public function update(Request $request, $id)
    {
        return app(ApiUserController::class)->update($request, $id);
    }

    public function destroy($id)
    {
        return app(ApiUserController::class)->destroy($id);
    }

    // =========================
    // CRUD ADMIN
    // =========================

    public function adminData()
    {
        return app(ApiAdminController::class)->index();
    }

    public function adminStore(Request $request)
    {
        return app(ApiAdminController::class)->store($request);
    }

    public function adminUpdate(Request $request, $id)
    {
        return app(ApiAdminController::class)->update($request, $id);
    }

    public function adminDestroy($id)
    {
        return app(ApiAdminController::class)->destroy($id);
    }
}
