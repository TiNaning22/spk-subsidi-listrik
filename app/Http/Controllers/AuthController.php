<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\PeriodeService;
use App\Mail\UserRegistrationMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    protected $periodeService;

    public function __construct(PeriodeService $periodeService)
    {
        $this->periodeService = $periodeService;
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        try {

            $periodeAktif = $this->periodeService->getPeriodeAktif();

            return view('dashboard.admin.create.tambah-user', compact('periodeAktif'));
        } catch (Exception $e) {
            Log::error('Error loading register form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman registrasi');
        }
    }

    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'role' => 'required|in:admin,surveyor',
                'is_active' => 'nullable|boolean',
            ], [
                'name.required' => 'Nama harus diisi',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'role.required' => 'Role harus dipilih',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            // Generate password otomatis
            $generatedPassword = $this->generatePassword();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($generatedPassword),
                'role' => $request->role,
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            // Kirim email dengan password
            Mail::to($user->email)->queue(new UserRegistrationMail($user, $generatedPassword));

            // Create token for API
            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Registrasi berhasil. Password telah dikirim ke email.',
                    'data' => [
                        'user' => $user,
                        'token' => $token,
                    ]
                ], 201);
            }

            return redirect()
                ->route('admin.user')
                ->with('success', 'Registrasi berhasil! Password telah dikirim ke email ' . $user->email);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Registration error: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registrasi gagal',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Registrasi gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Generate random password
     */
    private function generatePassword($length = 12)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%^&*';
        
        $allChars = $uppercase . $lowercase . $numbers . $special;
        
        // Pastikan password memiliki minimal 1 dari setiap karakter
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];
        
        // Tambahkan karakter random untuk sisa panjang
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        // Acak urutan karakter
        return str_shuffle($password);
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        try {
            return view('auth.login');
        } catch (Exception $e) {
            Log::error('Error loading login form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman login');
        }
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ], [
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'password.required' => 'Password harus diisi',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $credentials = $request->only('email', 'password');
            $remember = $request->boolean('remember');

            // Cek apakah user ada
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Email tidak ditemukan'
                    ], 401);
                }

                return back()
                    ->with('error', 'Email tidak ditemukan')
                    ->withInput();
            }

            // Cek apakah user aktif
            if (!$user->is_active) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akun Anda tidak aktif. Silakan hubungi administrator.'
                    ], 401);
                }

                return back()
                    ->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.')
                    ->withInput();
            }

            if (!Auth::attempt($credentials, $remember)) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Password salah'
                    ], 401);
                }

                return back()
                    ->with('error', 'Password salah')
                    ->withInput();
            }

            $user = Auth::user();
            
            // Regenerate session to prevent session fixation
            $request->session()->regenerate();

            if ($request->wantsJson()) {
                $token = $user->createToken('auth_token')->plainTextToken;
                
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil',
                    'data' => [
                        'user' => $user,
                        'token' => $token,
                    ]
                ]);
            }

            // Redirect based on role
            $redirectRoute = $user->role === 'admin' ? 'admin.dashboard' : 'surveyor.dashboard';

            return redirect()
                ->intended(route($redirectRoute))
                ->with('success', 'Selamat datang, ' . $user->name);

        } catch (Exception $e) {
            Log::error('Login error: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Login gagal',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Login gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get user profile
     */
    public function profile(Request $request)
    {
        try {
            $user = Auth::user();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $user
                ]);
            }

            return view('profile.show', compact('user'));

        } catch (Exception $e) {
            Log::error('Error retrieving profile: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil profil',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengambil profil');
        }
    }

    /**
     * Show edit profile form
     */
    public function editProfile()
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            $user = Auth::user();
            return view('auth.edit-profile', compact('user', 'periodeAktif'));
        } catch (Exception $e) {
            Log::error('Error loading edit profile form: ' . $e->getMessage());
            return back()->with('error', 'Gagal memuat halaman edit profil');
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:8|confirmed',
                'current_password' => 'required_with:password',
            ], [
                'name.required' => 'Nama harus diisi',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
                'current_password.required_with' => 'Password saat ini harus diisi',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Verify current password if changing password
            if ($request->filled('password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    if ($request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Password saat ini salah'
                        ], 401);
                    }

                    return back()
                        ->with('error', 'Password saat ini salah')
                        ->withInput();
                }
            }

            DB::beginTransaction();

            if ($request->has('name')) {
                $user->name = $request->name;
            }

            if ($request->has('email') && $request->email !== $user->email) {
                $user->email = $request->email;
                $user->email_verified_at = null;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profil berhasil diperbarui',
                    'data' => $user
                ]);
            }

            return back()->with('success', 'Profil berhasil diperbarui');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error updating profile: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui profil',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        try {
            if ($request->wantsJson()) {
                // For API logout
                $request->user()->currentAccessToken()->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Logout berhasil'
                ]);
            }

            // For web logout
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('success', 'Anda telah logout');

        } catch (Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Logout gagal',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Logout gagal');
        }
    }

    /**
     * Delete user account
     */
    public function deleteAccount(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'password' => 'required',
            ], [
                'password.required' => 'Password harus diisi untuk konfirmasi',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $user = Auth::user();

            if (!Hash::check($request->password, $user->password)) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Password salah'
                    ], 401);
                }

                return back()->with('error', 'Password salah');
            }

            DB::beginTransaction();

            // Delete all tokens
            $user->tokens()->delete();
            
            // Delete user
            $user->delete();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Akun berhasil dihapus'
                ]);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('success', 'Akun Anda telah dihapus');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error deleting account: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus akun',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal menghapus akun');
        }
    }

    /**
     * Display all users (Admin only)
     */
    public function index(Request $request)
    {
        try {
            $periodeAktif = $this->periodeService->getPeriodeAktif();

            // Check authorization
            $user = Auth::user();
            if ($user->role !== 'admin') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized. Hanya admin yang dapat mengakses.'
                    ], 403);
                }

                abort(403, 'Unauthorized. Hanya admin yang dapat mengakses.');
            }

            $users = User::when($request->role, function ($query, $role) {
                    return $query->where('role', $role);
                })
                ->when($request->search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                })
                ->when($request->has('is_active'), function ($query) use ($request) {
                    return $query->where('is_active', $request->boolean('is_active'));
                })
                ->orderBy('created_at', 'desc')
                ->paginate($request->input('per_page', 15));

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data user berhasil diambil',
                    'data' => $users,
                    'meta' => [
                        'current_page' => $users->currentPage(),
                        'total' => $users->total(),
                        'per_page' => $users->perPage(),
                        'last_page' => $users->lastPage(),
                    ]
                ]);
            }

            return view('dashboard.admin.user', compact('users', 'periodeAktif'));

        } catch (Exception $e) {
            Log::error('Error retrieving users: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data pengguna',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengambil data pengguna');
        }
    }

    /**
     * Show single user (Admin only)
     */
    public function show(Request $request, $id)
    {
        try {
            $user = Auth::user();
            if ($user->role !== 'admin') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 403);
                }

                abort(403, 'Unauthorized');
            }

            $user = User::findOrFail($id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data user berhasil diambil',
                    'data' => $user
                ]);
            }

            return view('admin.users.show', compact('user'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('User not found: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Pengguna tidak ditemukan');

        } catch (Exception $e) {
            Log::error('Error retrieving user: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data pengguna',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengambil data pengguna');
        }
    }

    /**
     * Update user (Admin only)
     */
    public function update(Request $request, $id)
    {
        try {
            $authUser = Auth::user();
            if ($authUser->role !== 'admin') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 403);
                }

                abort(403, 'Unauthorized');
            }

            $user = User::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
                'password' => 'nullable|string|min:8',
                'role' => 'sometimes|required|in:admin,surveyor',
                'is_active' => 'sometimes|boolean',
            ], [
                'name.required' => 'Nama harus diisi',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.min' => 'Password minimal 8 karakter',
                'role.required' => 'Role harus dipilih',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors()
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            if ($request->has('name')) {
                $user->name = $request->name;
            }

            if ($request->has('email') && $request->email !== $user->email) {
                $user->email = $request->email;
                $user->email_verified_at = null;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->has('role')) {
                $user->role = $request->role;
            }

            if ($request->has('is_active')) {
                $user->is_active = $request->boolean('is_active');
            }

            $user->save();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil diperbarui',
                    'data' => $user
                ]);
            }

            return back()->with('success', 'Pengguna berhasil diperbarui');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('User not found for update: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Pengguna tidak ditemukan');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error updating user: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui pengguna',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Gagal memperbarui pengguna')
                ->withInput();
        }
    }

    /**
     * Delete user (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        try {
            $authUser = Auth::user();
            if ($authUser->role !== 'admin') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 403);
                }

                abort(403, 'Unauthorized');
            }

            $user = User::findOrFail($id);

            // Prevent deleting own account
            if ($user->id === $authUser->id) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat menghapus akun Anda sendiri'
                    ], 403);
                }

                return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri');
            }

            DB::beginTransaction();

            // Delete all tokens
            $user->tokens()->delete();
            
            // Delete user
            $user->delete();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil dihapus'
                ]);
            }

            return back()->with('success', 'Pengguna berhasil dihapus');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('User not found for delete: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Pengguna tidak ditemukan');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error deleting user: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus pengguna',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal menghapus pengguna');
        }
    }

    /**
     * Toggle user status (Admin only)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $authUser = Auth::user();
            if ($authUser->role !== 'admin') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 403);
                }

                abort(403, 'Unauthorized');
            }

            $user = User::findOrFail($id);

            // Prevent deactivating own account
            if ($user->id === $authUser->id) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat menonaktifkan akun Anda sendiri'
                    ], 403);
                }

                return back()->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri');
            }

            $user->is_active = !$user->is_active;
            $user->save();

            $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "User berhasil {$status}",
                    'data' => $user
                ]);
            }

            return back()->with('success', "User berhasil {$status}");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('User not found for toggle status: ' . $id);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan'
                ], 404);
            }

            return back()->with('error', 'Pengguna tidak ditemukan');

        } catch (Exception $e) {
            Log::error('Error toggling user status: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengubah status pengguna',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengubah status pengguna');
        }
    }
}