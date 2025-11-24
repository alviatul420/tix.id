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
     */
    public function index()
    {
        //model::all()-> mengambil semua data di model
        $user = User::whereIn('role',['admin', 'staff'])->get();
        //compact()-> mengirim data ke blade, nama compact sama dengan nama variable
        return view('admin.user.index', compact('user'));
    }

    public function datatables()
    {
        $users = User::query();
        // DataTable::of($users) -> mengambil data dari query model movie, keseluruhan field
        // addColumn -> menambahkan column yg bukan bagian dari field users, biasanya digunakan untuk button atau field yg nilainya akan diolah/manipulasi
        // addIndexColumn -> mengambil index data, mulai dari 1
        return DataTables::of ($users)
        ->addIndexColumn()
        ->addColumn('name',function ($user) {
            return '<th>' . $user ['name'] . '</th>';
        })
        ->addColumn('email', function ($user) {
            return '<th>'. $user ['email'] . '</th>';
        })
        ->addColumn('role', function ($user) {
            if ($user->role== 'admin') {
                return  '<spann class="badge badge-primary">Admin</spann>';
            } elseif  ($user->role == 'staff' ) {
                return '<spann class="badge badge-success">Staff</spann>';
            }
        })
        ->addColumn('action', function ($user) {
            $btnEdit = '<a href="'. route('admin.users.edit', $user->id).'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = ' <form action="'.route('admin.users.delete',$user->id).'" method="POST">
                        '. @csrf_field() . method_field('DELETE').'
                        <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['name', 'email', 'role','action'])
        ->make(true);
        // rawColumns -> mendaftarkan column yang baru dibuat pada addColumn
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',    //ntuk mevlidasi datanya
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ],[
            'first_name.required'=> 'First name wajib diisi',   //biar sesui
            'first_name.min'=> 'First name minimal 3 karakter',
            'last_name.required'=> 'Last name wajib diisi',
            'last_name.min'=> ' Last name minimal 3 karakter',
            'email.required'=> 'email  wajib diisi',
            'email.email'=> 'email tidak valid',
            'password.required'=> 'password wajib diisi',
            'password.min'=> 'password minimal 8 karakter',
        ]);

           $createData= User::create([
            'name' => $request->first_name . '' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if($createData){
            return redirect()->Route('login')->with('success', 'Berhasil membuat akun', 'Silahkan login');
        }else{
             return redirect()->Route('signup')->with('failed', 'Gagal memproses data', 'Silahkan coba lagi');
        }

    }
    // request $request mengambil, memvalidasi, dan memanipulasi semua data dari HHTP yang masuk
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function storeStaff(Request $request)
     {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ],[
            'name.required'=> 'Last name wajib diisi',
            'name.min'=> ' Last name minimal 3 karakter',
            'email.required'=> 'email  wajib diisi',
            'email.email'=> 'email tidak valid',
            'password.required'=> 'password wajib diisi',
            'password.min'=> 'password minimal 8 karakter',
        ]);

           $createData= User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        if($createData){
            return redirect()->Route('admin.users.index')->with('success', 'Berhasil membuat akun', 'Berhasil');
        }else{
             return redirect()->Route('admin.users.create')->with('failed', 'Gagal memproses data', 'Silahkan coba lagi');
        }

    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //edit($id) => $id dari {id} di route edit
        // Cinema::find fungsinya untuk mencari data di table cinemas berdasarkan id
        $user = User::find($id);
        // dd($cinema->toArray());
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
   {
        //Request $request, $id) :Reques $requet (ambil data form), $id ambil parameter placeholder {id} dari route
         $request->validate([
            'name' => 'required',
            'email' => 'required',
        ],[
            'name.required' => 'Nama lengkap harus diisi',
            'email.required'=> 'Email harus diisi',
        ]);
        //where('id, $id) -> sebelum diupdate wajib cari datanya. untuk mencarinya salah satunya denngan where
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData){
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data!');
        }else{
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data!');
    }

    public function authentication(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ],[
            'email.required' => 'Email harus diisi',

            'password.required' => 'Password harus diisi',
        ]);
        //data yg akan digunakan ntuk verifikasi//
        $data = $request->only(['email', 'password']);
        //Auth::attempt() -> mencocokan data (email-pw / username=pw)
     if (Auth::attempt($data)) {
            if(Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('loginSuccess', 'Selamat datang Admin!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('loginSuccess', 'Selamat datang Petugas!');
            }else {
                return redirect()->route('home')->with('loginSuccess', 'Selamat datang!');
            }
        } else {
            return redirect()->back()->with('loginError', 'Email atau password salah, silahkan coba lagi!');
        }
    }
    public function logout()
    {
        //logout()->menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda telah logout! silahkan login kembali untuk akses lengkap');
    }
      public function trash()
    {
        //onlyTrashed() -> filter data yang sudah dihapus, delete_at BUKAN NULL
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }
         public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        // restore()-> mengemballikan data yang dudah dihapus (menghapus nilai tnggal paa delete_at)
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengmbalikan data!');
    }
           public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        //forceDelete()-> menghapus data secara oermanen, data hilang bahkan dari daatabesnya
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function export()
    {
        $fileName = 'data-petugas.xlsx';
        return Excel::download(new UserExport, $fileName);
    }
}
