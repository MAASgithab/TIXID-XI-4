<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();

        return view('staff.Promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.Promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string|max:16|unique:promos',
            'discount' => 'required|numeric|min:0',
            'type' => 'required|in:percent,rupiah',
            'valid_until' => 'required|nullable|date',
        ]);

        $data = $request->all();
        $data['actived'] = 1;

        Promo::create($data);

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);

        $request->validate([
            'promo_code' => 'required|string|max:255|unique:promos,promo_code,' . $promo->id,
            'discount' => 'required|numeric|min:0',
            'type' => 'required|in:percent,rupiah',
            'valid_until' => 'required|nullable|date',
        ]);

        $data = $request->all();
        $data['actived'] = $request->has('actived') ? 1 : 0;

        $promo->update($data);

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diupdate.');

    }

    public function destroy(string $id)
    {
        $promo = Promo::findOrFail($id);

        $promo->delete(); // Soft delete

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new PromoExport, $Filename = 'Data-Promo.xlsx');
    }

    public function trash()
    {
        $promosTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promosTrash'));
    }

    public function restore($id)
    {
        $promoRestore = Promo::withTrashed()->find($id);
        $promoRestore->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::withTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->route('staff.promos.trash')->with('success', 'Promo berhasil dihapus permanen');
    }

    public function datatables()
    {
        $promos = Promo::query();
        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('valid_until_formatted', function($promo){
                return $promo->valid_until ? \Carbon\Carbon::parse($promo->valid_until)->format('Y-m-d') : '-';
            })
            ->addColumn('action', function($promo){
                $btnEdit = '<a href="'. route('staff.promos.edit', $promo->id) .'" class="btn btn-primary me-2">Edit</a>';
                $btnDelete = '<form action="'. route('staff.promos.delete', $promo->id) .'" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus promo ini?\');" style="display:inline-block;">
                            '. csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center align-items-center">'. $btnEdit . ' ' . $btnDelete .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
