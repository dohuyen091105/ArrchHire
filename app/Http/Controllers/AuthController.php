<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
// Thực hiện đăng nhập người dùng và chuyển hướng đến trang dashboard tương ứng với vai trò của người dùng.
    public function login(Request $request): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào từ yêu cầu đăng nhập, bao gồm email và mật khẩu.
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
    // Tạo mảng thông tin đăng nhập từ dữ liệu đã xác thực, bao gồm email, mật khẩu và trạng thái tài khoản.
        $email = strtolower(trim($validated['email']));
        $user = User::query()->where('email', $email)->where('status', 'active')->first();

        if ($user && ! $this->hasConfiguredPasswordHash($user->password)) {
            Log::warning('Login rejected because the stored password hash is invalid or uses a different algorithm.', [
                'user_id' => $user->id,
            ]);

            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng. Vui lòng liên hệ quản trị viên để đặt lại mật khẩu nếu lỗi tiếp diễn.'])
                ->onlyInput('email');
        }

        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
            'status' => 'active',
        ];
// Thử đăng nhập người dùng với thông tin đăng nhập đã tạo, nếu không thành công thì trả về thông báo lỗi.
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->dashboardPath(Auth::user()->role));
    }

    private function hasConfiguredPasswordHash(string $passwordHash): bool
    {
        $algorithm = Hash::info($passwordHash)['algoName'] ?? 'unknown';
        $expectedAlgorithm = match (config('hashing.driver', 'bcrypt')) {
            'bcrypt' => 'bcrypt',
            'argon' => 'argon2i',
            'argon2id' => 'argon2id',
            default => 'unknown',
        };

        return $algorithm === $expectedAlgorithm;
    }

// Thực hiện đăng ký người dùng mới và chuyển hướng đến trang dashboard tương ứng với vai trò của người dùng.
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['candidate', 'employer'])],
            'fullName' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => trim($validated['fullName']),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->dashboardPath($user->role));
    }
// Thực hiện đăng xuất người dùng và chuyển hướng đến trang đăng nhập
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/views/auth/login.php');
    }
// Thực hiện phân quyền theo vai trò của người dùng và chuyển hướng đến trang dashboard tương ứng.
    private function dashboardPath(string $role): string
    {
        return match ($role) {
            'admin' => '/views/admin/dashboard.php',
            'employer' => '/views/employer/dashboard.php',
            default => '/views/candidate/dashboard.php',
        };
    }
}
