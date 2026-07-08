<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if ($user->foto_profil) {
            $user->foto_profil = url('storage/' . $user->foto_profil);
        }
        return response()->json([
            'success' => true,
            'data'    => $user,
        ]);
    }
    public function update(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
        ]);
        $user = $request->user();
        $user->update([
            'nama'  => $request->nama,
            'no_hp' => $request->no_hp,
        ]);
        if ($user->foto_profil) {
            $user->foto_profil = url('storage/' . $user->foto_profil);
        }
        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data'    => $user,
        ]);
    }
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $user = $request->user();
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }
        $path = $request->file('foto_profil')
            ->store('profil', 'public');
        $user->update(['foto_profil' => $path]);
        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui',
            'data'    => array_merge($user->toArray(), [
                'foto_profil' => url('storage/' . $path),
            ]),
        ]);
    }
}