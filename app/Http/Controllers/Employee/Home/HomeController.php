<?php

namespace App\Http\Controllers\Employee\Home;

use App\Models\Note; 
use Illuminate\Support\Str;
// use App\Models\Permit;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Absent;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $permits = Permit::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
        $absents = Absent::where('user_id', Auth::user()->id)->where('tanggal_masuk', Carbon::now()->format('Y-m-d'))->first();
        $notes = Note::where('user_id', Auth::user()->id)->where('status', 'belum-dikerjakan')->orderBy('created_at','desc')->get();
        $auth = Auth::user();
        $all_notes = Note::where('user_id', $auth->id)->get();
        return view('employee.home.home-index', compact([
            'notes',
            'all_notes',
            'absents'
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

    public function selesai($id) {
        $notes = Note::find($id);   

        $notes->status = 'selesai';
        $notes->save();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Catatan berhasil dipindahkan",
                showConfirmButton: false,
                timer: 2000,
                onClose: function() {
                    window.location.href = "/karyawan/beranda";
                }
            });
        </script>
    ';
        // return redirect('/karyawan/beranda');
        return redirect()->to('/karyawan/beranda')->with('success', 'Catatan berhasil dipindahkan')->with('script', $script);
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
        'judulc'        => 'required',
        'deskripsic'    => 'required',
        'tanggalc'      => 'required',
        'jamc'          => 'required',
        'status'        => 'required',
        ]);

        Note::create([
            'user_id'    => Auth::user()->id,
            'judulc'     => $request->judulc,
            'deskripsic' => $request->deskripsic,
            'tanggalc'   => $request->tanggalc,
            'jamc'       => $request->jamc,
            'status'     =>$request->statusc,
        ]);

        // Alert::success('Data Saved', 'Your data has been successfully saved.')->autoclose(3000);
        return redirect()->to('/karyawan/beranda')->with('success', 'Catatan berhasil dibuat');

      
    }

    public function createActivity(Request $request)
    {
        $this->validate($request, [
            'judul'     => 'required|max:255',
            'deskripsi' => 'required|max:255',
            'jam'       => 'required',
            'tanggal'   => 'required',
            'status'    => 'required',
        ]);

        Activity::create([
            'user_id'    => Auth::user()->id,
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'jam'        => $request->jam,
            'tanggal'    => $request->tanggal,
            'status'     => $request->status,
        ]);
        switch ($request->status) {

            case 0:
                $tab = '#nav-work';
                break;

            case 1:
                $tab = '#nav-todo';
                break;
                
                
            case 2:
                $tab = '#nav-pending';
                break;

                
            case 3:
                $tab = '#nav-done';
                break;
        }


        return redirect()->to('/karyawan/aktivitas' . $tab)->with('success', 'Catatan telah ditambahakan');
        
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
      
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Catatn berhasil diedit",
                showConfirmButton: false,
                timer: 2000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/beranda";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/beranda')->with('success', 'Catatan berhasil diedit')->with('script', $script);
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
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Catatan anda berhasil dihapus",
                showConfirmButton: false,
                timer: 2000,
                width: 298,
                onClose: function() {
                    window.location.href = "/karyawan/beranda";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/beranda')->with('success', 'Catatan berhasil dihapus')->with('script', $script);
    }
    public function attendance(Request $request)
    {
        $date   = explode('/',$request->tanggal);
        $date   = implode('-',$date);
        $absent = Absent::where('tanggal_masuk', $date)->where('user_id', Auth::id())->first();

        if($absent) {

            $absent->update([
                'foto_pulang'      => $request->foto ?? null,
                'tanggal_pulang'   => $date,
                'jam_pulang'       => $request->jam,
                'lokasi_pulang'    => $request->lokasi,
                'longitude_pulang' => $request->longitude,
                'latitude_pulang'  => $request->latitude,
            ]);

            return redirect('/karyawan/beranda');

        } else {

            $jam_masuk = explode(':',$request->jam);
            $status    = $this->getStatus($jam_masuk[0], $jam_masuk[1]);

            Absent::create([
                'user_id'         => Auth::id(),
                'foto_masuk'      => $request->foto ?? null,
                'tanggal_masuk'   => $date,
                'jam_masuk'       => $request->jam,
                'lokasi_masuk'    => $request->lokasi,
                'longitude_masuk' => $request->longitude,
                'latitude_masuk'  => $request->latitude,
                'status'          => $status,

            ]);

            return redirect('/karyawan/aktivitas');

        }
    }

    public function getStatus($hours, $minutes) {
        $time = Carbon::now()->setTime($hours, $minutes);
        $status = '';
    
        if ($time->between(Carbon::parse('08:00'), Carbon::parse('09:00'))) {
            $status = 'Baik';
        } elseif ($time->between(Carbon::parse('09:01'), Carbon::parse('09:05'))) {
            $status = 'Kurang';
        } elseif ($time->between(Carbon::parse('09:06'), Carbon::parse('09:15'))) {
            $status = 'Telat';
        } else {
            $status = 'Alpha';
        }
    
        return $status;
    }
}
