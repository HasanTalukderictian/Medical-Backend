<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordUpdateRequest;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > MY PROFILE (login kora user nijer)
 * GET /api/admin/profile
 * PUT /api/admin/profile            name, email, phone, photo, remove_photo
 * PUT /api/admin/profile/password   current_password, password, password_confirmation
 */
class ProfileController extends Controller
{
    private const PHOTO_DIR = 'admin-photos';

    public function show(Request $request): JsonResponse
    {
        return response()->json(['status' => true, 'data' => $this->present($request->user())]);
    }

    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $old = $user->photo;
        $values = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => ($data['phone'] ?? '') !== '' ? $data['phone'] : null,
        ];

        if ($request->hasFile('photo')) {
            $values['photo'] = $request->file('photo')->store(self::PHOTO_DIR, 'public');
        } elseif ($request->boolean('remove_photo')) {
            $values['photo'] = null;
        }

        // forceFill: User er $fillable e phone / photo add na korleo chole
        $user->forceFill($values)->save();

        if (array_key_exists('photo', $values) && $old && $old !== $values['photo']) {
            Storage::disk('public')->delete($old);
        }

        return response()->json([
            'status' => true,
            'message' => 'Profile saved',
            'data' => $this->present($user->fresh()),
        ]);
    }

    public function password(PasswordUpdateRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->forceFill(['password' => Hash::make($request->input('password'))])->save();

        // Ei device chara onno shob jaygay logout
        $current = $user->currentAccessToken();
        if ($current && isset($current->id)) {
            $user->tokens()->where('id', '!=', $current->id)->delete();
        }

        return response()->json(['status' => true, 'message' => 'Password changed']);
    }

    private function present(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'role' => $this->roleName($user),
            'photo_url' => $user->photo ? asset('storage/'.$user->photo) : '',
            'created_at' => $user->created_at ? $user->created_at->toIso8601String() : null,
            'last_login_at' => $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at)->toIso8601String() : null,
        ];
    }

    /** role relation (name/label) ba role column (super_admin -> Super Admin) */
    private function roleName(User $user): string
    {
        $role = null;
        if (method_exists($user, 'role')) {
            $rel = $user->role()->first();
            if ($rel) {
                $role = $rel->label ?? $rel->name ?? null;
            }
        }
        if (! $role) {
            $attr = $user->getAttribute('role');
            $role = is_string($attr) ? $attr : null;
        }

        return $role ? ucwords(str_replace(['_', '-'], ' ', $role)) : '';
    }
}
