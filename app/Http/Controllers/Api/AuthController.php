<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'NIK / Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $cleanId = strtolower(trim($validated['identifier']));

        $user = User::whereRaw('LOWER(email) = ?', [$cleanId])
            ->orWhere('nik', $cleanId)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Kredensial tidak valid. Periksa NIK/Email dan kata sandi Anda.',
            ], 401);
        }

        $token = $user->createToken('sipdesa-spa')->plainTextToken;

        return response()->json([
            'user' => $user->toFrontendArray(),
            'token' => $token,
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $cleanNik = preg_replace('/\D/', '', (string) $request->input('nik'));
        $request->merge(['nik' => $cleanNik]);

        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'alamat' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
            'email.unique' => 'Email sudah terdaftar di sistem.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'role' => 'warga',
            'role_label' => 'Warga',
            'name' => trim($validated['name']),
            'initials' => $this->toInitials($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'nik' => $validated['nik'],
            'masked_nik' => $this->maskNik($validated['nik']),
            'alamat' => trim($validated['alamat']),
            'password' => $validated['password'],
        ]);

        $token = $user->createToken('sipdesa-spa')->plainTextToken;

        return response()->json([
            'user' => $user->toFrontendArray(),
            'token' => $token,
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    private function toInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY);
        if (! $parts) {
            return 'WG';
        }
        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 2));
        }
        return strtoupper($parts[0][0] . $parts[count($parts) - 1][0]);
    }

    private function maskNik(string $nik): string
    {
        if (strlen($nik) < 8) {
            return $nik;
        }
        return substr($nik, 0, 4) . ' •••• •••• ' . substr($nik, -4);
    }
}
