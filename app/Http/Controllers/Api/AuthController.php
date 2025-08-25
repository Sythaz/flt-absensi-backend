<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function getUser(Request $request)
    {
        $user = $request->user();

        // Cek apakah image_url ada
        if ($user->image_url) {
            $path = public_path($user->image_url);

            // Jika file tidak ada (terhapus/error), image_url diisi dengan null
            // untuk yang dikirimkan ke Flutter, namun di database tetap ada (tidak null)
            if (!file_exists($path)) {
                $user->image_url = null;
            }
        }

        return response()->json($user);
    }



    public function login(Request $request)
    {
        $loginData = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $loginData['email'])->first();

        // Check if user exists
        if (!$user) {
            // Kode 401 berarti request yang kita kirimkan tidak sah karena username atau password salah
            // Dalam hal ini, kita akan mengembalikan response dengan kode 401 dan pesan "Invalid credentials"
            return response(['message' => 'Invalid credentials'], 401);
        }

        // Check if password is correct
        if (!Hash::check($loginData['password'], $user->password)) {
            return response(['message' => 'Invalid credentials'], 401);
        }

        // Buat token untuk user yang login
        // plainTextToken berarti token tidak dienkripsi
        // Kita akan menggunakan token ini untuk autentikasi pada request berikutnya
        $token = $user->createToken('auth_token')->plainTextToken;

        // Kode 200 berarti request yang kita kirimkan berhasil dan sekarang kita akan mengembalikan
        // data user yang login dan token yang kita buat tadi
        // Data user yang dikembalikan berupa object yang berisi data user
        // Token yang dikembalikan berupa string yang akan digunakan untuk autentikasi pada request berikutnya
        return response(['user' => $user, 'token' => $token], 200);
    }

    // In the User model
    public function deleteCurrentAccessToken()
    {
        // Logic to delete the current access token
        // For example:
        // $this->currentAccessToken()->delete();
    }

    public function logout(Request $request)
    {
        // Karena kita menggunakan sanctum, kita bisa menggunakan method deleteCurrentAccessToken
        // Untuk logout kita harus menghapus token yang sedang digunakan
        // $request->user()->deleteCurrentAccessToken();
        $request->user()->tokens()->delete();

        return response(['message' => 'Logout successfully'], 200);
    }

    // update image profile & face_embedding
    public function updateProfile(Request $request)
    {
        $request->validate(
            [
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|max:255|unique:users,email,' . $request->user()->id,
                'password' => 'sometimes|string|min:8',
                'phone' => 'sometimes|string|max:15',
                'position' => 'sometimes|string|max:255',
                'department' => 'sometimes|string|max:255',
                'face_embedding' => 'sometimes|string',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg',
            ],
            [
                'email.unique' => 'Email sudah digunakan, coba pakai email lain.',
                'email.email' => 'Format email tidak valid.',
                'image.image' => 'File harus berupa gambar.',
                'image.mimes' => 'Gambar harus berformat jpeg, png, atau jpg.',
            ]
        );


        try {
            $user = $request->user();

            // Isi hanya field yang diisi dan tidak kosong
            $user->fill(array_filter(
                $request->only([
                    'name',
                    'email',
                    'phone',
                    'position',
                    'department',
                ]),
                fn($v) => $v !== null && $v !== '' // filter kosong/null
            ));

            // Hash password jika ada
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Update face_embedding hanya jika ada dan tidak kosong
            if ($request->filled('face_embedding')) {
                $user->face_embedding = $request->input('face_embedding');
            }

            // Simpan gambar jika dikirim
            if ($request->hasFile('image')) {
                // Simpan path gambar lama sebelum ditimpa
                $oldImagePath = $user->image_url ? str_replace('storage/', 'public/', $user->image_url) : null;

                $image = $request->file('image');
                $image->storeAs('public/images', $image->hashName());
                $user->image_url = "storage/images/" . $image->hashName();

                // Hapus gambar lama setelah update berhasil
                if ($oldImagePath && Storage::exists($oldImagePath)) {
                    Storage::delete($oldImagePath);
                }
            }


            $user->save();

            return response([
                'message' => 'Profile updated',
                'user' => $user,
            ], 200);
        } catch (\Exception $e) {
            // Kita akan return response dengan kode 400 jika terjadi error
            // Pesan error akan diisi dengan pesan error yang terjadi
            return response([
                'message' => 'Error updating profile',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    // Update FCM token
    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required',
        ]);

        $user = $request->user();
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response([
            'message' => 'FCM token updated',
        ], 200);
    }
}
