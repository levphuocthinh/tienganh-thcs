<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $teachers = User::where('role', 'teacher')->latest()->get();
        $studentCount = User::where('role', 'student')->count();

        return view('admin.dashboard', compact('teachers', 'studentCount'));
    }

    public function storeTeacher(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'max:60'],
            'can_manage_students' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => strtolower(trim($data['username'])),
            'password' => Hash::make($data['password']),
            'plain_password' => $data['password'],
            'role' => 'teacher',
            'can_manage_students' => $request->boolean('can_manage_students'),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Đã tạo tài khoản giáo viên ' . $data['name'] . '.');
    }

    public function updateTeacherPermission(Request $request, User $teacher)
    {
        if (!$teacher->isTeacher()) {
            abort(404);
        }

        $teacher->update([
            'can_manage_students' => $request->boolean('can_manage_students'),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Đã cập nhật phân quyền cho giáo viên ' . $teacher->name . '.');
    }

    public function destroyTeacher(User $teacher)
    {
        if (!$teacher->isTeacher()) {
            abort(404);
        }

        $teacher->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Đã xóa tài khoản giáo viên.');
    }
}
