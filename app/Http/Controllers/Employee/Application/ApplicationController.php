<?php

namespace App\Http\Controllers\Employee\Application;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Permit;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Permit::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc');
    
        $status = $request->get('status');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
    
        if ($status) {
            $query->where('status', $status);
        }
    
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
        }
    
        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('pengajuan', 'LIKE', "%$search%")
                    ->orWhere('keterangan', 'LIKE', "%$search%");
            });
        }
    
        $permits = $query->get();
    
        return view('employee.permit-application.permit-application-index', compact('permits', 'search'));
    }
    
    public function download()
    {
        // Retrieve the data from the database
        $permits = Permit::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
    
        // Create a CSV file with the data
        $filename = 'permits.csv';
        $csvData = '';
    
        // Add headers to the CSV file
        $csvData .= "ID,Tanggal Mulai,Sampai Tanggal,Pengajuan,Keterangan,Status\r\n";
    
        // Add data to the CSV file
        foreach ($permits as $permit) {
            $csvData .= "{$permit->id},{$permit->tanggal_mulai},{$permit->tanggal_akhir},{$permit->pengajuan},{$permit->keterangan},{$permit->status}\r\n";
        }
    
        // Store the CSV file in storage
        Storage::disk('local')->put($filename, $csvData);
    
        // Download the file
        $path = storage_path("app/$filename");
        return Response::download($path);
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
    // public function store(Request $request)
    // {
    //     $this->validate($request, [
    //         'tmulai'     => 'required',
    //         'takhir'     => 'required',
    //         'pengajuan'  => 'required',
    //         'keterangan' => 'required',
    //         // 'jam'=>'required'
    //     ]);

    //     Permit::create([
    //         'user_id'      => Auth::user()->id,
    //         'tanggal_mulai' => $request->tmulai,
    //         'tanggal_akhir' => $request->takhir,
    //         'pengajuan'     => $request->pengajuan,
    //         'keterangan'    => $request->keterangan,
    //         // 'jam'    => $request->jam,

    //     ]);

    //     return redirect()->to('/karyawan/beranda')->with('success', 'Data saved');
    // }
    public function store(Request $request)
{
    // $this->validate($request, [
    //     'tmulai'     => 'required',
    //     'takhir'     => 'required',
    //     'pengajuan'  => 'required',
    //     'keterangan' => 'required',
    //     'jam'=>'required'
    // ]);

    // Permit::create([
    //     'user_id'       => Auth::user()->id,
    //     'tanggal_mulai' => $request->tmulai,
    //     'tanggal_akhir' => $request->takhir,
    //     'pengajuan'     => $request->pengajuan,
    //     'keterangan'    => $request->keterangan,
    //     'jam'    => $request->jam,

    // ]);
    $this->validate($request, [
        'tmulai'     => 'required',
        'takhir'     => 'required',
        'pengajuan'  => 'required',
        'keterangan' => 'required',
        'foto'       => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Add validation rules for the image
    ]);

    $imageName = null;

    if ($request->hasFile('foto')) {
        $image = $request->file('foto');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);
    }

    Permit::create([
        'user_id'       => Auth::user()->id,
        'tanggal_mulai' => $request->tmulai,
        'tanggal_akhir' => $request->takhir,
        'pengajuan'     => $request->pengajuan,
        'keterangan'    => $request->keterangan,
        'foto'          => $imageName, // Store the image file name in the database
    ]);


    // Alert::success('Data Saved', 'Your data has been successfully saved.')->autoclose(3000);
    $script = '
    <script>
        Swal.fire({
            icon: "success",
            text: "Pengajuan telah terkirim",
            showConfirmButton: false,
            timer: 2000,
            width: 294,
            onClose: function() {
                window.location.href = "/karyawan/beranda";
            }
        });
    </script>
';
    return redirect()->to('/karyawan/beranda')->with('success', 'Pengajuan telah terkirim')->with('script', $script);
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
        Permit::find($id)->delete();
        $script = '
        <script>
            Swal.fire({
                icon: "success",
                text: "Pengajuan anda berhasil dihapus",
                showConfirmButton: false,
                timer: 5000,
                width: 294,
                onClose: function() {
                    window.location.href = "/karyawan/pengajuan-riwayat";
                }
            });
        </script>
    ';
        return redirect()->to('/karyawan/pengajuan-riwayat')->with('success', 'pengajuan berhasil dihapus')->with('script', $script);;
    }
//     public function destroy($id)
// {
//     Permit::find($id)->delete();

//     Alert::success('Success', 'Pengajuan berhasil dihapus')->autoclose(2000);

//     return redirect()->to('/karyawan/pengajuan-riwayat');
// }

}
