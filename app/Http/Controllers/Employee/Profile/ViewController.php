<?php

namespace App\Http\Controllers\Employee\Profile;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;


class ViewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        return view('employee.profile.view-profile-index', compact([
            'user'
        ]));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request)
    // {
    //     $this->validate($request, [
    //         'name' => 'required',
    //         'email' => 'required',
    //         'jabatan' => 'required',
    //         'no_telp' => 'required',
    //         'tanggal_lahir' => 'required',
    //         'jenis_kelamin' => 'required',
    //         'alamat' => 'required',         
    //     ]);

    //     User::find(Auth::user()->id)->update([
    //         'user_id'    => Auth::user()->id,
    //         'name'     => $request->name,
    //         'email' => $request->email,
    //         'jabatan'   => $request->jabatan,
    //         'jabatan'       => $request->jabatan,
    //         'no_telp' => $request->no_telp,
    //         'tanggal_lahir' =>$request->tanggal_lahir,
    //         'jenis_kelamin' => $request->jenis_kelamin,
    //         'alamat' => $request->alamat,
    //     ]);

    //     Alert::success('Data Updated', 'Your data has been successfully updated.')->autoclose(3000);
    //     return redirect()->to('/karyawan/informasi')->with('success', 'Profil berhasil diedit');
    // }
public function update(Request $request)
{
    $this->validate($request, [
        'name' => 'required',
        'email' => 'required',
        'jabatan' => 'required',
        'no_telp' => 'required',
        'tanggal_lahir' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',         
    ]);

    User::find(Auth::user()->id)->update([
        'user_id'    => Auth::user()->id,
        'name'     => $request->name,
        'email' => $request->email,
        'jabatan'   => $request->jabatan,
        'jabatan'       => $request->jabatan,
        'no_telp' => $request->no_telp,
        'tanggal_lahir' =>$request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat' => $request->alamat,
    ]);

    $script = '
    <script>
        Swal.fire({
            icon: "warning",
            title: "Data Updated",
            text: "Your data has been successfully updated.",
            timer: 2000,
           
            onClose: function() {
                document.getElementById("editForm").submit();
            }
        });
    </script>
    ';

    return redirect()->to('/karyawan/informasi')->with('success', 'Profil berhasil diedit')->with('script', $script);
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
