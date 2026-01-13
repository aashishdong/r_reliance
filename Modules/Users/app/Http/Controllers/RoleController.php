<?php

namespace Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Role::select(['id', 'name', 'guard_name', 'created_at']);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    $editUrl = route('users.roles.edit', $row->id);
                    $deleteUrl = route('users.roles.destroy', $row->id);
                    $btn = '<a href="' . $editUrl . '" class="btn btn-sm btn-light-primary me-2">Edit</a>';
                    if (!in_array($row->name, ['admin', 'employee', 'super-admin'])) {
                         $btn .= '<button type="button" class="btn btn-sm btn-light-danger delete-btn" data-url="' . $deleteUrl . '">Delete</button>';
                    }
                    return $btn;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        return view('users::roles.index');
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function($data) {
            $parts = explode(' ', $data->name);
            return count($parts) > 1 ? $parts[1] : 'Other'; // Group by Module (2nd word)
        });
        
        return view('users::roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|max:255',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create(['name' => $request->name]);
        
        if($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('users.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function($data) {
             $parts = explode(' ', $data->name);
             return count($parts) > 1 ? $parts[1] : 'Other';
        });
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('users::roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        if (!in_array($role->name, ['admin', 'employee', 'super-admin'])) {
             $role->update(['name' => $request->name]);
        }
        
        if($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('users.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['admin', 'employee', 'super-admin'])) {
             return response()->json(['message' => 'System roles cannot be deleted.'], 403);
        }
        
        $role->delete();
        return response()->json(['message' => 'Role deleted successfully.']);
    }
}
