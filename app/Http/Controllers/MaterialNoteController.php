<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FeatureErrorPages;
use App\Models\Material;
use App\Models\MaterialNote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class MaterialNoteController extends Controller
{
    // PBI 15 - Catatan belajar pribadi pelajar.
    use FeatureErrorPages;

    private const DATE_TIME_FORMAT = 'd M Y, H:i';

    private $filterOptions = null;

    public function index(Request $request)
    {
        [$notes, $programType, $programId, $materialId, $search] = $this->filteredNotes($request);
        // Dropdown filter hanya berisi kursus/materi yang memiliki catatan milik pengguna.
        $options = $this->noteFilterOptions();
        $programs = $options->unique(fn ($row) => $row->program_type.'-'.$row->program_id)
            ->map(fn ($row) => ['type' => $row->program_type, 'id' => (int) $row->program_id, 'title' => $row->program_title])
            ->sortBy(fn ($program) => [$program['type'], $program['title']])->values();
        $materials = $options
            ->when($programType, fn ($rows) => $rows->filter(fn ($row) => $row->program_type === $programType && (int) $row->program_id === $programId))
            ->map(fn ($row) => (object) ['id' => (int) $row->material_id, 'title' => $row->material_title])
            ->values();
        return view('catatan.index', compact('notes', 'programs', 'materials', 'programType', 'programId', 'materialId', 'search'));
    }

    public function pin(Request $request, int $id)
    {
        $data = $request->validate(['pinned' => 'required|boolean'], [
            'pinned.required' => 'Status pin catatan wajib dikirim.',
            'pinned.boolean' => 'Status pin catatan tidak valid.',
        ]);
        $note = MaterialNote::find($id);
        $this->failUnless($note, 404, 'Catatan yang akan di-pin tidak ditemukan. Mungkin catatan sudah dihapus.');
        // Hanya pemilik (user_id dari sesi login) yang dapat mengubah status pin.
        $this->failUnless((int) $note->user_id === (int) auth()->id(), 403, 'Anda hanya dapat menyematkan catatan milik Anda.');
        $pinned = (bool) $data['pinned'];
        // updated_at tidak diubah: pin bukan perubahan isi catatan.
        $note->timestamps = false;
        $note->update(['is_pinned' => $pinned, 'pinned_at' => $pinned ? now() : null]);
        return back()->with('success', $pinned ? 'Catatan berhasil di-pin.' : 'Pin catatan dilepas.');
    }

    public function export(Request $request, string $format)
    {
        // Ekspor memakai filter & pencarian yang sama dengan halaman Catatan Belajar,
        // dan hanya mencakup catatan milik pengguna yang login (lihat noteQuery).
        [$notes, , , , $search] = $this->filteredNotes($request);
        // Kembali ke halaman Catatan Belajar dengan filter yang sama (bukan back(), agar tidak
        // berputar ke URL ekspor bila halaman ekspor dibuka langsung).
        $notesPage = '/catatan'.($request->getQueryString() ? '?'.$request->getQueryString() : '');
        if ($notes->isEmpty()) {
            $filtered = $request->filled('q') || $request->filled('kursus') || $request->filled('materi');
            return redirect($notesPage)->withErrors(['ekspor' => $filtered
                ? 'Tidak ada catatan yang cocok dengan pencarian atau filter untuk diekspor. Ubah filter lalu coba lagi.'
                : 'Belum ada catatan untuk diekspor. Tulis catatan di halaman materi terlebih dahulu.']);
        }
        $fileName = 'catatan-belajar-'.now()->format('Ymd-His');
        $owner = auth()->user()->name;

        if ($format === 'pdf') {
            try {
                return Pdf::loadView('catatan.pdf', compact('notes', 'search', 'owner'))
                    ->setPaper('a4', 'portrait')
                    ->download($fileName.'.pdf');
            } catch (Throwable $e) {
                report($e);
                return redirect($notesPage)->withErrors(['ekspor' => 'Ekspor PDF gagal dibuat karena kendala sistem. Silakan coba lagi atau gunakan ekspor TXT.']);
            }
        }

        $lines = ['CATATAN BELAJAR - LearnBridge', 'Pemilik     : '.$owner, 'Diekspor    : '.now()->format(self::DATE_TIME_FORMAT)];
        if ($search !== '') $lines[] = 'Pencarian   : '.$search;
        $lines[] = 'Jumlah      : '.$notes->count().' catatan';
        $lines[] = str_repeat('=', 60);
        if ($notes->isEmpty()) {
            $lines[] = '';
            $lines[] = 'Tidak ada catatan untuk diekspor.';
        }
        foreach ($notes as $index => $note) {
            $created = Carbon::parse($note->created_at);
            $updated = $note->updated_at ? Carbon::parse($note->updated_at) : null;
            $lines[] = '';
            $lines[] = ($index + 1).'. '.$note->material_title.($note->is_pinned ? ' [PIN]' : '');
            $lines[] = '   Program : '.($note->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus').' - '.($note->program_title ?? '-');
            $lines[] = '   Dibuat  : '.$created->format(self::DATE_TIME_FORMAT);
            if ($updated && $updated->gt($created)) $lines[] = '   Diubah  : '.$updated->format(self::DATE_TIME_FORMAT);
            $lines[] = '';
            foreach (preg_split('/\r\n|\r|\n/', $note->body) as $bodyLine) {
                $lines[] = '   '.$bodyLine;
            }
            $lines[] = str_repeat('-', 60);
        }

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'.txt"',
        ]);
    }

    public function store(Request $request, int $materialId)
    {
        // material_id diambil dari materi yang sedang dibuka pada URL, bukan
        // dari isian manual pengguna.
        $material = Material::find($materialId);
        $this->failUnless($material, 404, 'Materi tidak ditemukan. Catatan hanya dapat dibuat pada materi yang tersedia.');
        $this->failUnless($material->canBeViewedBy(auth()->user()), 403, 'Daftar program terlebih dahulu untuk membuat catatan pada materi ini.');
        // Pesan validasi kustom agar tidak bergantung pada terjemahan bawaan framework.
        $data = $this->validateBody($request);
        MaterialNote::create(['user_id' => auth()->id(), 'material_id' => $material->id, 'body' => $data['body']]);
        return back()->with('success', 'Catatan berhasil disimpan.');
    }

    public function update(Request $request, int $id)
    {
        // Kepemilikan divalidasi dari user_id sesi login, bukan dari input.
        $note = $this->ownedNote($id);
        $data = $this->validateBody($request);
        $note->update(['body' => $data['body']]);
        return back()->with('success', 'Catatan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $note = $this->ownedNote($id);
        $note->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }

    // Catatan orang lain dijawab 404 yang sama dengan catatan yang tidak ada (keberadaannya tidak dibocorkan).
    private function ownedNote(int $id): MaterialNote
    {
        $note = MaterialNote::where('id', $id)->where('user_id', auth()->id())->first();
        $this->failUnless($note, 404, 'Catatan tidak ditemukan atau bukan milik Anda.');
        return $note;
    }

    // Aturan isi catatan untuk tulis & ubah. Batasnya sama dengan penghitung karakter di form.
    private function validateBody(Request $request): array
    {
        return $request->validate(MaterialNote::bodyRules(), MaterialNote::bodyMessages());
    }

    // Pencarian (isi catatan & judul materi), filter kursus/materi, dan urutan pin.
    // Nilai filter hanya boleh berupa kursus/materi yang memiliki catatan milik pengguna.
    private function filteredNotes(Request $request): array
    {
        $options = $this->noteFilterOptions();
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'kursus' => ['nullable', 'string', Rule::in($options->map(fn ($row) => $row->program_type.'-'.$row->program_id)->unique()->all())],
            'materi' => ['nullable', Rule::in($options->pluck('material_id')->map(fn ($id) => (string) $id)->all())],
        ], [
            'q.string' => 'Kata kunci pencarian tidak valid.',
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'kursus.string' => 'Filter kursus tidak valid.',
            'kursus.in' => 'Filter kursus tidak valid atau tidak memiliki catatan Anda.',
            'materi.in' => 'Filter materi tidak valid atau tidak memiliki catatan Anda.',
        ]);
        $search = trim((string) ($data['q'] ?? ''));
        [$programType, $programId] = $this->programFilter($request);
        $materialId = $data['materi'] ?? null;
        $notes = $this->noteQuery()
            ->when($programType, fn ($query) => $query->where('materials.program_type', $programType)->where('materials.program_id', $programId))
            ->when($materialId !== null && $materialId !== '', fn ($query) => $query->where('material_notes.material_id', (int) $materialId))
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('material_notes.body', 'like', $like)->orWhere('materials.title', 'like', $like);
                });
            })
            // Catatan yang di-pin paling atas (yang terakhir di-pin lebih dulu), lalu yang terbaru.
            ->orderByDesc('material_notes.is_pinned')
            ->orderByDesc('material_notes.pinned_at')
            ->orderByDesc('material_notes.id')
            ->get();
        return [$notes, $programType, $programId, $materialId, $search];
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
                'material_notes.is_pinned',
                'material_notes.pinned_at',
                'material_notes.created_at',
                'material_notes.updated_at',
                'materials.title as material_title',
                'materials.program_type',
                'materials.program_id',
                'institutions.name as institution_name',
                DB::raw('COALESCE(courses.title, bootcamps.title) as program_title')
            );
    }

    // Kursus/bootcamp & materi yang memiliki catatan milik pengguna login (satu query, di-memo per request).
    private function noteFilterOptions()
    {
        return $this->filterOptions ??= DB::table('material_notes')
            ->join('materials', 'materials.id', '=', 'material_notes.material_id')
            ->leftJoin('courses', function ($join) {
                $join->on('courses.id', '=', 'materials.program_id')->where('materials.program_type', 'course');
            })
            ->leftJoin('bootcamps', function ($join) {
                $join->on('bootcamps.id', '=', 'materials.program_id')->where('materials.program_type', 'bootcamp');
            })
            ->where('material_notes.user_id', auth()->id())
            ->select('materials.id as material_id', 'materials.title as material_title', 'materials.program_type', 'materials.program_id',
                DB::raw('COALESCE(courses.title, bootcamps.title) as program_title'))
            ->distinct()
            ->orderBy('materials.id')
            ->get();
    }
}
