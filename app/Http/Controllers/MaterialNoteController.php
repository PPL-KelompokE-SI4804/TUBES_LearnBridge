<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialNoteController extends Controller
{
    // PBI 15 - Catatan belajar pribadi pelajar.

    public function index(Request $request)
    {
        [$programType, $programId] = $this->programFilter($request);
        $filters = $request->validate([
            'materi' => 'nullable|integer|min:1',
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|in:newest,oldest,updated',
        ]);
        $materialId = $filters['materi'] ?? null;
        $search = trim($filters['q'] ?? '');
        $sort = $filters['sort'] ?? 'newest';
        $allNotes = $this->noteQuery()->get();
        $stats = [
            'notes' => $allNotes->count(),
            'programs' => $allNotes->unique(fn ($note) => $note->program_type.'-'.$note->program_id)->count(),
            'materials' => $allNotes->unique('material_id')->count(),
        ];
        $notes = $this->noteQuery()
            ->when($programType, fn ($query) => $query->where('materials.program_type', $programType)->where('materials.program_id', $programId))
            ->when($materialId !== null && $materialId !== '', fn ($query) => $query->where('material_notes.material_id', (int) $materialId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $term = '%'.$search.'%';
                    $sub->where('material_notes.body', 'like', $term)
                        ->orWhere('materials.title', 'like', $term)
                        ->orWhere('courses.title', 'like', $term)
                        ->orWhere('bootcamps.title', 'like', $term);
                });
            })
            ->orderBy($sort === 'updated' ? 'material_notes.updated_at' : 'material_notes.id', $sort === 'oldest' ? 'asc' : 'desc')
            ->orderByDesc('material_notes.id')
            ->get();
        $programs = $this->enrolledPrograms();
        $materials = $this->materialOptions($programs, $programType, $programId);
        $availableMaterials = $this->materialOptions($programs, null, null);
        return view('catatan.index', compact('notes', 'programs', 'materials', 'programType', 'programId', 'materialId', 'search', 'sort', 'stats', 'availableMaterials'));
    }

    public function store(Request $request, int $materialId)
    {
        // material_id diambil dari materi yang sedang dibuka pada URL, bukan
        // dari isian manual pengguna.
        $material = Material::findOrFail($materialId);
        abort_unless($material->canBeViewedBy(auth()->user()), 403, 'Daftar program terlebih dahulu untuk membuat catatan.');
        // Pesan validasi kustom agar tidak bergantung pada terjemahan bawaan framework.
        $data = $request->validate(['body' => 'required|string|max:5000'], [
            'body.required' => 'Isi catatan wajib diisi.',
            'body.string' => 'Isi catatan harus berupa teks.',
            'body.max' => 'Isi catatan maksimal 5000 karakter.',
        ]);
        MaterialNote::create(['user_id' => auth()->id(), 'material_id' => $material->id, 'body' => $data['body']]);
        return back()->with('success', 'Catatan berhasil disimpan.');
    }

    public function update(Request $request, int $id)
    {
        // Kepemilikan divalidasi dari user_id sesi login, bukan dari input.
        $note = MaterialNote::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $data = $request->validate(['body' => 'required|string|max:5000'], [
            'body.required' => 'Isi catatan wajib diisi.',
            'body.string' => 'Isi catatan harus berupa teks.',
            'body.max' => 'Isi catatan maksimal 5000 karakter.',
        ]);
        $note->update(['body' => $data['body']]);
        return back()->with('success', 'Catatan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $note = MaterialNote::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $note->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }

    private function programFilter(Request $request): array
    {
        if (preg_match('/^(course|bootcamp)-(\d+)$/', (string) $request->query('kursus', ''), $matches)) {
            return [$matches[1], (int) $matches[2]];
        }
        return [null, null];
    }

    private function noteQuery()
    {
        return DB::table('material_notes')
            ->join('materials', 'materials.id', '=', 'material_notes.material_id')
            ->leftJoin('courses', function ($join) {
                $join->on('courses.id', '=', 'materials.program_id')->where('materials.program_type', 'course');
            })
            ->leftJoin('bootcamps', function ($join) {
                $join->on('bootcamps.id', '=', 'materials.program_id')->where('materials.program_type', 'bootcamp');
            })
            ->leftJoin('institutions', function ($join) {
                $join->on('institutions.id', '=', 'courses.institution_id')->orOn('institutions.id', '=', 'bootcamps.institution_id');
            })
            ->where('material_notes.user_id', auth()->id())
            ->select(
                'material_notes.id',
                'material_notes.material_id',
                'material_notes.body',
                'material_notes.created_at',
                'material_notes.updated_at',
                'materials.title as material_title',
                'materials.program_type',
                'materials.program_id',
                'institutions.name as institution_name',
                DB::raw('COALESCE(courses.title, bootcamps.title) as program_title')
            );
    }

    private function enrolledPrograms()
    {
        $programs = collect();
        foreach (DB::table('enrollments')->where('user_id', auth()->id())->where('status', 'active')->get() as $enrollment) {
            $table = $enrollment->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
            $program = DB::table($table)
                ->join('institutions', 'institutions.id', '=', $table.'.institution_id')
                ->where($table.'.id', $enrollment->program_id)
                ->where($table.'.status', 'published')
                ->select($table.'.id', $table.'.title', 'institutions.name as institution_name')
                ->first();
            if ($program) $programs->push(['type' => $enrollment->program_type, 'id' => $program->id, 'title' => $program->title]);
        }
        return $programs->sortBy(fn ($program) => [$program['type'], $program['title']])->values();
    }

    private function materialOptions($programs, ?string $programType, ?int $programId)
    {
        $selected = $programs;
        if ($programType) {
            $selected = $programs->filter(fn ($program) => $program['type'] === $programType && (int) $program['id'] === $programId);
        }
        if ($selected->isEmpty()) return collect();
        return DB::table('materials')
            ->where(function ($query) use ($selected) {
                foreach ($selected as $program) {
                    $query->orWhere(function ($sub) use ($program) {
                        $sub->where('program_type', $program['type'])->where('program_id', $program['id']);
                    });
                }
            })
            ->orderBy('id')
            ->select('id', 'title', 'program_type', 'program_id')
            ->get();
    }
}
