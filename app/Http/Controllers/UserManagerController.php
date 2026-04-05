<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LeadActivity;
use App\Models\LeadLog;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use DB;

class UserManagerController extends Controller
{
    /**
    public function index()
    {
        $roles = Role::all();
        $users = User::where('status', 'active')->paginate(100);
        return view('admin.users.role_user', compact('roles', 'users'));
    }

    */

    public function index(Request $request)
{
    $roles = Role::all();
    
    // Start query
    $query = User::query();
    
    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('id', 'like', "%{$search}%")
              ->orWhere('phone_number', 'like', "%{$search}%")
              ->orWhere('user_name', 'like', "%{$search}%")
              ->orWhere('unique_id', 'like', "%{$search}%");
        });
    }
    
    // Status filter
    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }
    
    // Gender filter
    if ($request->filled('gender') && $request->gender !== 'all') {
        $query->where('gender', $request->gender);
    }
    
    // User type filter
    if ($request->filled('user_type') && $request->user_type !== 'all') {
        $query->where('user_type', $request->user_type);
    }
    
    // Role filter
    if ($request->filled('role') && $request->role !== 'all') {
        $query->whereHas('roles', function($q) use ($request) {
            $q->where('name', $request->role);
        });
    }
    
    // Date range filter
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    if ($request->filled('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }
    
    // Get statistics
    $totalUsers = User::count();
    $maleUsers = User::where('gender', 'Male')->count();
    $femaleUsers = User::where('gender', 'Female')->count();
    $customGenderUsers = User::where('gender', 'Custom')->count();
    $vipUsers = User::where('user_type', 'VIP')->count();
    $vvipUsers = User::where('user_type', 'VVIP')->count();
    
    // Order by latest
    $query->orderBy('created_at', 'desc');
    
    // Pagination
    $perPage = $request->per_page ?? 10;
    $users = $query->paginate($perPage);
    $users->appends($request->all());

    $activeUsers = User::where('status', 'active')->count();
    $totalCoins = User::sum('coin');
    
    return view('admin.users.role_user', compact(
        'roles', 
        'users',
        'totalUsers',
        'maleUsers',
        'femaleUsers',
        'customGenderUsers',
        'vipUsers',
        'vvipUsers',
        'activeUsers',      // Add this
        'totalCoins' 
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            // 'role' => 'required|exists:roles,id'
        ]);


        //dd($request->all());

        $role = Role::find($request->role);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'employee_no' => $request->employee_no,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($role->name);

        return redirect()->route('role_user.index')->with('success', 'User created successfully');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.role_user_edit', compact('user', 'roles'));
    }

   public function update(Request $request, $id)
{

    $request->validate([
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|email|unique:users,email,' . $id,
        'phone_number' => 'nullable|string|max:20',
        'user_name' => 'nullable|string|max:255',
        'gender' => 'nullable|in:Male,Female,Custom',
        'user_type' => 'nullable|in:Normal,VIP,VVIP',
        'status' => 'nullable|in:active,inactive,deactivated,terminated,approved,pending,cancel',
        'coin' => 'nullable|integer|min:0',
        'country' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'role' => 'nullable|exists:roles,id',
        'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    $user = User::findOrFail($id);
    
    // Update basic fields
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone_number = $request->phone_number;
    $user->user_name = $request->user_name;
    $user->gender = $request->gender;
    $user->user_type = $request->user_type;
    // 🚫 Prevent Super Admin status change
    if (!$user->hasRole('Super Admin')) {
        $user->status = $request->status;
    }
    $user->coin = $request->coin ?? 0;
    $user->country = $request->country;
    $user->description = $request->description;
    
    // Handle password update
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    
    // Handle photo upload
    if ($request->hasFile('photo')) {
        // Delete old photo if exists
        if ($user->photo && file_exists(public_path($user->photo))) {
            unlink(public_path($user->photo));
        }
        
        $photo = $request->file('photo');
        $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/users'), $photoName);
        $user->photo = 'uploads/users/' . $photoName;
    }
    
    $user->save();
    
    // Sync user role
    if ($request->filled('role')) {
        $role = Role::findOrFail($request->role);
        $user->syncRoles($role->name);
    }
    
    return redirect()->route('role_user.index')->with('success', 'User updated successfully');
}
    public function destroy($id)
    {

        // Find the user
        $user = User::findOrFail($id);

        // Detach roles associated with the user
        $user->roles()->detach();


        $user->status = 'deactivated';
        // Update the user's status to 'deactivated' instead of deleting
        $user->save(); // Or any status you want

        // Redirect with a success message
        return redirect()->route('role_user.index')->with('success', 'User deleted successfully');


    }


    public function profileEdit()
    {
        return view('admin.profile.edit', ['user' => auth()->user()]);
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();

        // Validate (password fields are optional)
        $request->validate([
            'name'  => ['nullable', 'string', 'max:255'],
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            'current_password' => ['nullable', 'required_with:password'],
            'password'         => ['nullable', 'min:6', 'confirmed'],
        ]);

        // Update name (only if sent)
        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        // Update image (only if uploaded)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $timestamp = time();
            $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('admin_profile'), $filename);
            $user->photo = 'admin_profile/' . $filename;
        }

        // Update password (only if user typed new password)
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Current password is incorrect.',
                ])->withInput();
            }
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
    
    
     public function toggleStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,deactivated',
        ]);

        $user->status = $request->status;
        $user->save();

        return back()->with('success', 'User status updated successfully!');
    }
    



}
