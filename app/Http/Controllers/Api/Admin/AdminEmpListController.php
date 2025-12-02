<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminEmpListController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $perPage  = (int) $request->input('per_page', 10);
        $page     = (int) $request->input('page', 1);

        // Main query (Join users + hero_banners)
        $query = DB::table('users')
            ->where('role', 'user')
            ->leftJoin('hero_banners', 'hero_banners.user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.phone',
                'users.role',
                'hero_banners.emp_id',
                'hero_banners.subheading',
                'hero_banners.banner_image',
                'users.created_at'
            );

        // Search Logic
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.first_name', 'like', "%{$search}%")
                  ->orWhere('users.last_name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('users.phone', 'like', "%{$search}%")
                  ->orWhere('hero_banners.emp_id', 'like', "%{$search}%")
                  ->orWhere('hero_banners.subheading', 'like', "%{$search}%");
            });
        }

        $query->orderBy('users.created_at', 'desc');

        $data = $query->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'Employee list fetched successfully.',
            'employees' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'per_page'     => $data->perPage(),
                'total'        => $data->total(),
                'last_page'    => $data->lastPage(),
            ],
        ]);
    }

}
