<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan seluruh data pengguna (admin dan staff) dengan highlight bagian role.
     * Menggunakan Eloquent untuk mengambil semua data user dari database.
     */
    public function index()
    {
        // Mengambil semua data user dari database menggunakan Eloquent
        $users = User::all();
        // Mengirim data users ke view admin.user.index
        // Memperbaiki path view jika ada masalah namespace
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan formulir tambah data staff.
     */
    public function create()
    {
        // Mengembalikan view untuk form tambah staff
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     * Proses penambahan data staff.
     * Validasi input dan menyimpan data ke database menggunakan Eloquent.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Membuat user baru dengan role 'staff' secara otomatis tanpa input role dari form
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'Staff berhasil ditambahkan.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {

        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }


    public function update(Request $request, string $id)
    {

        $user = User::findOrFail($id);


        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Update data user, role tetap sama karena tidak ada input role
        $user->name = $request->name;
        $user->email = $request->email;
        // Jika password diisi, hash dan update
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     * Proses hapus data user.
     * Menghapus user dari database menggunakan Eloquent dengan soft delete.
     */
    public function destroy(string $id)
    {
        // Mengambil user berdasarkan ID
        $user = User::findOrFail($id);

        // Hapus user menggunakan soft delete (mengisi kolom deleted_at)
        $user->delete();

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    public function signUp(Request $request)
    {
        // (Request $request) : class untuk ambil value
        // validasi
        $request->validate([
            // name_input => tipe validasi
            // required : wajib di isi min : minimal karakter (teks)
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            // email:dns => emailnya valid, @gmail @company.co dsb
            'password' => 'required|min:8'
        ],[
            // pesan error custom
            // name_iput.validasi :pesan
            'first_name.required' => 'Nama Depan Wajib Diisi!',
            'first_name.min' => 'Nama depan wajib diisi minimal 3 huruf',
            'last_name.required' => 'Nama belakanag wajib diisi',
            'last_name.min' => 'Nama belakang wajib diisi minimal 3 huruf',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email wajib di isi dengan data yang valid',
            'password.required' => 'Password wajib di isi',
            'password.min' => 'Password wajib diisi minimal 8 huruf',
        ]);

        // create() : membuat data baru
        $createUser = User::create([
            // 'nama_cloumn
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            // Hash :  enskripsi data jadi karakter acak agar tidak bisa di liat oleh orang lain
            'password' => Hash::make($request->password),
            // pengguna tidak bisa memilih role (aksess), jd manual ditambahkan 'user'
            'role' => 'user'
        ]);

        if ($createUser) {
            // redirect() : mindahkan halaman , route(): name routing yg di tuju
            // with () : mengirimkan session
            return redirect()->route('login')->with('success', 'Silahkan login!');

        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    public function loginAuth(Request $request)
{
    $validation = $request->validate([
        'email' => 'required',
        'password' => 'required'
    ], [
        'email.required' => 'Email is required',
        'password.required' => 'Password is required'
    ]);
    $data = $request->only(['email', 'password']);

    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Login Success');
        }elseif (Auth::user()->role == 'staff') {
            return redirect()->route('staff.dashboard')->with('success', 'Login Success');
        }
        else{
            return redirect()->route('home')->with('success', 'Login Success');
        }
        return redirect()->route('home')->with('success', 'Login Success');
    } else {
        return redirect()->back()->with('error', 'Login Failed, Please Check your email and password');
    }
}
public function logout ()
{
    // Auth::logout() : Mehapus sesi login user
    Auth::logout();
    return redirect()->route('login')->with('success', 'Logout Success, Please login for full access');
}

    public function export()
    {
        return Excel::download(new UserExport, $Filename = 'Data-Pengguna.xlsx');
    }

    public function trash()
    {
        $usersTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('usersTrash'));
    }

    public function restore($id)
    {
        $userRestore = User::withTrashed()->find($id);
        $userRestore->restore();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $user = User::withTrashed()->find($id);
        $user->forceDelete();
        return redirect()->route('admin.users.trash')->with('success', 'User berhasil dihapus permanen');
    }

    public function datatables()
    {
        $users = User::query();
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role_badge', function($user){
                if ($user->role == 'admin') {
                    return '<span class="badge bg-info">Admin</span>';
                } elseif($user->role == 'staff') {
                    return '<span class="badge bg-success">Staff</span>';
                } else {
                    return '<span class="badge bg-secondary">' . $user->role . '</span>';
                }
            })
            ->addColumn('action', function($user){
                $btnEdit = '<a href="'. route('admin.users.edit', $user->id) .'" class="btn btn-warning btn-sm me-2">Edit</a>';
                $btnDelete = '<form action="'. route('admin.users.delete', $user->id) .'" method="POST" style="display:inline-block;">
                            '. csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Apakah Anda yakin ingin menghapus user ini?\');">Delete</button>
                        </form>';
                return '<div class="d-flex justify-content-center align-items-center">'. $btnEdit . ' ' . $btnDelete .'</div>';
            })
            ->rawColumns(['role_badge', 'action'])
            ->make(true);
    }
}


