<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    //create
    public function store(Request $request)
    {
        $request->validate([
            'date_permission' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'reason' => 'required'
        ]);

        // $permission = new Permission();
        // $permission->user_id = $request->user()->id;
        // $permission->date_permission = $request->date_permission;
        // $permission->reason = $request->reason;
        // $permission->is_approved = 0;
        // $permission->save();
        $permission = Permission::create([
            'user_id' => $request->user()->id,
            'date_permission' => $request->date_permission,
            'reason' => $request->reason,
            'is_approved' => 0
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->storeAs('public/permissions', $image->hashName());

            $permission->image = $image->hashName();
        }
        $permission->save();


        return response(['message' => 'Permission created successfully'], 200);
    }

    //update
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $permission->is_approved = $request->is_approved;
        $status = $request->is_approved ? 'Disetujui' : 'Ditolak';
        $permission->save();
    }
}
