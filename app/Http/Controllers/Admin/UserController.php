<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Tampilkan semua user
     */
    public function index()
    {
        $users = User::latest()->get();

        foreach ($users as $user) {

            $user->relasi_info = '-';

            // Petugas
            if ($user->role === 'user') {

                $relasi = DB::table('sekretariat_petugas')
                    ->join('users as sekretariat', 'sekretariat.id', '=', 'sekretariat_petugas.sekretariat_id')
                    ->where('petugas_id', $user->id)
                    ->select('sekretariat.name')
                    ->first();

                $user->relasi_info = $relasi
                    ? 'Sekretariat: ' . $relasi->name
                    : '-';
            }

            // Auditor
            if ($user->role === 'auditor') {

                $relasi = DB::table('auditor_sekretariat')
                    ->join('users as sekretariat', 'sekretariat.id', '=', 'auditor_sekretariat.sekretariat_id')
                    ->where('auditor_id', $user->id)
                    ->select('sekretariat.name')
                    ->first();

                $user->relasi_info = $relasi
                    ? 'Audit: ' . $relasi->name
                    : '-';
            }

            // Sekretariat
            if ($user->role === 'sekretaris') {

                $petugas = DB::table('sekretariat_petugas')
                    ->join('users', 'users.id', '=', 'sekretariat_petugas.petugas_id')
                    ->where('sekretariat_id', $user->id)
                    ->pluck('users.name')
                    ->toArray();

                $auditor = DB::table('auditor_sekretariat')
                    ->join('users', 'users.id', '=', 'auditor_sekretariat.auditor_id')
                    ->where('sekretariat_id', $user->id)
                    ->pluck('users.name')
                    ->toArray();

                $user->relasi_info =
                    'Petugas: ' . (count($petugas) ? implode(', ', $petugas) : '-') .
                    ' | Auditor: ' . (count($auditor) ? implode(', ', $auditor) : '-');
            }
        }

        return view('admin.users.index', compact('users'));
    }

    /**
     * Form create user
     */
    public function create()
    {
        $sekretariatList = User::where('role', 'sekretaris')
            ->orderBy('name')
            ->get();

        return view('admin.users.create', compact('sekretariatList'));
    }

    /**
     * Simpan user
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'        => 'required|unique:users,username',
            'name'            => 'required',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6',
            'role'            => 'required|in:sekretaris,user,auditor',
            'sekretariat_id'  => 'required_if:role,user,auditor|nullable|exists:users,id',
            'job_title'       => 'nullable',
            'departemen'      => 'nullable',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $avatarPath = null;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')
                ->store('avatars', 'public');
        }

        $user = User::create([
            'username'   => $request->username,
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'job_title'  => $request->job_title,
            'departemen' => $request->departemen,
            'role'       => $request->role,
            'avatar'     => $avatarPath,
        ]);

        // Relasi Petugas
        if ($request->role === 'user') {

            DB::table('sekretariat_petugas')->insert([
                'sekretariat_id' => $request->sekretariat_id,
                'petugas_id'     => $user->id,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        // Relasi Auditor
        if ($request->role === 'auditor') {

            DB::table('auditor_sekretariat')->insert([
                'auditor_id'     => $user->id,
                'sekretariat_id' => $request->sekretariat_id,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', ucfirst($request->role) . ' berhasil dibuat');
    }

    /**
     * Form edit user
     */
    public function edit(int $id)
    {
        $user = User::findOrFail($id);

        $sekretariatList = User::where('role', 'sekretaris')
            ->orderBy('name')
            ->get();

        $currentSekretariatId = null;

        if ($user->role === 'user') {

            $relasi = DB::table('sekretariat_petugas')
                ->where('petugas_id', $user->id)
                ->first();

            $currentSekretariatId = $relasi?->sekretariat_id;
        }

        if ($user->role === 'auditor') {

            $relasi = DB::table('auditor_sekretariat')
                ->where('auditor_id', $user->id)
                ->first();

            $currentSekretariatId = $relasi?->sekretariat_id;
        }

        return view(
            'admin.users.edit',
            compact(
                'user',
                'sekretariatList',
                'currentSekretariatId'
            )
        );
    }

    /**
     * Update user
     */
    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username'        => 'required|unique:users,username,' . $id,
            'name'            => 'required',
            'email'           => 'required|email|unique:users,email,' . $id,
            'password'        => 'nullable|min:6',
            'role'            => 'required|in:sekretaris,user,auditor',
            'sekretariat_id'  => 'required_if:role,user,auditor|nullable|exists:users,id',
            'job_title'       => 'nullable',
            'departemen'      => 'nullable',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload avatar baru
        if ($request->hasFile('avatar')) {

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')
                ->store('avatars', 'public');
        }

        $user->username   = $request->username;
        $user->name       = $request->name;
        $user->email      = $request->email;
        $user->job_title  = $request->job_title;
        $user->departemen = $request->departemen;
        $user->role       = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | Bersihkan relasi lama
        |--------------------------------------------------------------------------
        */
        DB::table('sekretariat_petugas')
            ->where('petugas_id', $user->id)
            ->delete();

        DB::table('auditor_sekretariat')
            ->where('auditor_id', $user->id)
            ->delete();

        /*
        |--------------------------------------------------------------------------
        | Simpan relasi baru
        |--------------------------------------------------------------------------
        */
        if ($request->role === 'user') {

            DB::table('sekretariat_petugas')->insert([
                'sekretariat_id' => $request->sekretariat_id,
                'petugas_id'     => $user->id,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        if ($request->role === 'auditor') {

            DB::table('auditor_sekretariat')->insert([
                'auditor_id'     => $user->id,
                'sekretariat_id' => $request->sekretariat_id,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', 'User berhasil diupdate');
    }

    /**
     * Hapus user
     */
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        if ($user->role === 'user') {

            DB::table('sekretariat_petugas')
                ->where('petugas_id', $id)
                ->delete();
        }

        if ($user->role === 'auditor') {

            DB::table('auditor_sekretariat')
                ->where('auditor_id', $id)
                ->delete();
        }

        if ($user->role === 'sekretaris') {

            DB::table('sekretariat_petugas')
                ->where('sekretariat_id', $id)
                ->delete();

            DB::table('auditor_sekretariat')
                ->where('sekretariat_id', $id)
                ->delete();
        }

        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User berhasil dihapus');
    }
}
