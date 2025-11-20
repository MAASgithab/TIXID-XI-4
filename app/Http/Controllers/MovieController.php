<?php

namespace App\Http\Controllers;

use App\Exports\MovieExport;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();

        return view('admin.Movie.index', compact('movies'));
    }

    public function home()
    // where mencari data ('field', 'value')
    // menambil data dari filter
    // limit(4) : batas data ynag diambil
    // orderby('field', 'DESC/ASC') : mengurutkan data berdasarkan pembuatan ASC : a-z, lama-baru, DESC : z-a, baru-lama
    {
        $movies = Movie::where('actived', 1)->orderby('created_at', 'DESC')->limit(4)->get();

        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request)
    {
        $title = $request->search_movie;
        if ($title != '') {
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderby('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderby('created_at', 'DESC')->get();
        }

        return view('home_movies', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required|min:3',
            'genre' => 'required',
            'director' => 'required',
            'duration' => 'required',
            'description' => 'required|min:10',
            'poster' => 'required|mimes:jpg,jpeg,png,webp,svg', // mimes: bentuk file yang di izinkan untuk upload
            'age_rating' => 'required|numeric|min:0',
        ], [
            'title.required' => 'Judul film harus diisi.',
            'title.min' => 'Judul film minimal 3 karakter.',
            'genre.required' => 'Genre harus diisi.',
            'director.required' => 'Sutradara harus diisi.',
            'duration.required' => 'Durasi harus diisi.',
            'description.required' => 'Deskripsi harus diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'poster.required' => 'Poster harus diisi.',
            'age_rating.required' => 'Rating usia harus diisi.',
            'age_rating.integer' => 'Rating usia harus berupa angka.',
            'age_rating.min' => 'Rating usia minimal 0.',
        ]);

        // ambil file yaang di upload = $request->file('nama_input)
        $gambar = $request->file('poster');
        // buat nama baru di film nya
        // nama file yang di inginkan = <random>poster.png
        // getClientOriginalExtension() = mengambil ekstensi file
        $namaGambar = Str::random(5).'poster.'.$gambar->getClientOriginalExtension();
        // simpan file ke strorage
        // storeAs = ('namafolder, $namafile, public) : format menyimpan file
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'director' => $request->director,
            'duration' => $request->duration,
            'description' => $request->description,
            'poster' => $path, // berisi lokasi file dr storeAs
            'age_rating' => $request->age_rating,
            'actived' => 1,
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('failed', 'Data film gagal ditambahkan, silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);

        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3',
            'genre' => 'required',
            'director' => 'required',
            'duration' => 'required',
            'description' => 'required|min:10',
            // mimes: bentuk file yang di izinkan untuk upload
            'age_rating' => 'required|numeric|min:0',
        ], [
            'title.required' => 'Judul film harus diisi.',
            'title.min' => 'Judul film minimal 3 karakter.',
            'genre.required' => 'Genre harus diisi.',
            'director.required' => 'Sutradara harus diisi.',
            'duration.required' => 'Durasi harus diisi.',
            'description.required' => 'Deskripsi harus diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',

            'age_rating.required' => 'Rating usia harus diisi.',
            'age_rating.integer' => 'Rating usia harus berupa angka.',
            'age_rating.min' => 'Rating usia minimal 0.',
        ]);

        $movie = Movie::find($id);

        if ($request->file('poster')) {
            $fileSebelunya = storage_path('app/public/'.$movie->poster);
            if (file_exists($fileSebelunya)) {
                unlink($fileSebelunya);
            }
            // ambil file yaang di upload = $request->file('nama_input)
            $gambar = $request->file('poster');
            // buat nama baru di film nya
            // nama file yang di inginkan = <random>poster.png
            // getClientOriginalExtension() = mengambil ekstensi file
            $namaGambar = Str::random(5).'poster.'.$gambar->getClientOriginalExtension();
            // simpan file ke strorage
            // storeAs = ('namafolder, $namafile, public) : format menyimpan file
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'genre' => $request->genre,
            'director' => $request->director,
            'duration' => $request->duration,
            'description' => $request->description,
            'poster' => $path ?? $movie['poster'], // sebelum ?? (if) setelah ?? (else)
            'age_rating' => $request->age_rating,
            'actived' => 1,
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil di ubah.');
        } else {
            return redirect()->back()->with('failed', 'Data film gagal ditambahkan, silahkan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movie = Movie::findOrFail($id);

        $schedules = $movie->schedules()->count();
        if ($schedules > 0) {
            return redirect()->route('admin.movies.index')->with('failed', 'Tidak dapat menghapus film yang memiliki jadwal tayang.');
        }

        // Delete the poster file if it exists
        // $filePath = storage_path('app/public/' . $movie->poster);
        // if (file_exists($filePath)) {
        //     unlink($filePath);
        // }

        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'film berhasil di hapus!');
    }

    public function export()
    {
        return Excel::download(new MovieExport, $Filename = 'Data-Movie.xlsx');
    }

    public function movieSchedules($movie_id, Request $request)
    {
        // $q mewakilan model schedule
        // use $priceSort menggunakan variabel dalam function
        $priceSort = $request->price;
        if ($priceSort){
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($priceSort){
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        };

        return view('schedules.detail-film', compact('movie'));
    }

    public function trash()
    {
        $moviesTrash = Movie::onlyTrashed()->get();
        return view('admin.Movie.trash', compact('moviesTrash'));
    }

    public function restore($id)
    {
        $movieRestore = Movie::withTrashed()->find($id);
        $movieRestore->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::withTrashed()->find($id);
        $movie->forceDelete();
        return redirect()->route('admin.movies.trash')->with('success', 'Data film berhasil dihapus permanen');
    }

    public function datatables()
    {
        $movies = Movie::query();
        return DataTables::of($movies)
            ->addIndexColumn()
            ->addColumn('poster_img', function($movie){
                $url = asset('storage/' . $movie->poster);
                return '<img src="'.$url.'" alt="Poster" width="70"/>';
            })
            ->addColumn('actived_badge', function($movie){
                if ($movie->actived) {
                    return '<span class="badge bg-success">Active</span>';
                } else {
                    return '<span class="badge bg-danger">Inactive</span>';
                }
            })
            ->addColumn('action', function($movie){
                $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal('. $movie->id .')\'>Detail</button>';
                $btnEdit = '<a href="'. route('admin.movies.edit', $movie->id) .'" class="btn btn-primary me-2">edit</a>';
                $btnDelete = '<form action="'. route('admin.movies.delete', $movie->id) .'" method="POST" style="display:inline-block;">
                            '. csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger me-2">hapus</button>
                        </form>';
                $btnNonAktif = '';
                if ($movie->actived) {
                        $btnNonAktif = '<form action="'. route('admin.movies.nonaktif', $movie->id) .'" method="POST" style="display:inline-block;">
                            '. csrf_field() . method_field('PUT') . '
                            <button type="submit" class="btn btn-warning me-2">Non Aktif</button>
                        </form>';
                }
                return '<div class="d-flex justify-content-center align-items-center">'. $btnDetail . ' ' . $btnEdit . ' ' . $btnDelete . ' ' . $btnNonAktif .'</div>';
            })
            ->rawColumns(['poster_img', 'actived_badge', 'action'])
            ->make(true);
    }

    public function nonaktif($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = 0;
        $movie->save();

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dinonaktifkan');
    }

    public function chartData()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        // karna chart hanya perlu jumlah saja jd hiutng dengan count()
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
}
