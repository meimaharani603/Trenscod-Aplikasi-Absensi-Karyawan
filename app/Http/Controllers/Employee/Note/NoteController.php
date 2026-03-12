<?php

namespace App\Http\Controllers\Employee\Note;


use App\Models\Note;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // $permits = Note::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
        $notes = Note::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
        
        return view('employee.home.home-index', compact('notes'));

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
        $this->validate($request, [
            'judulc' => 'required',
            'deskripsic' => 'required',
            'tanggalc' => 'required',
            'jamc' => 'required',
        ]);

        Note::create([
            'user_id'    => Auth::user()->id,
            'judulc'     => $request->judulc,
            'deskripsic' => $request->deskripsic,
            'tanggalc'   => $request->tanggalc,
            'jamc'       => $request->jamc,
        ]);

        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Catatan berhasil ditambahkan",
                showConfirmButton: false,
                timer: 80000,
                width: 296,
                onClose: function() {
                    window.location.href = "/karyawan/beranda";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/beranda')->with('success', 'Catatan berhasil ditambahkan')->with('script', $script);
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
    public function update(Request $request, $id)
    {
        //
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
