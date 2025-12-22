<?php

namespace App\Services;

use Exception;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegistrationMail;

class AuthService
{
    /**
     * Register a new user with auto-generated password
     *
     * @param array $data
     * @return array
     * @throws Exception
     */
    public function register(array $data): array
    {
        DB::beginTransaction();

        try {
            // Generate password otomatis
            $generatedPassword = $this->generatePassword();

            // Create user
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($generatedPassword),
                'role' => $data['role'],
                'is_active' => $data['is_active'] ?? false,
            ]);

            // Send email with password
            Mail::to($user->email)->queue(new UserRegistrationMail($user, $generatedPassword));

            // Create token for API
            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return [
                'user' => $user,
                'token' => $token,
                'password' => $generatedPassword
            ];

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Authenticate user and create token
     *
     * @param array $credentials
     * @param bool $createToken
     * @return array
     * @throws Exception
     */
    public function login(array $credentials, bool $createToken = false): array
    {
        // Check if user exists
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            throw new Exception('Email tidak ditemukan');
        }

        // Check if user is active
        if (!$user->is_active) {
            throw new Exception('Akun Anda tidak aktif. Silakan hubungi administrator.');
        }

        // Verify password
        if (!Hash::check($credentials['password'], $user->password)) {
            throw new Exception('Password salah');
        }

        $result = ['user' => $user];

        // Create token if needed (for API)
        if ($createToken) {
            $result['token'] = $user->createToken('auth_token')->plainTextToken;
        }

        return $result;
    }

    /**
     * Update user profile
     *
     * @param User $user
     * @param array $data
     * @return User
     * @throws Exception
     */
    public function updateProfile(User $user, array $data): User
    {
        DB::beginTransaction();

        try {
            // Verify current password if changing password
            if (isset($data['password']) && !empty($data['password'])) {
                if (!isset($data['current_password']) || !Hash::check($data['current_password'], $user->password)) {
                    throw new Exception('Password saat ini salah');
                }
                $user->password = Hash::make($data['password']);
            }

            // Update name if provided
            if (isset($data['name'])) {
                $user->name = $data['name'];
            }

            // Update email if provided and different
            if (isset($data['email']) && $data['email'] !== $user->email) {
                $user->email = $data['email'];
                $user->email_verified_at = null;
            }

            $user->save();

            DB::commit();

            return $user->fresh();

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update user by admin
     *
     * @param User $user
     * @param array $data
     * @return User
     * @throws Exception
     */
    public function updateUser(User $user, array $data): User
    {
        DB::beginTransaction();

        try {
            if (isset($data['name'])) {
                $user->name = $data['name'];
            }

            if (isset($data['email']) && $data['email'] !== $user->email) {
                $user->email = $data['email'];
                $user->email_verified_at = null;
            }

            if (isset($data['password']) && !empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            if (isset($data['role'])) {
                $user->role = $data['role'];
            }

            if (isset($data['is_active'])) {
                $user->is_active = $data['is_active'];
            }

            $user->save();

            DB::commit();

            return $user->fresh();

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete user account
     *
     * @param User $user
     * @param string $password
     * @return bool
     * @throws Exception
     */
    public function deleteAccount(User $user, string $password): bool
    {
        if (!Hash::check($password, $user->password)) {
            throw new Exception('Password salah');
        }

        DB::beginTransaction();

        try {
            // Delete all tokens
            $user->tokens()->delete();
            
            // Delete user
            $user->delete();

            DB::commit();

            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete user by admin
     *
     * @param User $user
     * @param User $authUser
     * @return bool
     * @throws Exception
     */
    public function deleteUser(User $user, User $authUser): bool
    {
        // Prevent deleting own account
        if ($user->id === $authUser->id) {
            throw new Exception('Tidak dapat menghapus akun Anda sendiri');
        }

        DB::beginTransaction();

        try {
            // Delete all tokens
            $user->tokens()->delete();
            
            // Delete user
            $user->delete();

            DB::commit();

            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Toggle user active status
     *
     * @param User $user
     * @param User $authUser
     * @return User
     * @throws Exception
     */
    public function toggleStatus(User $user, User $authUser): User
    {
        // Prevent deactivating own account
        if ($user->id === $authUser->id) {
            throw new Exception('Tidak dapat menonaktifkan akun Anda sendiri');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return $user->fresh();
    }

    /**
     * Logout user (delete current access token)
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool
    {
        $user->currentAccessToken()->delete();
        return true;
    }

    /**
     * Get paginated users with filters
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getUsers(array $filters = [], int $perPage = 15)
    {
        $query = User::query();

        // Filter by role
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Search by name or email
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by active status
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Generate random password
     *
     * @param int $length
     * @return string
     */
    private function generatePassword(int $length = 12): string
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%^&*';
        
        $allChars = $uppercase . $lowercase . $numbers . $special;
        
        // Ensure password has at least 1 of each character type
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];
        
        // Add random characters for remaining length
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the characters
        return str_shuffle($password);
    }
}