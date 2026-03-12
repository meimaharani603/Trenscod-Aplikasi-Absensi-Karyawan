<?php

namespace App\Http\Controllers\Employee\Todo;

use Carbon\Carbon;
use App\Models\Activity;
use App\Models\Application;
use Illuminate\Http\Request;
use Database\Seeders\TodoSeeder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;


class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($hari = null, $bulan = null, $tahun = null)
    {
        if ($hari && $bulan && $tahun) {
            
            $dateNow = Carbon::createFromFormat('d-m-Y',$hari.'-'.$bulan.'-'.$tahun);

        } else {

            $dateNow = Carbon::now();

        }

        $current_year = $dateNow->format('Y');

        $previous_month = [
            'number' => $dateNow->subMonth()->format('m'),
            'id'     => $dateNow->subMonth()->isoFormat('MMMM'),
        ];

        $current_month = [
            'number' => $dateNow->format('m'),
            'id'     => $dateNow->isoFormat('MMMM'),
        ];

        $next_month = [
            'number' => $dateNow->addMonth()->format('m'),
            'id'     => $dateNow->addMonth()->isoFormat('MMMM'),
        ];

        $current_month  = $dateNow->isoFormat('MMMM');
        $previous_month = $dateNow->subMonth()->isoFormat('MMMM');
        $next_month     = $dateNow->addMonth()->isoFormat('MMMM');
        $current_day    = $dateNow->format('d');

        for ($d = 1; $d <= $dateNow->daysInMonth; $d++) { 

            $day = Carbon::createFromFormat('Y-m-d',$dateNow->format('Y').'-'.$dateNow->format('m').'-'.$d);

            $days[] = [
                'number' => $day->format('d'),
                'id'     => $day->isoFormat('ddd')
            ];
            
        }

        $auth = Auth::user();

        $activities_status_pekerjaan  = Activity::where('user_id',$auth->id)
                                        ->where('status',0)
                                        ->whereDate('created_at', '=', $dateNow->format('Y-m-d'))
                                        ->orderBy('updated_at','desc')
                                        ->get();
        $activities_status_dikerjakan = Activity::where('user_id',$auth->id)
                                        ->where('status',1)
                                        ->whereDate('created_at', '=', $dateNow->format('Y-m-d'))
                                        ->orderBy('updated_at','desc')
                                        ->get();
        $activities_status_pending    = Activity::where('user_id',$auth->id)
                                        ->where('status',2)
                                        ->whereDate('created_at', '=', $dateNow->format('Y-m-d'))
                                        ->orderBy('updated_at','desc')
                                        ->get();
        $activities_status_selesai    = Activity::where('user_id',$auth->id)
                                        ->where('status',3)
                                        ->whereDate('created_at', '=', $dateNow->format('Y-m-d'))
                                        ->orderBy('updated_at','desc')
                                        ->get();
        $all_activities               = Activity::where('user_id', $auth->id)
                                        ->whereDate('created_at', '=', $dateNow->format('Y-m-d'))
                                        ->orderBy('updated_at','desc')
                                        ->get();

        return view('employee.todo.todo-index',compact([
            'current_year',
            'previous_month',
            'current_month',
            'next_month',
            'current_day',
            'days',
            'activities_status_pekerjaan',
            'activities_status_dikerjakan',
            'activities_status_pending',
            'activities_status_selesai',
            'all_activities'
        ]));

        // $todos = Todo::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
    }
public function newact(){
    return view('/karyawan/aktivitas');
}
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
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
            'judul'     => 'required',
            'deskripsi' => 'required',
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
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil ditambahkan",
                showConfirmButton: false,
                timer: 5000,
                width:302,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/aktivitas' . $tab)->with('success', 'Data saved')->with('script', $script);
    }
    public function pekerjaan($id) {
        $activities = Activity::find($id);      
        $activities->status = 0;
        $activities->save();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil dipindahkan di pekerjaan",
                showConfirmButton: false,
                timer: 2000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas#nav-work";
                }
            });
        </script>
    ';
        return redirect('/karyawan/aktivitas#nav-work')->with('script', $script);
        
    }
    public function dikerjakan($id) {
        $activities = Activity::find($id);
        $activities->status = 1;
        $activities->save();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil dipindahkan di dikerjakan",
                showConfirmButton: false,
                timer: 2000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas#nav-todo";
                }
            });
        </script>
    ';
        return redirect('/karyawan/aktivitas#nav-todo')->with('script', $script);
    }
    public function pending($id) {
        $activities = Activity::find($id);
        $activities->status = 2;
        $activities->save();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil dipindahkan di pending",
                showConfirmButton: false,
                timer: 2000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas#nav-pending";
                }
            });
        </script>
    ';
        return redirect('/karyawan/aktivitas#nav-pending')->with('script', $script);
    }
    public function selesai($id)
    {
        $activities = Activity::find($id);
        $activities->status = 3;
        $activities->save();
        $script = '<script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil dipindahkan di selesai",
                showConfirmButton: false,
                timer: 2000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas#nav-done";
                }
            });
        </script>';
        return redirect('/karyawan/aktivitas#nav-done')->with('script', $script);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        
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
            'judul'     => 'required',
            'deskripsi' => 'required',
            'jam'       => 'required',
            'tanggal'   => 'required',
            'status'    => 'required',
        ]);

        Activity::find($request->id)->update([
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
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil diedit",
                showConfirmButton: false,
                timer: 5000,
                width: 280,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas";
                }
            });
        </script>
    ';

        return redirect()->to('/karyawan/aktivitas' . $tab)->with('success', 'Data updated')->with('script', $script);
    }
  
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $activity = Activity::find($id);
       
       switch ($activity->status) {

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

        $activity->delete();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Aktivitas berhasil dihapus",
                showConfirmButton: false,
                timer: 5000,
                width: 280,
                onClose: function() {
                    window.location.href = "/karyawan/aktivitas";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/aktivitas' . $tab)->with('script', $script);
        
    }
    
  
    
}
