<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginHistory;
use App\Models\Role;
use App\Models\User;
use App\Models\WebsiteContent;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::withCount(['users', 'permissions'])->get();
        $auditLogs = AuditLog::with('user')->latest('created_at')->take(30)->get();
        $loginHistories = LoginHistory::with('user')->latest('created_at')->take(25)->get();
        $cmsContents = WebsiteContent::all();

        return view('admin.index', compact('users', 'roles', 'auditLogs', 'loginHistories', 'cmsContents'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => 'active',
            'password' => Hash::make($data['password']),
        ]);

        $user->roles()->sync([$data['role_id']]);
        AuditService::log('user.created', $user, null, ['email' => $user->email]);

        return back()->with('success', "User {$user->name} created.");
    }

    public function updateCms(Request $request, WebsiteContent $content): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
        ]);

        $content->update($data);
        AuditService::log('cms.updated', $content);

        return back()->with('success', "Website section '{$content->key}' updated.");
    }
}
