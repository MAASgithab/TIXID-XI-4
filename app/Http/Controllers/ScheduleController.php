<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        $movies = Movie::all();

        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karna harus array, maka di validasi item nya jadi 'hours.*'
            'hours.*' => 'required',
        ],[
            'cinema_id.required' => 'Bioskop wajib di pilih',
            'movie_id.required' => 'Film wajib di pilih',
            'price.required' => 'Harga wajib di isi',
            'price.numeric' => 'Harga wajib berupa angka',
            'hours.*.required' => 'Jam tayang wajib di isi',
        ]);
        //
        $schedule = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->first();
        if ($schedule){
            // ambil data jam yang sudah ada di database
            $hours = $schedule['hours'];
        } else {
            // kalau blm ada data, hours dibuat koson dulu
            $hours = [];
        }
        // menggabungkan array jam yang sudah ada di database dengan jam yang baru di input ($request->hours)
        $mergeHours = array_merge($hours, $request->hours);
        // jika ada jam tayang yang sama, maka di hilangkan
        // gunakan data jam ini database
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
        // updateOrCreate: mengubah data jika sudah ada, atau membuat data baru jika belum ada
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
            // mengubah array menjadi string dengan koma sebagai pemisah
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil ditambahkan');
        } else {
            return redirect()->route('staff.schedule.index')->with('error', 'Jadwal gagal ditambahkan, Coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        //
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        //
        $request->validate([
            'price' => 'required|numeric',
            // karna harus array, maka di validasi item nya jadi 'hours.*'
            'hours.*' => 'required|date_format:H:i',
        ],[
            'price.required' => 'Harga wajib di isi',
            'price.numeric' => 'Harga wajib berupa angka',
            'hours.*.required' => 'Jam tayang wajib di isi',
            'hours.*.date_format' => 'Jam Tayang Harus Berupa Format Jam:Menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            // mengubah array menjadi string dengan koma sebagai pemisah
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil diubah');
        } else {
            return redirect()->back()->with('error', 'Jadwal gagal diubah, Coba lagi!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        //
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil dihapus');
    }

    public function trash()
    {
        // ORM yang di gunakan terkait soft delete
        // onlyTrashed(): mengambil data yang sudah di hapus, delete_at tidak null
        // restore(): mengembalikan data yang sudah di hapus
        // forceDelete(): menghapus data secara permanen bahkan di database
        $schedulesTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('schedulesTrash'));
    }

    public function restore($id)
    {
        $schedulesRestore = Schedule::withTrashed()->find($id);
        $schedulesRestore->restore();
        return redirect()->route('staff.schedule.index')->with('success', 'Jadwal berhasil di kembalikan');
    }

    public function deletePermanent($id){
        $schedule = Schedule::withTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->route('staff.schedule.trash')->with('success', 'Jadwal berhasil di hapus permanen');
    }

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie']);
        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema_name', function($schedule){
                return $schedule->cinema ? $schedule->cinema->name : 'N/A';
            })
            ->addColumn('movie_title', function($schedule){
                return $schedule->movie ? $schedule->movie->title : 'N/A';
            })
            ->addColumn('hours_list', function($schedule){
                $hours = is_array($schedule->hours) ? $schedule->hours : [];
                $html = '<ul>';
                foreach ($hours as $hour) {
                    $html .= '<li>' . $hour . '</li>';
                }
                $html .= '</ul>';
                return $html;
            })
            ->addColumn('action', function($schedule){
                $btnEdit = '<a href="'. route('staff.schedule.edit', $schedule->id) .'" class="btn btn-primary me-2">edit</a>';
                $btnDelete = '<form action="'. route('staff.schedule.delete', $schedule->id) .'" method="POST" style="display:inline-block;">
                            '. csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger ms-2">hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center align-items-center">'. $btnEdit . ' ' . $btnDelete .'</div>';
            })
            // mendaftarkan nama kolom gaada di database
            ->rawColumns(['hours_list', 'action'])
            ->make(true);
    }
}
