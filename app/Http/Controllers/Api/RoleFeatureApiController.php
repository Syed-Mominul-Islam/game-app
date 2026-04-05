<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoleFeature;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleFeatureApiController extends Controller
{
    // GET /api/roles-with-features
    public function rolesWithFeatures()
    {
        $roles = Role::select('id', 'name')->orderBy('name')->get();

        $features = RoleFeature::select('id', 'role_id', 'feature_name', 'status')
            ->orderBy('feature_name')
            ->get()
            ->groupBy('role_id');

        $data = $roles->map(function ($role) use ($features) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'features' => $features->get($role->id, collect())->values(),
            ];
        });

        return response()->json([
            'roles' => $data
        ]);
    }
}