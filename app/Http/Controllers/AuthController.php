<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showStudentLogin()
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $sampleStudents = User::with('schoolClass')
            ->where('role', 'student')
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('auth.student-login', compact('sampleStudents'));
    }

    public function showTeacherLogin()
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        return view('auth.teacher-login');
    }

    public function showAdminLogin()
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        return view('auth.admin-login');
    }

    public function studentLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập do thầy/cô cấp.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $student = User::where('role', 'student')
            ->where('username', strtolower(trim($credentials['username'])))
            ->first();

        if (!$student || !Hash::check($credentials['password'], $student->password)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Sai tên đăng nhập hoặc mật khẩu! Em hãy kiểm tra lại tài khoản thầy/cô đã cấp nhé.');
        }

        Auth::login($student, true);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', 'Chào mừng em ' . $student->name . ' đã quay trở lại lớp học!');
    }

    public function staffLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'expected_role' => ['required', 'in:teacher,admin'],
        ]);

        $user = User::where('role', $credentials['expected_role'])
            ->where('username', strtolower(trim($credentials['username'])))
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            $loginRoute = $credentials['expected_role'] === 'admin' ? 'login.admin' : 'login.teacher';
            return redirect()->route($loginRoute)
                ->withInput($request->only('username'))
                ->with('error', 'Sai tên đăng nhập hoặc mật khẩu.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return $this->redirectAuthenticatedUser($user);
    }

    private function redirectAuthenticatedUser(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return $user->isTeacher()
            ? redirect()->route('teacher.dashboard')
            : redirect()->route('student.dashboard');
    }

    public function impersonateStudent(Request $request, User $student)
    {
        if (!$request->user() || !$request->user()->isTeacher() || !$student->isStudent()) {
            abort(403);
        }

        $request->session()->put('impersonator_teacher_id', $request->user()->id);
        Auth::login($student);

        return redirect()->route('student.dashboard')
            ->with('success', 'Đang xem giao diện dưới góc nhìn học sinh: ' . $student->name);
    }

    public function leaveImpersonation(Request $request)
    {
        $teacherId = $request->session()->pull('impersonator_teacher_id');
        if ($teacherId) {
            $teacher = User::where('id', $teacherId)->where('role', 'teacher')->first();
            if ($teacher) {
                Auth::login($teacher);
                return redirect()->route('teacher.dashboard', ['tab' => 'accounts'])
                    ->with('success', 'Đã quay lại trang quản trị Giáo viên.');
            }
        }
        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        $role = $request->user()?->role;
        $request->session()->forget('impersonator_teacher_id');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $loginRoute = match ($role) {
            'admin' => 'login.admin',
            'teacher' => 'login.teacher',
            default => 'login',
        };
        return redirect()->route($loginRoute)->with('success', 'Đã đăng xuất khỏi hệ thống.');
    }
}
