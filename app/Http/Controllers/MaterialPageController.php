<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialNote;
use Illuminate\Support\Facades\DB;

class MaterialPageController extends Controller
{
    // PBI 15 - Ruang Belajar: halaman detail materi tempat catatan belajar dikelola.

    public function show(int $id)
    {
        $material = Material::findOrFail($id);
        abort_unless($material->canBeViewedBy(auth()->user()), 403, 'Anda harus terdaftar pada program untuk membuka materi ini.');
        $programTable = $material->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($programTable)
            ->leftJoin('categories', 'categories.id', '=', $programTable.'.category_id')
            ->join('institutions', 'institutions.id', '=', $programTable.'.institution_id')
            ->where($programTable.'.id', $material->program_id)
            ->select($programTable.'.title', 'categories.name as category_name', 'institutions.name as institution_name')
            ->first();
        $notes = collect();
        if (auth()->user()->role === 'pelajar') {
            $notes = MaterialNote::where('user_id', auth()->id())->where('material_id', $material->id)
                // Catatan yang di-pin tampil paling atas.
                ->orderByDesc('is_pinned')->orderByDesc('pinned_at')->orderByDesc('id')
                ->get();
        }
        return view('materi.show', compact('material', 'program', 'notes'));
    }
}
