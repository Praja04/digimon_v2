<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('app.profile.index');
    }

    public function update(Request $request)
    {
        try {
            $user = User::findOrFail(auth()->id());

            $validated = Validator::make(
                $request->all(),
                [
                    'name'  => 'required|string|max:255',
                    'nik'   => [
                        'nullable',
                        'string',
                        'max:50',
                        Rule::unique('users', 'nik')->ignore($user->id),
                    ],
                    'departemen' => 'nullable|string|max:150',
                    'bagian'     => 'nullable|string|max:150',
                    'email' => [
                        'required',
                        'string',
                        'email',
                        'max:255',
                        Rule::unique('users', 'email')->ignore($user->id),
                    ],
                ],
                [
                    'nik.unique'   => 'NIK sudah digunakan akun lain.',
                    'email.unique' => 'Email sudah digunakan akun lain.',
                ],
                [
                    'name'       => 'Nama',
                    'nik'        => 'NIK',
                    'departemen' => 'Departemen',
                    'bagian'     => 'Bagian',
                    'email'      => 'Email',
                ]
            );

            if ($validated->fails()) {
                return response()->json(['errors' => $validated->errors()], 422);
            } else {
                $data = [
                    'name'       => trim((string) $request->name),
                    'nik'        => $request->filled('nik') ? trim((string) $request->nik) : null,
                    'departemen' => $request->filled('departemen') ? trim((string) $request->departemen) : null,
                    'bagian'     => $request->filled('bagian') ? trim((string) $request->bagian) : null,
                    'email'      => trim((string) $request->email),
                ];

                if ($request->boolean('clear_signature')) {
                    if ($user->signature && Storage::disk('public')->exists($user->signature)) {
                        Storage::disk('public')->delete($user->signature);
                    }
                    $data['signature'] = null;
                } elseif ($request->filled('signature_data')) {
                    $rawSig = (string) $request->input('signature_data');
                    if (preg_match('/^data:image\/(png|jpeg|jpg);base64,/', $rawSig, $matches)) {
                        $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                        $base64 = substr($rawSig, strpos($rawSig, ',') + 1);
                        $binary = base64_decode($base64, true);

                        if ($binary !== false) {
                            $filename = 'signatures/ttd_user_' . $user->id . '.' . $ext;
                            Storage::disk('public')->put($filename, $binary);
                            $data['signature'] = $filename;
                        }
                    }
                }

                $user->update($data);

                if ($request->boolean('clear_signature')) {
                    $existingSig = UserSignature::where('user_id', $user->id)->first();
                    $pathToDelete = $existingSig?->signature_path ?: $user->signature;
                    if ($pathToDelete && Storage::disk('public')->exists($pathToDelete)) {
                        Storage::disk('public')->delete($pathToDelete);
                    }
                    UserSignature::where('user_id', $user->id)->delete();
                    $user->update(['signature' => null]);
                } elseif (!empty($data['signature'])) {
                    UserSignature::updateOrCreate(
                        ['user_id' => $user->id],
                        ['signature_path' => $data['signature']]
                    );
                }

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Data profile berhasil disimpan.',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            $validated = Validator::make(
                $request->all(),
                [
                    'old_password' => 'required|string',
                    'password' => 'required|string|confirmed',
                    'password_confirmation' => 'required|string',
                ],
                [],
                [
                    'old_password' => 'Kata Sandi Lama',
                    'password' => 'Kata Sandi',
                    'password_confirmation' => 'Konfirmasi Kata Sandi',
                ]
            );

            if ($validated->fails()) {
                return response()->json(['errors' => $validated->errors()], 422);
            } else {
                $user = User::findOrFail($request->id);

                if (!password_verify($request->old_password, $user->password)) {
                    return response()->json([
                        'errors' => [
                            'old_password' => ['Kata sandi lama tidak sesuai.']
                        ]
                    ], 422);
                }

                $user->update([
                    'password' => bcrypt($request->password),
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Kata sandi berhasil diubah.',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function updateImage(Request $request)
    {
        try {
            $validated = Validator::make(
                $request->all(),
                [
                    'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
                ],
                [],
                [
                    'image' => 'Foto Profil',
                ]
            );

            if ($validated->fails()) {
                return response()->json(['errors' => $validated->errors()], 422);
            } else {
                $user = User::findOrFail($request->id);

                if ($user->image && Storage::disk('public')->exists('users/' . $user->image)) {
                    Storage::disk('public')->delete('users/' . $user->image);
                }

                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('users', $filename, 'public');

                $user->update([
                    'image' => $filename,
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Foto profil berhasil diperbarui.',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteImage(Request $request)
    {
        try {
            $user = User::findOrFail($request->id);

            if ($user->image && Storage::disk('public')->exists('users/' . $user->image)) {
                Storage::disk('public')->delete('users/' . $user->image);
            }

            $user->update([
                'image' => null,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Foto profil berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
