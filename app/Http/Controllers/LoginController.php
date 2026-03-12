<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::check()) return $this->redirectAfterLogin();

        return view('auth.login.login-index');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $script = '
            <script>
                Swal.fire({
                    icon: "success",
                    text: "Anda berhasil login",
                    showConfirmButton: false,
                    timer: 2000,
                    width: 280,
                    onClose: function() {
                        window.location.href = "/karyawan/beranda";
                    }
                });
            </script>
        ';
            return $this->redirectAfterLogin()->with('success', 'Anda berhasil login!')->with('script', $script);

        } else {

            return redirect()->back()->with('error', 'Email atau password anda salah!');

        }
    }

    

    public function redirectAfterLogin()
    {
        if (Auth::user()->role->nama == 'Admin') {

            return redirect()->to('/admin/beranda');

        } elseif (Auth::user()->role->nama == 'Karyawan') {

            return redirect()->to('/karyawan/beranda');

        }
    }
}
