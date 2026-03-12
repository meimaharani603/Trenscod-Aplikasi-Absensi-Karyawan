<?php

namespace App\Http\Controllers\Employee\Profile;

use App\Models\Note;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class NotesHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     $notes = Note::where('user_id', Auth::user()->id)->where('status', 'selesai')->orderBy('created_at','desc')->get();
    //     $auth = Auth::user();
    //     $all_notes = Note::where('user_id', $auth->id)->get();


    //     return view('employee.profile.noteshistory-index', compact([
    //         'notes',
    //         'all_notes'
    //     ]));    

    // }

    
    public function index(Request $request)
    {
        $auth = Auth::user();
    
        // Get the search query from the request
        $search = $request->input('search');
    
        // Query the notes based on the search query
        $notesQuery = Note::where('user_id', $auth->id)
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc');
    
        if ($search) {
            $notesQuery->where(function ($query) use ($search) {
                $query->where('judulc', 'like', "%$search%")
                    ->orWhere('deskripsic', 'like', "%$search%");
            });
        }
    
        // Get the filtered notes
        $notes = $notesQuery->get();
    
        $all_notes = Note::where('user_id', $auth->id)->get();
    
        return view('employee.profile.noteshistory-index', compact('notes', 'all_notes', 'search'));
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
    public function update(Request $request)
    {
        $this->validate($request, [
            'judulc' => 'required',
            'deskripsic' => 'required',
            'tanggalc' => 'required',
            'jamc' => 'required',
        ]);

        Note::find($request->id)->update([
            'user_id'    => Auth::user()->id,
            'judulc'     => $request->judulc,
            'deskripsic' => $request->deskripsic,
            'tanggalc'   => $request->tanggalc,
            'jamc'       => $request->jamc,
        ]);

        return redirect()->to('/karyawan/riwayat-catatan')->with('success', 'Data updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Note::find($id)->delete();

        return redirect()->to('/karyawan/riwayat-catatan');
    }
}
