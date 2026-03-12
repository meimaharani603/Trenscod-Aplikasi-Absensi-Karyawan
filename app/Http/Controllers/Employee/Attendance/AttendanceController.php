<?php

namespace App\Http\Controllers\Employee\Attendance;

use Carbon\Carbon;
use App\Models\Absent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {
      
        // $absents = Absent::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
        $absents = Absent::where('user_id', Auth::user()->id)->where('tanggal_masuk', Carbon::now()->format('Y-m-d'))->first();


    
        return view('employee.attendance.attendance-index', compact([
     
            'absents'
        ]));
    }



    
    public function attendance(Request $request)
    {
        // dd($request);
        $this->validate($request, [
            
            
        ]);

        $date = explode('/',$request->tanggal);
        $date = implode('-',$date);

        $absent = Absent::where('tanggal_masuk', $date)->where('user_id', Auth::id())->first();

        if($absent) {
            $absent->update([
                'foto_pulang'    => $request->foto,
                'tanggal_pulang' => $date,
                'jam_pulang'     => $request->jam,
                'lokasi_pulang'  => $request->lokasi,
            ]);
            return redirect('/karyawan/beranda');
        } else {
            $jam_masuk = explode(':',$request->jam);
            $status    = $this->getStatus($jam_masuk[0], $jam_masuk[1]);
            Absent::create([
                'user_id'       => Auth::id(),
                'foto_masuk'    => $request->foto,
                'tanggal_masuk' => $date,
                'jam_masuk'     => $request->jam,
                'lokasi_masuk'  => $request->lokasi,
                'status'        => $status,
    
            ]);
            return redirect('/karyawan/aktifitas');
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
