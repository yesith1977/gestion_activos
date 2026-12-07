<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolesController extends Controller
{
    public function index()
    {
        $roleModel = config('permission.models.role');
        $roles = $roleModel::orderBy('name')->get();

        return view(
            'roles.index',
            compact('roles')
        );
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $roleModel = config('permission.models.role');
        $roleModel::create([
            'name' => $request->name
        ]);

        return redirect('/roles');
    }
}