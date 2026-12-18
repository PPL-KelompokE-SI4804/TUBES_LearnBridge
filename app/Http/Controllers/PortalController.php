<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ForumComment;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    private array $modules = [
        'institusi' => ['table'=>'institutions','roles'=>['admin','institusi'],'title'=>'Institusi','fields'=>['name'=>'Nama institusi','type'=>'Jenis','description'=>'Deskripsi','website'=>'Situs web','verification_status'=>'Status verifikasi']],
        'akun' => ['table'=>'users','roles'=>['admin'],'title'=>'Akun pengguna','fields'=>['name'=>'Nama','email'=>'Email','role'=>'Peran (pelajar/institusi/admin)']],
        'keterampilan' => ['table'=>'skills','roles'=>['pelajar'],'title'=>'Keterampilan','fields'=>['name'=>'Nama keterampilan']],
        'kategori' => ['table'=>'categories','roles'=>['admin'],'title'=>'Kategori','fields'=>['name'=>'Nama kategori','description'=>'Deskripsi']],
        'kursus' => ['table'=>'courses','roles'=>['admin','institusi','pelajar'],'title'=>'Kursus','fields'=>['institution_id'=>'ID institusi (admin)','title'=>'Judul','category_id'=>'ID kategori','description'=>'Deskripsi','status'=>'Status (draft/published)','passing_score'=>'Nilai lulus']],
        'bootcamp' => ['table'=>'bootcamps','roles'=>['admin','institusi','pelajar'],'title'=>'Bootcamp','fields'=>['institution_id'=>'ID institusi (admin)','title'=>'Judul','category_id'=>'ID kategori','description'=>'Deskripsi','status'=>'Status (draft/published)','passing_score'=>'Nilai lulus']],
        'materi' => ['table'=>'materials','roles'=>['admin','institusi','pelajar'],'title'=>'Materi','fields'=>['program_type'=>'Jenis program (course/bootcamp)','program_id'=>'ID program','title'=>'Judul materi','body'=>'Isi materi','position'=>'Urutan']],
        'pendaftaran' => ['table'=>'enrollments','roles'=>['admin','institusi','pelajar'],'title'=>'Pendaftaran','fields'=>['program_type'=>'Jenis program','program_id'=>'ID program','status'=>'Status']],
        'progres' => ['table'=>'material_progress','roles'=>['pelajar','admin'],'title'=>'Progres belajar','fields'=>['material_id'=>'ID materi','percent'=>'Persentase (0-100)','completed'=>'Selesai (0/1)']],
        'catatan' => ['table'=>'material_notes','roles'=>['pelajar'],'title'=>'Catatan belajar','fields'=>['material_id'=>'ID materi','body'=>'Catatan']],
        'kuis' => ['table'=>'quizzes','roles'=>['admin','institusi','pelajar'],'title'=>'Kuis','fields'=>['material_id'=>'ID materi','title'=>'Judul','passing_score'=>'Nilai lulus']],
        'soal' => ['table'=>'questions','roles'=>['admin','institusi'],'title'=>'Soal kuis','fields'=>['quiz_id'=>'ID kuis','prompt'=>'Pertanyaan','options'=>'Pilihan (pisahkan dengan |)','correct_option'=>'Nomor jawaban benar (mulai 0)','points'=>'Poin']],
        'sertifikat' => ['table'=>'certificates','roles'=>['admin','pelajar'],'title'=>'Sertifikat','fields'=>['user_id'=>'ID pelajar','program_type'=>'Jenis program','program_id'=>'ID program']],
        'bookmark' => ['table'=>'bookmarks','roles'=>['pelajar'],'title'=>'Bookmark','fields'=>['program_type'=>'Jenis program','program_id'=>'ID program']],
        'forum' => ['table'=>'discussions','roles'=>['admin','pelajar'],'title'=>'Diskusi forum','fields'=>['title'=>'Judul','body'=>'Isi diskusi']],
        'komentar' => ['table'=>'comments','roles'=>['pelajar','admin'],'title'=>'Komentar','fields'=>['discussion_id'=>'ID diskusi','body'=>'Isi komentar']],
        'ulasan' => ['table'=>'reviews','roles'=>['pelajar','admin'],'title'=>'Ulasan dan rating','fields'=>['program_type'=>'Jenis program','program_id'=>'ID program','rating'=>'Rating (1-5)','body'=>'Ulasan']],
        'pengumuman' => ['table'=>'announcements','roles'=>['admin','institusi','pelajar'],'title'=>'Pengumuman','fields'=>['title'=>'Judul','body'=>'Isi','audience'=>'Audiens (all/pelajar/institusi)']],
        'laporan' => ['table'=>'reports','roles'=>['admin','pelajar','institusi'],'title'=>'Laporan konten','fields'=>['content_type'=>'Jenis konten','content_id'=>'ID konten','category'=>'Kategori laporan','description'=>'Deskripsi']],
    ];

    public function index()
    {
        $cards = collect($this->modules)
            ->filter(fn ($module) => in_array(auth()->user()->role, $module['roles'], true))
            ->reject(fn ($module, $key) => $key === 'keterampilan' || (auth()->user()->isAdmin() && in_array($key, ['institusi', 'kategori'], true)));
        $announcementQuery = Announcement::with(['institution', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        if (! auth()->user()->isAdmin()) {
            $announcementQuery->whereIn('audience', ['all', auth()->user()->role]);
            if (auth()->user()->role === 'pelajar') {
                $this->scopeStudentAnnouncementSources($announcementQuery, auth()->id());
            }
        }

        $latestAnnouncements = $announcementQuery
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $user = auth()->user();
        $currentBootcamps = $this->dashboardPrograms('bootcamp', $user);
        $currentCourses = $this->dashboardPrograms('course', $user);
        $categories = DB::table('categories')->where('status', 'active')->orderBy('name')->get(['id', 'name']);
        $institutionsList = $user->isAdmin()
            ? DB::table('institutions')->orderBy('name')->get(['id', 'name', 'verification_status'])
            : collect();
        $canCreateProgram = $user->isAdmin() || ($user->isInstitution() && optional($user->institution)->verification_status === 'approved');

        return view('dashboard', compact('cards', 'latestAnnouncements', 'currentBootcamps', 'currentCourses', 'categories', 'institutionsList', 'canCreateProgram'));
    }

    private function dashboardPrograms(string $type, $user, ?int $limit = 8)
    {
        $table = $type === 'bootcamp' ? 'bootcamps' : 'courses';
        $query = DB::table($table)
            ->join('institutions', 'institutions.id', '=', $table.'.institution_id')
            ->leftJoin('categories', 'categories.id', '=', $table.'.category_id')
            ->select($table.'.*', 'institutions.name as institution_name', 'categories.name as category_name')
            ->where($table.'.status', 'published');

        if ($user->isInstitution()) {
            $query->where($table.'.institution_id', optional($user->institution)->id ?? 0);
        } elseif ($user->role === 'pelajar') {
            $ids = DB::table('enrollments')
                ->where('user_id', $user->id)
                ->where('program_type', $type)
                ->where('status', 'active')
                ->pluck('program_id');
            $query->whereIn($table.'.id', $ids);
        }

        $programs = $query->orderByDesc($table.'.updated_at')
            ->when($limit !== null, fn ($q) => $q->limit($limit))
            ->get();
        if ($programs->isEmpty()) {
            return $programs;
        }

        $programIds = $programs->pluck('id');
        $materials = DB::table('materials')
            ->where('program_type', $type)
            ->whereIn('program_id', $programIds)
            ->get(['id', 'program_id', 'section_number']);

        $completedMaterialIds = $user->role === 'pelajar' && $materials->isNotEmpty()
            ? DB::table('material_progress')
                ->where('user_id', $user->id)
                ->where('completed', true)
                ->whereIn('material_id', $materials->pluck('id'))
                ->pluck('material_id')
                ->flip()
            : collect();

        $groupedMaterials = $materials->groupBy('program_id');
        foreach ($programs as $program) {
            $programMaterials = $groupedMaterials->get($program->id, collect());
            $program->material_count = $programMaterials->count();
            $program->section_count = $programMaterials->pluck('section_number')->unique()->count();
            $program->completed_count = $user->role === 'pelajar'
                ? $programMaterials->filter(fn ($m) => $completedMaterialIds->has($m->id))->count()
                : 0;
            $program->progress_percent = $program->material_count > 0
                ? (int) round(($program->completed_count / $program->material_count) * 100)
                : 0;
        }

        return $programs;
    }

    public function showBootcamp(int $id)
    {
        return $this->showProgram('bootcamp', $id);
    }

    public function showCourse(int $id)
    {
        return $this->showProgram('course', $id);
    }

    private function showProgram(string $type, int $id)
    {
        $program = $this->accessibleProgram($type, $id);
        $user = auth()->user();
        $materials = DB::table('materials')
            ->where('program_type', $type)
            ->where('program_id', $id)
            ->orderBy('section_number')
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $isOwner = $user->isAdmin() || ($user->isInstitution() && $program->institution_id === (optional($user->institution)->id ?? 0));
        $canManage = $user->isAdmin() || ($isOwner && optional($user->institution)->verification_status === 'approved');
        $progress = DB::table('material_progress')
            ->where('user_id', $user->id)
            ->whereIn('material_id', $materials->pluck('id'))
            ->get()
            ->keyBy('material_id');

        $previousCompleted = true;
        foreach ($materials as $material) {
            $material->is_completed = (bool) ($progress[$material->id]->completed ?? false);
            $material->is_unlocked = $isOwner || $type !== 'bootcamp' || $previousCompleted;
            $previousCompleted = $material->is_completed;
        }

        $sections = $materials->groupBy(fn ($item) => (int) ($item->section_number ?? 1));
        $totalCount = $materials->count();
        $completedCount = $materials->where('is_completed', true)->count();
        $progressPercent = $totalCount > 0 ? (int) round(($completedCount / $totalCount) * 100) : 0;
        $nextMaterial = $materials->first(fn ($m) => $m->is_unlocked && ! $m->is_completed);

        $participants = $isOwner
            ? DB::table('enrollments')
                ->join('users', 'users.id', '=', 'enrollments.user_id')
                ->where('enrollments.program_type', $type)
                ->where('enrollments.program_id', $id)
                ->where('enrollments.status', 'active')
                ->orderBy('users.name')
                ->get(['users.id', 'users.name', 'users.email', 'enrollments.enrolled_at'])
                ->map(function ($participant) use ($materials, $totalCount) {
                    $done = $totalCount > 0
                        ? DB::table('material_progress')
                            ->where('user_id', $participant->id)
                            ->where('completed', true)
                            ->whereIn('material_id', $materials->pluck('id'))
                            ->count()
                        : 0;
                    $participant->completed_count = $done;
                    $participant->progress_percent = $totalCount > 0 ? (int) round(($done / $totalCount) * 100) : 0;
                    return $participant;
                })
            : collect();

        $participantCount = $isOwner
            ? $participants->count()
            : DB::table('enrollments')
                ->where('program_type', $type)
                ->where('program_id', $id)
                ->where('status', 'active')
                ->count();

        return view('bootcamp.show', [
            'bootcamp' => $program,
            'program' => $program,
            'programType' => $type,
            'sections' => $sections,
            'isOwner' => $isOwner,
            'canManage' => $canManage,
            'participants' => $participants,
            'participantCount' => $participantCount,
            'totalCount' => $totalCount,
            'completedCount' => $completedCount,
            'progressPercent' => $progressPercent,
            'nextMaterial' => $nextMaterial,
            'navCourses' => $this->dashboardPrograms('course', $user, 50),
            'navBootcamps' => $this->dashboardPrograms('bootcamp', $user, 50),
        ]);
    }

    public function storeBootcampMaterial(Request $request, int $id)
    {
        return $this->storeProgramMaterial($request, 'bootcamp', $id);
    }

    public function storeCourseMaterial(Request $request, int $id)
    {
        return $this->storeProgramMaterial($request, 'course', $id);
    }

    private function storeProgramMaterial(Request $request, string $type, int $id)
    {
        $program = $this->manageableProgram($type, $id);
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'nullable|string|max:50000',
            'section_number' => 'required|integer|min:1|max:1000',
            'section_title' => 'required|string|max:120',
            'position' => 'nullable|integer|min:0',
            'source_url' => 'nullable|url|max:2048',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt,csv,mp4,webm,mov,m4v|max:51200',
            'video' => 'nullable|file|mimes:mp4,webm,mov,m4v,mkv,avi|max:102400',
        ]);
        abort_unless(
            trim((string) ($data['body'] ?? '')) !== ''
            || $request->hasFile('attachment')
            || $request->hasFile('video')
            || ! empty($data['source_url']),
            422,
            'Isi materi, tautan, video, atau berkas wajib diisi.'
        );
        $this->saveProgramMedia($request, $data);
        $data['position'] = (int) ($data['position'] ?? 0);
        DB::table('materials')->insert($data + [
            'program_type' => $type,
            'program_id' => $program->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function completeBootcampMaterial(int $id, int $material)
    {
        return $this->completeProgramMaterial('bootcamp', $id, $material);
    }

    public function completeCourseMaterial(int $id, int $material)
    {
        return $this->completeProgramMaterial('course', $id, $material);
    }

    private function completeProgramMaterial(string $type, int $id, int $material)
    {
        abort_unless(auth()->user()->role === 'pelajar', 403);
        $this->accessibleProgram($type, $id);
        $record = Material::where('program_type', $type)->where('program_id', $id)->findOrFail($material);
        abort_unless($record->canBeViewedBy(auth()->user()), 403, 'Selesaikan materi sebelumnya terlebih dahulu.');

        MaterialProgress::updateOrCreate(
            ['user_id' => auth()->id(), 'material_id' => $record->id],
            ['percent' => 100, 'completed' => true],
        );

        return back()->with('success', $type === 'bootcamp'
            ? 'Materi ditandai selesai. Materi berikutnya sekarang terbuka.'
            : 'Materi ditandai selesai.');
    }

    public function updateBootcampMaterial(Request $request, int $id, int $material)
    {
        return $this->updateProgramMaterial($request, 'bootcamp', $id, $material);
    }

    public function updateCourseMaterial(Request $request, int $id, int $material)
    {
        return $this->updateProgramMaterial($request, 'course', $id, $material);
    }

    private function updateProgramMaterial(Request $request, string $type, int $id, int $material)
    {
        $this->manageableProgram($type, $id);
        $row = DB::table('materials')->where('id', $material)->where('program_type', $type)->where('program_id', $id)->firstOrFail();
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'nullable|string|max:50000',
            'section_number' => 'required|integer|min:1|max:1000',
            'section_title' => 'required|string|max:120',
            'position' => 'nullable|integer|min:0',
            'source_url' => 'nullable|url|max:2048',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt,csv,mp4,webm,mov,m4v|max:51200',
            'video' => 'nullable|file|mimes:mp4,webm,mov,m4v,mkv,avi|max:102400',
            'remove_attachment' => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ]);
        $hasExistingAttachment = ! empty($row->file_path) && ! $request->boolean('remove_attachment');
        $hasExistingVideo = ! empty($row->video_path) && ! $request->boolean('remove_video');
        abort_unless(
            trim((string) ($data['body'] ?? '')) !== ''
            || $request->hasFile('attachment')
            || $request->hasFile('video')
            || ! empty($data['source_url'])
            || $hasExistingAttachment
            || $hasExistingVideo,
            422,
            'Isi materi, tautan, video, atau berkas wajib diisi.'
        );
        $this->saveProgramMedia($request, $data, $row);
        $data['position'] = (int) ($data['position'] ?? 0);
        DB::table('materials')->where('id', $material)->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroyBootcampMaterial(int $id, int $material)
    {
        return $this->destroyProgramMaterial('bootcamp', $id, $material);
    }

    public function destroyCourseMaterial(int $id, int $material)
    {
        return $this->destroyProgramMaterial('course', $id, $material);
    }

    private function destroyProgramMaterial(string $type, int $id, int $material)
    {
        $this->manageableProgram($type, $id);
        $row = DB::table('materials')->where('id', $material)->where('program_type', $type)->where('program_id', $id)->firstOrFail();
        if ($row->file_path) Storage::disk('local')->delete($row->file_path);
        if (! empty($row->video_path)) Storage::disk('local')->delete($row->video_path);
        DB::table('materials')->where('id', $material)->delete();

        return back()->with('success', 'Materi pembelajaran berhasil dihapus.');
    }

    public function downloadMaterial(Request $request, int $id)
    {
        $material = DB::table('materials')->where('id', $id)->firstOrFail();
        $kind = $request->query('kind') === 'video' ? 'video' : 'file';
        $path = $kind === 'video' ? ($material->video_path ?? null) : ($material->file_path ?? null);
        $name = $kind === 'video' ? ($material->video_name ?? null) : ($material->file_name ?? null);
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $programTable = $material->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($programTable)->find($material->program_id);
        abort_unless($program, 404);
        $user = auth()->user();
        $allowed = $user->isAdmin()
            || ($user->isInstitution() && $program->institution_id === (optional($user->institution)->id ?? 0))
            || ($user->role === 'pelajar' && $program->status === 'published' && DB::table('enrollments')->where('user_id', $user->id)->where('program_type', $material->program_type)->where('program_id', $material->program_id)->where('status', 'active')->exists());
        abort_unless($allowed, 403);
        if ($user->role === 'pelajar' && $material->program_type === 'bootcamp') {
            abort_unless(Material::findOrFail($id)->canBeViewedBy($user), 403, 'Selesaikan materi sebelumnya terlebih dahulu.');
        }

        $downloadName = $name ?: basename($path);
        if ($request->boolean('inline')) {
            return response()->file(Storage::disk('local')->path($path), [
                'Content-Disposition' => 'inline; filename="'.addslashes($downloadName).'"',
            ]);
        }

        return Storage::disk('local')->download($path, $downloadName);
    }

    private function accessibleProgram(string $type, int $id): object
    {
        $table = $type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($table)
            ->join('institutions', 'institutions.id', '=', $table.'.institution_id')
            ->leftJoin('categories', 'categories.id', '=', $table.'.category_id')
            ->select($table.'.*', 'institutions.name as institution_name', 'categories.name as category_name')
            ->where($table.'.id', $id)
            ->firstOrFail();

        $user = auth()->user();
        $allowed = $user->isAdmin()
            || ($user->isInstitution() && $program->institution_id === (optional($user->institution)->id ?? 0))
            || ($user->role === 'pelajar' && $program->status === 'published' && DB::table('enrollments')->where('user_id', $user->id)->where('program_type', $type)->where('program_id', $id)->where('status', 'active')->exists());
        abort_unless($allowed, 403, 'Anda harus terdaftar atau menjadi pengelola program ini.');

        return $program;
    }

    private function manageableProgram(string $type, int $id): object
    {
        $table = $type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($table)->where('id', $id)->firstOrFail();
        $user = auth()->user();
        abort_unless(
            $user->isAdmin() || ($user->isInstitution() && $program->institution_id === (optional($user->institution)->id ?? 0)),
            403,
            'Materi hanya dapat dikelola admin atau institusi pemilik program.'
        );
        if ($user->isInstitution()) {
            abort_unless(optional($user->institution)->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin.');
        }

        return $program;
    }

    private function saveProgramMedia(Request $request, array &$data, ?object $old = null): void
    {
        $removeAttachment = $request->boolean('remove_attachment');
        $removeVideo = $request->boolean('remove_video');
        unset($data['attachment'], $data['video'], $data['remove_attachment'], $data['remove_video']);

        if ($request->hasFile('attachment')) {
            if ($old && $old->file_path) Storage::disk('local')->delete($old->file_path);
            $file = $request->file('attachment');
            $data['file_path'] = $file->store('materials', 'local');
            $data['file_name'] = $file->getClientOriginalName();
        } elseif ($removeAttachment && $old && $old->file_path) {
            Storage::disk('local')->delete($old->file_path);
            $data['file_path'] = null;
            $data['file_name'] = null;
        }

        if ($request->hasFile('video')) {
            if ($old && ! empty($old->video_path)) Storage::disk('local')->delete($old->video_path);
            $video = $request->file('video');
            $data['video_path'] = $video->store('materials/videos', 'local');
            $data['video_name'] = $video->getClientOriginalName();
        } elseif ($removeVideo && $old && ! empty($old->video_path)) {
            Storage::disk('local')->delete($old->video_path);
            $data['video_path'] = null;
            $data['video_name'] = null;
        }
    }

    public function profile()
    {
        $user = auth()->user();
        $institution = $user->isInstitution() ? $user->institution : null;
        $skills = $user->role === 'pelajar'
            ? DB::table('skills')->where('user_id', $user->id)->orderBy('name')->get()
            : collect();

        return view('profile', compact('institution', 'skills'));
    }

    public function profilePhoto()
    {
        $path = auth()->user()->profile_photo_path;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, null, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Thu, 01 Jan 1970 00:00:00 GMT',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'headline' => 'nullable|string|max:180',
            'bio' => 'nullable|string|max:5000',
            'profile_public' => 'nullable|boolean',
            'certificates_public' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_photo' => 'nullable|boolean',
        ]);
        $user = auth()->user();
        $oldPhotoPath = $user->profile_photo_path;
        $photo = $data['photo'] ?? null;
        unset($data['photo'], $data['remove_photo']);

        if ($photo) {
            $data['profile_photo_path'] = $photo->store('profile-photos', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $data['profile_photo_path'] = null;
        }

        if ($user->isAdmin()) {
            $data['profile_public'] = false;
            $data['certificates_public'] = false;
        } else {
            $data['profile_public'] = $request->boolean('profile_public');
            $data['certificates_public'] = $request->boolean('certificates_public');
        }
        $user->update($data);

        if ($oldPhotoPath && $oldPhotoPath !== $user->profile_photo_path) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateInstitutionProfile(Request $request)
    {
        abort_unless(auth()->user()->isInstitution(), 403);
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'website' => 'nullable|url|max:255',
            'profile_public' => 'nullable|boolean',
            'certificates_public' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_photo' => 'nullable|boolean',
        ]);
        $user = auth()->user();
        $oldPhotoPath = $user->profile_photo_path;
        $photo = $data['photo'] ?? null;
        unset($data['photo'], $data['remove_photo']);

        if ($photo) {
            $user->profile_photo_path = $photo->store('profile-photos', 'public');
            $user->save();
        } elseif ($request->boolean('remove_photo')) {
            $user->profile_photo_path = null;
            $user->save();
        }

        if ($oldPhotoPath && $oldPhotoPath !== $user->profile_photo_path) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $data['profile_public'] = $request->boolean('profile_public');
        $data['certificates_public'] = $request->boolean('certificates_public');
        $institution = DB::table('institutions')->where('user_id', auth()->id())->first();
        abort_unless($institution, 404);
        DB::table('institutions')->where('id', $institution->id)->update($data + ['updated_at' => now()]);
        return back()->with('success', 'Profil institusi berhasil diperbarui.');
    }

    public function publicProfile(int $id)
    {
        $user = DB::table('users')->where('id', $id)->where('role', 'pelajar')->where('profile_public', true)->first();
        abort_unless($user, 404);
        $skills = DB::table('skills')->where('user_id', $id)->orderBy('name')->get();
        $certificates = $user->certificates_public
            ? DB::table('certificates')
                ->leftJoin('courses', fn ($join) => $join
                    ->on('courses.id', '=', 'certificates.program_id')
                    ->where('certificates.program_type', 'course'))
                ->leftJoin('bootcamps', fn ($join) => $join
                    ->on('bootcamps.id', '=', 'certificates.program_id')
                    ->where('certificates.program_type', 'bootcamp'))
                ->where('certificates.user_id', $id)
                ->whereNull('certificates.revoked_at')
                ->orderByDesc('certificates.issued_at')
                ->select('certificates.*', DB::raw('COALESCE(courses.title, bootcamps.title) as program_title'))
                ->get()
            : collect();
        return view('public-profile', compact('user', 'skills', 'certificates'));
    }

    public function publicProfilePhoto(int $id)
    {
        $user = DB::table('users')->where('id', $id)->where('role', 'pelajar')->where('profile_public', true)->first();
        abort_unless($user, 404);
        abort_unless($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path), 404);

        return Storage::disk('public')->response($user->profile_photo_path, null, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Thu, 01 Jan 1970 00:00:00 GMT',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function publicInstitution(int $id)
    {
        $institution = DB::table('institutions')->where('id', $id)->where('profile_public', true)->where('verification_status', 'approved')->first();
        abort_unless($institution, 404);
        $courses = DB::table('courses')->where('institution_id', $id)->where('status', 'published')->get();
        $bootcamps = DB::table('bootcamps')->where('institution_id', $id)->where('status', 'published')->get();
        $certificates = collect();
        if ($institution->certificates_public) {
            $courseIds = $courses->pluck('id');
            $bootcampIds = $bootcamps->pluck('id');
            $certificates = DB::table('certificates')
                ->join('users', 'users.id', '=', 'certificates.user_id')
                ->where('users.certificates_public', true)
                ->whereNull('certificates.revoked_at')
                ->where(fn ($q) => $q
                    ->where(fn ($a) => $a->where('certificates.program_type', 'course')->whereIn('certificates.program_id', $courseIds))
                    ->orWhere(fn ($a) => $a->where('certificates.program_type', 'bootcamp')->whereIn('certificates.program_id', $bootcampIds)))
                ->select('certificates.verification_code', 'certificates.program_type', 'certificates.program_id', 'certificates.issued_at')
                ->get();
        }
        return view('public-institution', compact('institution', 'courses', 'bootcamps', 'certificates'));
    }

    public function show(string $module)
    {
        $config = $this->config($module);
        abort_unless(in_array(auth()->user()->role, $config['roles'], true), 403);
        if ($module === 'pengumuman') {
            $user = auth()->user();
            $rows = $this->announcementQueryForCurrentUser()->latest('announcements.id')->limit(100)->get();
            $canCreateAnnouncement = $user->isAdmin()
                || ($user->isInstitution() && optional($user->institution)->verification_status === 'approved');
            $announcementPrograms = $user->isInstitution() && $user->institution
                ? $this->announcementProgramsForInstitution($user->institution->id)
                : collect();

            return view('pengumuman', compact('user', 'rows', 'canCreateAnnouncement', 'announcementPrograms'));
        }
        if ($module === 'keterampilan') {
            return redirect()->route('profile.edit');
        }
        if ($module === 'pendaftaran') {
            $user = auth()->user();
            $rows = $this->queryFor($config)
                ->leftJoin('users', 'users.id', '=', 'enrollments.user_id')
                ->leftJoin('courses', function ($join) {
                    $join->on('courses.id', '=', 'enrollments.program_id')->where('enrollments.program_type', '=', 'course');
                })
                ->leftJoin('bootcamps', function ($join) {
                    $join->on('bootcamps.id', '=', 'enrollments.program_id')->where('enrollments.program_type', '=', 'bootcamp');
                })
                ->leftJoin('institutions as course_institutions', 'course_institutions.id', '=', 'courses.institution_id')
                ->leftJoin('institutions as bootcamp_institutions', 'bootcamp_institutions.id', '=', 'bootcamps.institution_id')
                ->select(
                    'enrollments.*',
                    'users.name as participant_name',
                    DB::raw("COALESCE(courses.title, bootcamps.title) as program_title"),
                    DB::raw("COALESCE(course_institutions.name, bootcamp_institutions.name) as institution_name")
                )
                ->latest('enrollments.id')->limit(100)->get();
            $availableCourses = DB::table('courses')
                ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
                ->where('courses.status', 'published')
                ->orderBy('courses.title')
                ->get(['courses.id', 'courses.title', 'institutions.name as institution_name']);
            $availableBootcamps = DB::table('bootcamps')
                ->join('institutions', 'institutions.id', '=', 'bootcamps.institution_id')
                ->where('bootcamps.status', 'published')
                ->orderBy('bootcamps.title')
                ->get(['bootcamps.id', 'bootcamps.title', 'institutions.name as institution_name']);
            $activeCount = $rows->where('status', 'active')->count();

            return view('pendaftaran', compact('user', 'rows', 'availableCourses', 'availableBootcamps', 'activeCount'));
        }
        if ($module === 'laporan') {
            $user = auth()->user();
            $reportQuery = Report::query()->with(['reporter:id,name,email', 'handler:id,name']);
            if (! $user->isAdmin()) {
                $reportQuery->where('user_id', $user->id);
            }

            $rows = $reportQuery->latest('created_at')->get();
            $reportTitleTables = [
                'course' => 'courses', 'courses' => 'courses',
                'bootcamp' => 'bootcamps', 'bootcamps' => 'bootcamps',
                'material' => 'materials', 'materials' => 'materials',
                'announcement' => 'announcements', 'announcements' => 'announcements',
                'discussion' => 'discussions', 'discussions' => 'discussions',
                'comment' => 'comments', 'comments' => 'comments',
            ];
            foreach ($rows->groupBy(fn (Report $report) => strtolower($report->content_type)) as $contentType => $reports) {
                $table = $reportTitleTables[$contentType] ?? null;
                if (! $table) continue;

                $ids = $reports->pluck('content_id')->unique();
                $titles = $table === 'comments'
                    ? DB::table('comments')->whereIn('id', $ids)->pluck('body', 'id')
                    : DB::table($table)->whereIn('id', $ids)->pluck('title', 'id');
                foreach ($reports as $report) {
                    $title = $titles[$report->content_id] ?? 'Konten sudah tidak tersedia';
                    $report->target_title = $table === 'comments' ? 'Komentar: ' . Str::limit($title, 100) : $title;
                }
            }

            $reportTargets = [];
            if (! $user->isAdmin()) {
                $reportTargets = [
                    'course' => ['label' => 'Kursus', 'items' => DB::table('courses')->where('status', 'published')->orderBy('title')->get(['id', 'title'])],
                    'bootcamp' => ['label' => 'Bootcamp', 'items' => DB::table('bootcamps')->where('status', 'published')->orderBy('title')->get(['id', 'title'])],
                    'material' => ['label' => 'Materi', 'items' => DB::table('materials')
                        ->where(fn ($query) => $query
                            ->where(fn ($course) => $course->where('program_type', 'course')->whereIn('program_id', DB::table('courses')->where('status', 'published')->select('id')))
                            ->orWhere(fn ($bootcamp) => $bootcamp->where('program_type', 'bootcamp')->whereIn('program_id', DB::table('bootcamps')->where('status', 'published')->select('id'))))
                        ->orderBy('title')->get(['id', 'title'])],
                    'announcement' => ['label' => 'Pengumuman', 'items' => DB::table('announcements')->where('status', 'published')->orderBy('title')->get(['id', 'title'])],
                    'discussion' => ['label' => 'Diskusi forum', 'items' => DB::table('discussions')->where('status', 'visible')->orderBy('title')->get(['id', 'title'])],
                    'comment' => ['label' => 'Komentar forum', 'items' => DB::table('comments')
                        ->join('discussions', 'discussions.id', '=', 'comments.discussion_id')
                        ->where('discussions.status', 'visible')->orderBy('comments.id')
                        ->get(['comments.id', 'comments.body'])->map(fn ($comment) => (object) ['id' => $comment->id, 'title' => 'Komentar: ' . Str::limit($comment->body, 100)])],
                ];
            }

            $prefillTargetType = request()->query('target_type');
            $requestedTargetId = filter_var(request()->query('target_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $prefillTargetId = null;
            $prefillTargetTitle = null;
            if (is_string($prefillTargetType) && isset($reportTargets[$prefillTargetType]) && $requestedTargetId !== false) {
                $prefillTarget = collect($reportTargets[$prefillTargetType]['items'])
                    ->first(fn ($target) => (int) $target->id === (int) $requestedTargetId);
                if ($prefillTarget) {
                    $prefillTargetId = (int) $prefillTarget->id;
                    $prefillTargetTitle = $prefillTarget->title;
                } else {
                    $prefillTargetType = null;
                }
            } else {
                $prefillTargetType = null;
            }

            return view('laporan', compact('user', 'rows', 'reportTargets', 'prefillTargetType', 'prefillTargetId', 'prefillTargetTitle'));
        }
        $reportContentOptions = ['course' => collect(), 'bootcamp' => collect(), 'material' => collect(), 'announcement' => collect()];
        $reportContentTitles = [];
        $reportStats = [];
        $reportFilters = [];
        if ($module === 'laporan') {
            $reportFilters = request()->validate([
                'status' => ['nullable', 'in:pending,under_review,resolved,dismissed'],
                'category' => ['nullable', 'in:inappropriate,spam,plagiarism,misleading,other'],
                'priority' => ['nullable', 'in:low,medium,high,critical'],
            ]);

            $reportQuery = Report::query()->with(['reporter:id,name,email', 'handler:id,name']);
            if (auth()->user()->isAdmin()) {
                $statusCounts = Report::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
                foreach (['pending', 'under_review', 'resolved', 'dismissed'] as $status) {
                    $reportStats[$status] = (int) ($statusCounts[$status] ?? 0);
                }
                foreach ($reportFilters as $field => $value) {
                    if ($value !== null && $value !== '') {
                        $reportQuery->where($field, $value);
                    }
                }
            } else {
                $reportQuery->where('user_id', auth()->id());
                $reportContentOptions = [
                    'course' => DB::table('courses')->where('status', 'published')->orderBy('title')->get(['id', 'title']),
                    'bootcamp' => DB::table('bootcamps')->where('status', 'published')->orderBy('title')->get(['id', 'title']),
                    'material' => DB::table('materials')
                        ->where(fn ($query) => $query
                            ->where(fn ($course) => $course->where('program_type', 'course')->whereIn('program_id', DB::table('courses')->where('status', 'published')->select('id')))
                            ->orWhere(fn ($bootcamp) => $bootcamp->where('program_type', 'bootcamp')->whereIn('program_id', DB::table('bootcamps')->where('status', 'published')->select('id'))))
                        ->orderBy('title')->get(['id', 'title']),
                    'announcement' => DB::table('announcements')->where('status', 'published')->orderBy('title')->get(['id', 'title']),
                ];
            }

            $rows = $reportQuery->latest('created_at')->limit(100)->get();
            $reportTables = [
                'course' => 'courses', 'courses' => 'courses',
                'bootcamp' => 'bootcamps', 'bootcamps' => 'bootcamps',
                'material' => 'materials', 'materials' => 'materials',
                'announcement' => 'announcements', 'announcements' => 'announcements',
            ];
            foreach ($rows->groupBy(fn (Report $report) => strtolower($report->content_type)) as $contentType => $reports) {
                $table = $reportTables[$contentType] ?? null;
                if (! $table) {
                    continue;
                }
                $titles = DB::table($table)->whereIn('id', $reports->pluck('content_id')->unique())->pluck('title', 'id');
                foreach ($reports as $report) {
                    $reportContentTitles[$report->id] = $titles[$report->content_id] ?? null;
                }
            }
        } else {
            $rows = ($module === 'pengumuman' ? $this->announcementQueryForCurrentUser() : $this->queryFor($config))->latest('id')->limit(100)->get();
        }
        $quizQuestions = $module === 'kuis' ? DB::table('questions')->orderBy('id')->get()->groupBy('quiz_id') : collect();
        $categories = array_key_exists('category_id', $config['fields'] ?? [])
            ? DB::table('categories')->orderBy('name')->get()
            : collect();
        $institutionsList = in_array($module, ['kursus', 'bootcamp'], true) && auth()->user()->isAdmin()
            ? DB::table('institutions')->orderBy('name')->get(['id', 'name', 'verification_status'])
            : collect();
        $canCreate = in_array(auth()->user()->role, $config['roles'], true) && !in_array(auth()->user()->role, ['pelajar'], true) && !in_array($module, ['akun', 'institusi'], true);
        if (in_array($module, ['keterampilan', 'catatan', 'forum', 'komentar', 'ulasan', 'bookmark', 'progres'])) {
            $canCreate = true;
        }
        if ($module === 'laporan') {
            $canCreate = ! auth()->user()->isAdmin();
        }
        if (in_array($module, ['pendaftaran', 'sertifikat', 'pengumuman'])) {
            $canCreate = auth()->user()->isAdmin() || in_array(auth()->user()->role, ['institusi'], true);
        }
        if (isset(self::DEDICATED_MODULES[$module])) {
            $canCreate = false;
        }
        return view('module', compact('module', 'config', 'rows', 'canCreate', 'quizQuestions', 'categories', 'institutionsList', 'reportContentOptions', 'reportContentTitles', 'reportStats', 'reportFilters'));
    }

    public function showAnnouncements()
    {
        return $this->show('pengumuman');
    }

    public function showAnnouncement(int $id)
    {
        $this->authorizeModule('pengumuman');
        $user = auth()->user();
        $announcement = $this->announcementDetailQueryForCurrentUser()->where('announcements.id', $id)->firstOrFail();
        $relatedAnnouncements = $this->announcementDetailQueryForCurrentUser()
            ->where('announcements.id', '<>', $announcement->id)
            ->orderByDesc('announcements.published_at')
            ->limit(3)
            ->get();

        $ctaUrl = null;
        $ctaLabel = null;
        $ctaProgramType = null;
        $ctaProgramId = null;
        $ctaIsLearning = false;
        $hasProgramLink = ! empty($announcement->program_id)
            && in_array($announcement->program_type, ['course', 'bootcamp'], true);
        $announcementText = $announcement->title . ' ' . $announcement->body;
        $mentionsLearning = preg_match(
            '/\b(kursus|bootcamp|kelas|materi|pendaftaran|open\s+registration)\b/iu',
            $announcementText
        ) === 1;
        $hasInstitutionSource = ! empty($announcement->institution_id) || $announcement->type === 'institution';
        $showRegistrationCta = $user->role === 'pelajar' && ($hasProgramLink || $hasInstitutionSource || $mentionsLearning);
        $isLearningActivity = preg_match('/\b(kelas|materi|selamat\s+datang\s+di\s+kelas)\b/iu', $announcementText) === 1;

        if ($showRegistrationCta) {
            if ($hasProgramLink) {
                $ctaProgramType = $announcement->program_type;
                $ctaProgramId = (int) $announcement->program_id;
                $ctaUrl = '/pendaftaran';
                $ctaLabel = $ctaProgramType === 'bootcamp' ? 'Daftar Bootcamp Ini →' : 'Daftar Kursus Ini →';
                $isAlreadyEnrolled = DB::table('enrollments')
                    ->where('user_id', $user->id)
                    ->where('program_type', $ctaProgramType)
                    ->where('program_id', $ctaProgramId)
                    ->where('status', 'active')
                    ->exists();

                if ($isAlreadyEnrolled) {
                    $ctaUrl = $ctaProgramType === 'bootcamp' ? "/bootcamp/{$ctaProgramId}" : "/course/{$ctaProgramId}";
                    $ctaLabel = $isLearningActivity ? 'Mulai Belajar / Lihat Kursus →' : 'Lanjut Belajar →';
                    $ctaIsLearning = true;
                    $ctaProgramType = null;
                    $ctaProgramId = null;
                }
            } else {
                $ctaUrl = '/modul/pendaftaran';
                $ctaIsLearning = $isLearningActivity;
                $ctaLabel = $ctaIsLearning ? 'Mulai Belajar / Lihat Kursus →' : 'Daftar Kursus / Bootcamp →';
            }
        }

        return view('pengumuman-detail', [
            'user' => $user,
            'announcement' => $announcement,
            'relatedAnnouncements' => $relatedAnnouncements,
            'ctaUrl' => $ctaUrl,
            'ctaLabel' => $ctaLabel,
            'ctaProgramType' => $ctaProgramType,
            'ctaProgramId' => $ctaProgramId,
            'ctaIsLearning' => $ctaIsLearning,
            'showRegistrationCta' => $showRegistrationCta,
        ]);
    }

    public function store(Request $request, string $module)
    {
        $this->abortIfDedicatedModule($module);
        abort_if($module === 'soal', 405);
        $config = $this->config($module);
        abort_if($module === 'akun', 405);
        abort_unless(in_array(auth()->user()->role, $config['roles'], true), 403);
        if ($module === 'sertifikat') abort_unless(auth()->user()->isAdmin(),403,'Hanya admin yang dapat menerbitkan sertifikat.');
        if ($module === 'pengumuman') return $this->storeAnnouncement($request);
        if ($module === 'laporan') return $this->storeReport($request);
        $rules = $this->rules($module);
        if (auth()->user()->isInstitution() && in_array($module, ['kursus', 'bootcamp'], true)) {
            unset($rules['institution_id']);
        }
        $data = $request->validate($rules);

        if ($module === 'akun') {
            $data['email'] = strtolower($data['email']);
            abort_if(DB::table('users')->where('email', $data['email'])->exists(), 422, 'Email sudah digunakan.');
        }
        if ($module === 'soal') {
            $data['options'] = array_values(array_filter(array_map('trim', explode('|', $data['options']))));
            abort_unless(isset($data['options'][$data['correct_option']]), 422, 'Nomor jawaban benar harus sesuai jumlah pilihan.');
            if (auth()->user()->isInstitution()) {
                $this->assertOwnedQuiz($data['quiz_id']);
            }
        }
        if ($module === 'keterampilan') {
            abort_if(DB::table('skills')->where('user_id', auth()->id())->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])->exists(), 422, 'Keterampilan tersebut sudah ada di profil Anda.');
        }
        if (in_array($module, ['kursus', 'bootcamp', 'materi', 'kuis', 'pengumuman']) && auth()->user()->isInstitution()) {
            $institution = auth()->user()->institution;
            abort_unless($institution && $institution->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin.');
            if (in_array($module, ['kursus','bootcamp'])) $data['institution_id'] = $institution->id;
            if ($module === 'materi' || $module === 'kuis') $this->assertOwnedProgram($data, $module);
            if ($module === 'pengumuman') $data['audience'] = 'all';
        }
        $table = $config['table'];
        if (in_array($table, ['skills','material_notes','discussions','comments','reviews','bookmarks','material_progress','reports','enrollments','announcements'])) $data['user_id'] = auth()->id();
        if ($module === 'institusi' && !auth()->user()->isAdmin()) { $data['user_id'] = auth()->id(); $data['verification_status'] = 'pending'; }
        if ($module === 'pendaftaran') { $data['user_id'] = auth()->id(); $data['enrolled_at'] = now(); }
        if ($module === 'sertifikat') {
            abort_unless(DB::table('enrollments')->where('user_id',$data['user_id'])->where('program_type',$data['program_type'])->where('program_id',$data['program_id'])->where('status','active')->exists(),422,'Pelajar harus terdaftar pada program.');
            $materialIds=DB::table('materials')->where('program_type',$data['program_type'])->where('program_id',$data['program_id'])->pluck('id');
            foreach(DB::table('quizzes')->whereIn('material_id',$materialIds)->get() as $quiz) {
                $best=(int) DB::table('quiz_attempts')->where('quiz_id',$quiz->id)->where('user_id',$data['user_id'])->max('score');
                abort_unless($best >= $quiz->passing_score,422,'Pelajar harus lulus semua kuis program sebelum sertifikat diterbitkan.');
            }
        }
        if (in_array($module, ['kursus', 'bootcamp'], true)) {
            $data['status'] = ! empty($data['status']) ? $data['status'] : 'draft';
            $data['passing_score'] = $data['passing_score'] ?? 70;
        }
        if ($module === 'materi') {
            $data['position'] = (int) ($data['position'] ?? 0);
            $data['section_number'] = (int) ($data['section_number'] ?? 1);
            $data['section_title'] = $data['section_title'] ?: 'Minggu / Modul '.$data['section_number'];
            abort_unless(
                trim((string) ($data['body'] ?? '')) !== ''
                || $request->hasFile('attachment')
                || $request->hasFile('video')
                || ! empty($data['source_url']),
                422,
                'Isi materi, tautan, video, atau berkas wajib diisi.'
            );
            $this->saveProgramMedia($request, $data);
        }
        if ($module === 'pengumuman') {
            $data['published_at'] = now();
            $data['type'] = auth()->user()->isInstitution() ? 'institution' : 'platform';
            $data['institution_id'] = auth()->user()->isInstitution() ? auth()->user()->institution?->id : null;
            $data['status'] = $data['published_at'] ? 'published' : 'draft';
        }
        DB::table($table)->insert($data + ['created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success', $config['title'].' berhasil disimpan.');
    }

    public function destroy(string $module, int $id)
    {
        $this->abortIfDedicatedModule($module);
        abort_if($module === 'soal', 405);
        $config = $this->config($module); $this->authorizeModule($module);
        if ($module === 'pengumuman') {
            return $this->destroyAnnouncement($id);
        }
        if ($module === 'institusi') abort_unless(auth()->user()->isAdmin(),403);
        if ($module === 'sertifikat') abort_unless(auth()->user()->isAdmin(),403);
        abort_if($module==='akun' && $id===auth()->id(),422,'Akun yang sedang digunakan tidak dapat dihapus.');
        $row = $this->queryFor($config)->where('id',$id)->firstOrFail();
        if (!auth()->user()->isAdmin()) {
            if (in_array($module, ['kursus', 'bootcamp'])) {
                abort_unless(auth()->user()->isInstitution(), 403);
                abort_unless(optional(auth()->user()->institution)->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin.');
            } elseif (in_array($module, ['materi', 'kuis', 'soal'])) {
                abort_unless(auth()->user()->isInstitution(), 403);
                abort_unless(optional(auth()->user()->institution)->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin.');
            } else {
                abort_unless(($row->user_id ?? null) === auth()->id(), 403);
            }
        }
        if ($module === 'pendaftaran' && auth()->user()->role === 'pelajar') {
            DB::table('enrollments')->where('id', $id)->update(['status' => 'cancelled', 'updated_at' => now()]);
            return back()->with('success', 'Pendaftaran dibatalkan.');
        }
        if ($module === 'sertifikat' && auth()->user()->isAdmin()) {
            DB::table('certificates')->where('id', $id)->update(['revoked_at' => now(), 'revocation_reason' => 'Dibatalkan admin', 'updated_at' => now()]);
        } else {
            if ($module === 'materi') {
                if (! empty($row->file_path)) Storage::disk('local')->delete($row->file_path);
                if (! empty($row->video_path)) Storage::disk('local')->delete($row->video_path);
            }
            if (in_array($module, ['kursus', 'bootcamp'], true)) {
                $programType = $module === 'bootcamp' ? 'bootcamp' : 'course';
                $programMaterials = DB::table('materials')->where('program_type', $programType)->where('program_id', $id)->get();
                foreach ($programMaterials as $item) {
                    if (! empty($item->file_path)) Storage::disk('local')->delete($item->file_path);
                    if (! empty($item->video_path)) Storage::disk('local')->delete($item->video_path);
                }
                DB::table('materials')->where('program_type', $programType)->where('program_id', $id)->delete();
            }
            DB::table($config['table'])->where('id', $id)->delete();
        }
        return back()->with('success', 'Data berhasil diproses.');
    }

    public function update(Request $request, string $module, int $id)
    {
        $this->abortIfDedicatedModule($module);
        abort_if($module === 'soal', 405);
        $config=$this->config($module); $this->authorizeModule($module);
        if ($module === 'pengumuman') return $this->updateAnnouncement($request, $id);
        if ($module === 'akun') {
            $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|unique:users,email,' . $id, 'role' => 'required|in:pelajar,institusi,admin']);
            DB::table('users')->where('id', $id)->update($data + ['updated_at' => now()]);
            return back()->with('success', 'Akun berhasil diperbarui.');
        }
        abort_unless(!in_array($module, ['sertifikat', 'pendaftaran', 'bookmark', 'progres', 'laporan']), 405);
        $row = $this->queryFor($config)->where('id', $id)->firstOrFail();
        if (!auth()->user()->isAdmin()) {
            if (in_array($module, ['kursus', 'bootcamp'])) {
                abort_unless(auth()->user()->isInstitution(), 403);
            } elseif (in_array($module, ['materi', 'kuis', 'soal'])) {
                abort_unless(auth()->user()->isInstitution(), 403);
            } else {
                abort_unless(($row->user_id ?? null) === auth()->id(), 403);
            }
        }
        if (auth()->user()->isInstitution() && in_array($module, ['materi', 'kuis', 'soal'])) {
            if ($module === 'materi') {
                $this->assertOwnedProgram(['program_type' => $row->program_type, 'program_id' => $row->program_id], $module);
            }
            if ($module === 'kuis') {
                $this->assertOwnedProgram(['material_id' => $row->material_id], $module);
            }
            if ($module === 'soal') {
                $this->assertOwnedQuiz($row->quiz_id);
            }
        }
        $rules = $this->rules($module);
        if (auth()->user()->isInstitution() && in_array($module, ['kursus', 'bootcamp'], true)) {
            unset($rules['institution_id']);
        }
        $data = $request->validate($rules);
        if ($module === 'soal') {
            $data['options'] = array_values(array_filter(array_map('trim', explode('|', $data['options']))));
            abort_unless(isset($data['options'][$data['correct_option']]), 422, 'Nomor jawaban benar harus sesuai jumlah pilihan.');
        }
        if ($module === 'keterampilan') {
            abort_if(DB::table('skills')->where('user_id', auth()->id())->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])->where('id', '<>', $id)->exists(), 422, 'Keterampilan tersebut sudah ada di profil Anda.');
        }
        if (in_array($module, ['kursus', 'bootcamp']) && auth()->user()->isInstitution()) {
            $inst = auth()->user()->institution;
            abort_unless($inst && $inst->verification_status === 'approved', 403);
            $data['institution_id'] = $inst->id;
        }
        if (in_array($module, ['kursus', 'bootcamp'], true)) {
            if (empty($data['status'])) {
                unset($data['status']);
            }
            if (! isset($data['passing_score']) || $data['passing_score'] === null) {
                unset($data['passing_score']);
            }
        }
        if ($module === 'materi') {
            $data['position'] = (int) ($data['position'] ?? $row->position ?? 0);
            $data['section_number'] = (int) ($data['section_number'] ?? $row->section_number ?? 1);
            $data['section_title'] = $data['section_title'] ?: ($row->section_title ?? 'Minggu / Modul '.$data['section_number']);
            abort_unless(
                trim((string) ($data['body'] ?? '')) !== ''
                || $request->hasFile('attachment')
                || $request->hasFile('video')
                || ! empty($data['source_url'])
                || ! empty($row->file_path)
                || ! empty($row->video_path),
                422,
                'Isi materi, tautan, video, atau berkas wajib diisi.'
            );
            $this->saveProgramMedia($request, $data, $row);
        }
        if (in_array($module, ['materi', 'kuis']) && auth()->user()->isInstitution()) {
            $this->assertOwnedProgram($data, $module);
        }
        DB::table($config['table'])->where('id', $id)->update($data + ['updated_at' => now()]);
        return back()->with('success', 'Perubahan berhasil disimpan.');
    }

    public function enroll(Request $request)
    {
        abort_unless(auth()->user()->role === 'pelajar', 403);
        $data = $request->validate(['program_type' => 'required|in:course,bootcamp', 'program_id' => 'required|integer']);
        $table = $data['program_type'] === 'course' ? 'courses' : 'bootcamps';
        $program = DB::table($table)->where('id', $data['program_id'])->where('status', 'published')->first();
        abort_unless($program, 404);
        DB::table('enrollments')->updateOrInsert(['user_id' => auth()->id(), 'program_type' => $data['program_type'], 'program_id' => $program->id], ['status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Pendaftaran berhasil.');
    }

    public function verifyCertificate(string $code)
    {
        $certificate = DB::table('certificates')->where('verification_code', $code)->first();
        return view('certificate', compact('certificate'));
    }

    public function verifyInstitution(Request $request, int $id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $data = $request->validate(['verification_status' => 'required|in:approved,rejected', 'verification_note' => 'nullable|string|max:2000']);
        DB::table('institutions')->where('id', $id)->update($data + ['updated_at' => now()]);
        return back()->with('success', 'Status verifikasi institusi diperbarui.');
    }

    public function updateReport(Request $request, int $id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $report = Report::findOrFail($id);
        $data = $request->validate([
            'status' => ['sometimes', 'in:pending,under_review'],
            'priority' => ['sometimes', 'in:low,medium,high,critical'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);
        abort_if($data === [], 422, 'Isi minimal satu field untuk diperbarui.');
        abort_unless(in_array($report->status, ['pending', 'under_review'], true), 409, 'Laporan yang sudah ditutup tidak dapat diperbarui.');

        app(ReportService::class)->updateByAdmin($report, auth()->user(), $data);

        return back()->with('success', 'Penanganan laporan berhasil diperbarui.');
    }

    public function resolveReport(Request $request, int $id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $report = Report::findOrFail($id);
        $data = $request->validate([
            'status' => ['sometimes', 'in:resolved,dismissed'],
            'resolution_action' => ['required_without:resolution_note', 'string', 'max:5000'],
            'resolution_note' => ['required_without:resolution_action', 'string', 'max:5000'],
            'dismissal_reason' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        if (($data['status'] ?? 'resolved') === 'dismissed') {
            $reason = $data['dismissal_reason'] ?? $data['resolution_note'] ?? $data['resolution_action'] ?? null;
            abort_if(! $reason, 422, 'Alasan penutupan wajib diisi.');
            app(ReportService::class)->dismiss($report, auth()->user(), $reason, $data['admin_notes'] ?? null);

            return back()->with('success', 'Laporan ditutup sebagai tidak terbukti.');
        }

        $action = $data['resolution_action'] ?? $data['resolution_note'];
        app(ReportService::class)->resolve($report, auth()->user(), $action, $data['admin_notes'] ?? null);

        return back()->with('success', 'Laporan berhasil diselesaikan.');
    }

    public function dismissReport(Request $request, int $id)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $report = Report::findOrFail($id);
        $data = $request->validate([
            'dismissal_reason' => ['required', 'string', 'max:5000'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        app(ReportService::class)->dismiss($report, auth()->user(), $data['dismissal_reason'], $data['admin_notes'] ?? null);

        return back()->with('success', 'Laporan ditutup sebagai tidak terbukti.');
    }

    private function storeReport(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['pelajar', 'institusi'], true), 403);
        $request->merge([
            'content_type' => $request->input('target_type', $request->input('content_type')),
            'content_id' => $request->input('target_id', $request->input('content_id')),
        ]);
        $data = $request->validate([
            'content_type' => ['required', 'in:course,bootcamp,material,announcement,discussion,comment'],
            'content_id' => ['required', 'integer', 'min:1'],
            'category' => ['required', 'in:inappropriate,spam,plagiarism,misleading,other'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        app(ReportService::class)->create(auth()->user(), $data);

        return back()->with('success', 'Laporan berhasil dikirim untuk ditinjau.');
    }

    public function submitQuiz(Request $request, int $quiz)
    {
        abort_unless(auth()->user()->role === 'pelajar', 403);
        $quizRow = DB::table('quizzes')->find($quiz);
        abort_unless($quizRow, 404);
        $material = DB::table('materials')->find($quizRow->material_id);
        $enrolled = DB::table('enrollments')->where('user_id', auth()->id())->where('program_id', $material->program_id)->where('program_type', $material->program_type)->exists();
        abort_unless($enrolled, 403, 'Daftar program terlebih dahulu.');
        $questions = DB::table('questions')->where('quiz_id', $quiz)->get();
        abort_if($questions->isEmpty(), 422, 'Kuis belum memiliki soal.');
        $answers = $request->input('answers', []);
        $points = 0;
        $max = 0;
        foreach ($questions as $q) {
            $max += $q->points;
            if ((int) ($answers[$q->id] ?? -1) === $q->correct_option) {
                $points += $q->points;
            }
        }
        $score = (int) round($points * 100 / max(1, $max));
        DB::table('quiz_attempts')->insert(['quiz_id' => $quiz, 'user_id' => auth()->id(), 'score' => $score, 'answers' => json_encode($answers), 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', "Kuis dikumpulkan. Nilai Anda: {$score}.");
    }

    public function publishAnnouncement(int $id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'institusi'], true), 403);
        $announcement = $this->announcementManageQuery()->where('id', $id)->firstOrFail();
        if ($announcement->status !== 'published') {
            DB::table('announcements')->where('id', $id)->update([
                'status' => 'published',
                'published_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function storeAnnouncement(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $user->isInstitution(), 403);
        $isInstitution = $user->isInstitution();
        $institution = null;
        if ($isInstitution) {
            $institution = $user->institution;
            abort_unless($institution && $institution->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin.');
        }

        $programTarget = $request->input('program_target');
        [$programType, $programId] = $this->parseAnnouncementProgramTarget($programTarget);
        $request->merge(['program_type' => $programType, 'program_id' => $programId]);
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'required|string',
            'audience' => 'required|in:all,pelajar,institusi',
            'status' => 'required|in:draft,published',
            'program_type' => 'nullable|required_with:program_id|in:course,bootcamp',
            'program_id' => 'nullable|required_with:program_type|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $this->authorizeAnnouncementProgramTarget($user, $data['program_type'] ?? null, $data['program_id'] ?? null);
        $publishedAt = $data['status'] === 'published' ? now() : null;
        $imagePath = isset($data['image']) ? $data['image']->store('announcements', 'public') : null;

        DB::table('announcements')->insert([
            'user_id' => $user->id,
            'institution_id' => $institution?->id,
            'type' => $isInstitution ? 'institution' : 'platform',
            'program_type' => $data['program_type'] ?? null,
            'program_id' => $data['program_id'] ?? null,
            'title' => $data['title'],
            'body' => $data['body'],
            'image_path' => $imagePath,
            'audience' => $data['audience'],
            'status' => $data['status'],
            'published_at' => $publishedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function updateAnnouncement(Request $request, int $id)
    {
        $announcement = $this->announcementManageQuery()->where('id', $id)->firstOrFail();
        $programTargetProvided = $request->exists('program_target') || $request->exists('program_type') || $request->exists('program_id');
        if ($request->exists('program_target')) {
            [$programType, $programId] = $this->parseAnnouncementProgramTarget($request->input('program_target'));
            $request->merge(['program_type' => $programType, 'program_id' => $programId]);
        }
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'required|string',
            'audience' => 'required|in:all,pelajar,institusi',
            'status' => 'sometimes|in:draft,published',
            'program_type' => 'nullable|required_with:program_id|in:course,bootcamp',
            'program_id' => 'nullable|required_with:program_type|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);
        if ($programTargetProvided) {
            $this->authorizeAnnouncementProgramTarget(auth()->user(), $data['program_type'] ?? null, $data['program_id'] ?? null);
            $data['program_type'] = $data['program_type'] ?? null;
            $data['program_id'] = $data['program_id'] ?? null;
        }

        $oldImagePath = $announcement->image_path;
        if (isset($data['image'])) {
            $data['image_path'] = $data['image']->store('announcements', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }
        unset($data['image'], $data['remove_image']);

        if (array_key_exists('status', $data)) {
            $data['published_at'] = $data['status'] === 'published'
                ? ($announcement->status === 'published' && $announcement->published_at ? $announcement->published_at : now())
                : null;
        }

        DB::table('announcements')->where('id', $announcement->id)->update($data + ['updated_at' => now()]);
        if ($oldImagePath && array_key_exists('image_path', $data) && $oldImagePath !== $data['image_path']) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroyAnnouncement(int $id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) {
            $announcement = DB::table('announcements')->where('id', $id)->firstOrFail();
        } elseif ($user->isInstitution()) {
            $announcement = $this->announcementManageQuery()->where('id', $id)->firstOrFail();
        } else {
            abort(403);
        }

        DB::table('announcements')->where('id', $announcement->id)->delete();
        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }

        return redirect('/modul/pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function announcementQueryForCurrentUser()
    {
        $user = auth()->user();
        $query = $this->announcementQueryWithMetadata();

        if ($user->isAdmin()) return $query;
        if ($user->isInstitution()) {
            $institutionId = optional($user->institution)->id;
            return $institutionId
                ? $query->where('announcements.type', 'institution')->where('announcements.institution_id', $institutionId)->where('announcements.user_id', $user->id)
                : $query->whereRaw('1 = 0');
        }

        $query->where('announcements.status', 'published')
            ->whereNotNull('announcements.published_at')
            ->where('announcements.published_at', '<=', now())
            ->whereIn('announcements.audience', ['all', 'pelajar']);

        return $this->scopeStudentAnnouncementSources($query, $user->id);
    }

    private function studentAnnouncementInstitutionIds(int $userId)
    {
        $courseInstitutions = DB::table('courses')
            ->join('enrollments as course_enrollments', function ($join) {
                $join->on('course_enrollments.program_id', '=', 'courses.id')
                    ->where('course_enrollments.program_type', '=', 'course');
            })
            ->where('course_enrollments.user_id', $userId)
            ->where('course_enrollments.status', 'active')
            ->select('courses.institution_id');

        $bootcampInstitutions = DB::table('bootcamps')
            ->join('enrollments as bootcamp_enrollments', function ($join) {
                $join->on('bootcamp_enrollments.program_id', '=', 'bootcamps.id')
                    ->where('bootcamp_enrollments.program_type', '=', 'bootcamp');
            })
            ->where('bootcamp_enrollments.user_id', $userId)
            ->where('bootcamp_enrollments.status', 'active')
            ->select('bootcamps.institution_id');

        return $courseInstitutions->union($bootcampInstitutions);
    }

    private function scopeStudentAnnouncementSources($query, int $userId)
    {
        $institutionIds = $this->studentAnnouncementInstitutionIds($userId);

        return $query->where(function ($source) use ($institutionIds, $userId) {
            $source->where('announcements.type', 'platform')
                ->orWhere(function ($institution) use ($institutionIds, $userId) {
                    $institution->where('announcements.type', 'institution')
                        ->where(function ($scope) use ($institutionIds, $userId) {
                            $scope->where(fn ($wide) => $wide
                                ->whereNull('announcements.program_id')
                                ->whereIn('announcements.institution_id', $institutionIds))
                                ->orWhere(fn ($program) => $program
                                    ->whereNotNull('announcements.program_id')
                                    ->whereExists(fn ($enrollments) => $enrollments->selectRaw('1')
                                        ->from('enrollments')
                                        ->where('enrollments.user_id', $userId)
                                        ->where('enrollments.status', 'active')
                                        ->whereColumn('enrollments.program_type', 'announcements.program_type')
                                        ->whereColumn('enrollments.program_id', 'announcements.program_id')));
                        });
                });
        });
    }

    private function parseAnnouncementProgramTarget($programTarget): array
    {
        if (! $programTarget) {
            return [null, null];
        }

        abort_unless(is_string($programTarget), 422, 'Pilih kursus atau bootcamp yang valid.');
        $parts = explode(':', $programTarget, 2);
        abort_unless(count($parts) === 2 && in_array($parts[0], ['course', 'bootcamp'], true) && ctype_digit($parts[1]), 422, 'Pilih kursus atau bootcamp yang valid.');

        return [$parts[0], (int) $parts[1]];
    }

    private function authorizeAnnouncementProgramTarget($user, ?string $programType, ?int $programId): void
    {
        if ($programId === null) {
            return;
        }

        abort_unless($user->isInstitution() && $programType, 403, 'Pengumuman platform tidak dapat ditautkan ke program institusi.');
        $table = $programType === 'bootcamp' ? 'bootcamps' : 'courses';
        abort_unless(DB::table($table)
            ->where('id', $programId)
            ->where('institution_id', optional($user->institution)->id ?? 0)
            ->where('status', 'published')
            ->exists(), 403, 'Program harus aktif dan dimiliki institusi Anda.');
    }

    private function announcementQueryWithMetadata()
    {
        return DB::table('announcements')
            ->leftJoin('users as announcement_authors', 'announcement_authors.id', '=', 'announcements.user_id')
            ->leftJoin('institutions as announcement_institutions', 'announcement_institutions.id', '=', 'announcements.institution_id')
            ->leftJoin('courses as announcement_courses', function ($join) {
                $join->on('announcement_courses.id', '=', 'announcements.program_id')->where('announcements.program_type', '=', 'course');
            })
            ->leftJoin('bootcamps as announcement_bootcamps', function ($join) {
                $join->on('announcement_bootcamps.id', '=', 'announcements.program_id')->where('announcements.program_type', '=', 'bootcamp');
            })
            ->select(
                'announcements.*',
                'announcement_authors.name as author_name',
                'announcement_institutions.name as institution_name',
                DB::raw('COALESCE(announcement_courses.title, announcement_bootcamps.title) as program_title')
            );
    }

    private function announcementProgramsForInstitution(int $institutionId)
    {
        $courses = DB::table('courses')->where('institution_id', $institutionId)->where('status', 'published')
            ->get(['id', 'title'])->map(fn ($program) => (object) ['id' => $program->id, 'title' => $program->title, 'program_type' => 'course']);
        $bootcamps = DB::table('bootcamps')->where('institution_id', $institutionId)->where('status', 'published')
            ->get(['id', 'title'])->map(fn ($program) => (object) ['id' => $program->id, 'title' => $program->title, 'program_type' => 'bootcamp']);

        return $courses->concat($bootcamps)->sortBy('title')->values();
    }

    private function announcementDetailQueryForCurrentUser()
    {
        $user = auth()->user();
        $query = $this->announcementQueryWithMetadata();

        if ($user->isAdmin()) return $query;

        $publishedForUser = function ($builder) use ($user) {
            $builder->where('announcements.status', 'published')
                ->whereNotNull('announcements.published_at')
                ->where('announcements.published_at', '<=', now())
                ->whereIn('announcements.audience', ['all', $user->role]);
            if ($user->role === 'pelajar') {
                $this->scopeStudentAnnouncementSources($builder, $user->id);
            }
        };

        if ($user->isInstitution()) {
            $institutionId = optional($user->institution)->id;
            return $query->where(function ($builder) use ($publishedForUser, $institutionId, $user) {
                $builder->where($publishedForUser);
                if ($institutionId) {
                    $builder->orWhere(fn ($own) => $own->where('announcements.type', 'institution')
                        ->where('announcements.institution_id', $institutionId)
                        ->where('announcements.user_id', $user->id));
                }
            });
        }

        $publishedForUser($query);

        return $query;
    }

    private function announcementManageQuery()
    {
        $user = auth()->user();
        $query = DB::table('announcements');

        if ($user->isAdmin()) return $query->where('type', 'platform');
        if ($user->isInstitution()) {
            $institutionId = optional($user->institution)->id;
            return $institutionId
                ? $query->where('type', 'institution')->where('institution_id', $institutionId)->where('user_id', $user->id)
                : $query->whereRaw('1 = 0');
        }

        abort(403);
    }

    public function storeComment(Request $request)
    {
        $validated = $request->validate([
            'discussion_id' => ['required', 'exists:discussions,id'],
            'body' => ['required', 'string'],
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $validated['discussion_id'],
            'body' => $validated['body'],
            'user_id' => auth()->id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Komentar berhasil ditambahkan.',
                'data' => $comment,
            ], 201);
        }

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    // PBI 14, 15, 16 - Modul yang punya halaman khusus. Jalur tulis generik /modul/{modul}
    // ditutup agar aturan di CertificateService, MaterialNoteController, dan BookmarkController
    // (syarat kelulusan, alasan pencabutan, validasi catatan, cegah duplikat) tidak bisa dilewati.
    private const DEDICATED_MODULES = [
        'sertifikat' => 'Gunakan halaman Penerbitan Sertifikat (/admin/sertifikat) untuk menerbitkan atau mencabut sertifikat.',
        'catatan' => 'Gunakan halaman Catatan Belajar (/catatan) atau Ruang Belajar materi untuk mengelola catatan.',
        'bookmark' => 'Gunakan halaman Bookmark Saya (/bookmark) atau Katalog Kursus untuk mengelola bookmark.',
    ];

    private function abortIfDedicatedModule(string $module): void
    {
        abort_if(isset(self::DEDICATED_MODULES[$module]), 405, self::DEDICATED_MODULES[$module] ?? '');
    }

    private function config(string $key): array
    {
        abort_unless(isset($this->modules[$key]), 404);
        return $this->modules[$key];
    }

    private function authorizeModule(string $module): void
    {
        abort_unless(in_array(auth()->user()->role, $this->config($module)['roles'], true), 403);
    }

    private function rules(string $module): array
    {
        $rules = [
            'name' => 'required|string|max:150',
            'email' => 'required|email',
            'role' => 'required|in:pelajar,institusi,admin',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'title' => 'required|string|max:180',
            'body' => 'nullable|string',
            'institution_id' => 'required|integer|exists:institutions,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'status' => 'nullable|in:draft,published,archived',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'program_type' => 'required_with:program_id|in:course,bootcamp',
            'program_id' => 'required_with:program_type|integer',
            'position' => 'nullable|integer|min:0',
            'material_id' => 'required|integer|exists:materials,id',
            'percent' => 'nullable|integer|min:0|max:100',
            'completed' => 'nullable|boolean',
            'quiz_id' => 'required|integer|exists:quizzes,id',
            'prompt' => 'required|string',
            'options' => 'required|string',
            'correct_option' => 'required|integer|min:0',
            'points' => 'required|integer|min:1',
            'user_id' => 'nullable|integer|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'audience' => 'nullable|in:all,pelajar,institusi',
            'content_type' => 'required|string|max:100',
            'content_id' => 'required|integer',
            'category' => 'required|string|max:100',
            'discussion_id' => 'nullable|integer|exists:discussions,id',
        ];
        $selected = array_keys($this->config($module)['fields']);
        $out = [];
        foreach ($selected as $key) {
            if (isset($rules[$key])) {
                $out[$key] = $rules[$key];
            }
        }
        if ($module === 'ulasan') {
            $out['rating'] = 'required|integer|min:1|max:5';
        }
        if (in_array($module, ['forum', 'komentar', 'catatan', 'pengumuman'])) {
            $out['body'] = 'required|string';
        }
        if ($module === 'materi') {
            $out['body'] = 'nullable|string';
            $out['section_number'] = 'nullable|integer|min:1|max:1000';
            $out['section_title'] = 'nullable|string|max:120';
            $out['source_url'] = 'nullable|url|max:2048';
            $out['attachment'] = 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt,csv,mp4,webm,mov,m4v|max:51200';
            $out['video'] = 'nullable|file|mimes:mp4,webm,mov,m4v,mkv,avi|max:102400';
        }
        if ($module === 'laporan') {
            $out['description'] = 'required|string';
        }
        return $out;
    }

    private function assertOwnedProgram(array $data, string $module): void
    {
        if ($module === 'kuis') {
            $material = DB::table('materials')->find($data['material_id']);
            abort_unless($material, 404);
            $type = $material->program_type;
            $id = $material->program_id;
        } else {
            $type = $data['program_type'] ?? 'course';
            $id = $data['program_id'];
        }
        $table = $type === 'bootcamp' ? 'bootcamps' : 'courses';
        $institutionId = auth()->user()->institution->id;
        abort_unless(DB::table($table)->where('id', $id)->where('institution_id', $institutionId)->exists(), 403);
    }

    private function assertOwnedQuiz(int $quizId): void
    {
        $quiz = DB::table('quizzes')->find($quizId);
        abort_unless($quiz, 404);
        $this->assertOwnedProgram(['material_id' => $quiz->material_id], 'kuis');
    }

    private function queryFor(array $config)
    {
        $query = DB::table($config['table']);
        $user = auth()->user();
        if (in_array($config['table'], ['skills', 'material_notes', 'material_progress', 'bookmarks', 'enrollments', 'reviews', 'reports', 'comments']) && !$user->isAdmin() && !$user->isInstitution()) {
            $query->where($config['table'] . '.user_id', $user->id);
        }
        if ($config['table'] === 'enrollments' && $user->isInstitution()) {
            $institutionId = optional($user->institution)->id ?? 0;
            $courseIds = DB::table('courses')->where('courses.institution_id', $institutionId)->pluck('id');
            $bootcampIds = DB::table('bootcamps')->where('bootcamps.institution_id', $institutionId)->pluck('id');
            $query->where(fn ($q) => $q
                ->where(fn ($a) => $a->where('enrollments.program_type', 'course')->whereIn('enrollments.program_id', $courseIds))
                ->orWhere(fn ($a) => $a->where('enrollments.program_type', 'bootcamp')->whereIn('enrollments.program_id', $bootcampIds)));
        }
        if ($config['table'] === 'certificates' && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
        if ($config['table'] === 'institutions' && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
        if (in_array($config['table'], ['courses', 'bootcamps']) && $user->isInstitution()) {
            $query->where('institution_id', optional($user->institution)->id ?? 0);
        }
        if (in_array($config['table'], ['courses', 'bootcamps']) && !$user->isAdmin() && !$user->isInstitution()) {
            $query->where('status', 'published');
        }
        if (in_array($config['table'], ['materials', 'quizzes', 'questions']) && !$user->isAdmin()) {
            $materialIds = [];
            if ($user->isInstitution()) {
                $institutionId = optional($user->institution)->id ?? 0;
                $courseIds = DB::table('courses')->where('institution_id', $institutionId)->pluck('id');
                $bootcampIds = DB::table('bootcamps')->where('institution_id', $institutionId)->pluck('id');
                $materialIds = DB::table('materials')
                    ->where(fn ($q) => $q
                        ->where(fn ($a) => $a->where('program_type', 'course')->whereIn('program_id', $courseIds))
                        ->orWhere(fn ($a) => $a->where('program_type', 'bootcamp')->whereIn('program_id', $bootcampIds)))
                    ->pluck('id');
            } else {
                foreach (DB::table('enrollments')->where('user_id', $user->id)->where('status', 'active')->get() as $enrollment) {
                    $table = $enrollment->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
                    if (DB::table($table)->where('id', $enrollment->program_id)->where('status', 'published')->exists()) {
                        $materialIds = array_merge($materialIds, DB::table('materials')->where('program_type', $enrollment->program_type)->where('program_id', $enrollment->program_id)->pluck('id')->all());
                    }
                }
            }
            if ($config['table'] === 'materials') {
                $query->whereIn('id', $materialIds);
            }
            if ($config['table'] === 'quizzes') {
                $query->whereIn('material_id', $materialIds);
            }
            if ($config['table'] === 'questions') {
                $query->whereIn('quiz_id', DB::table('quizzes')->whereIn('material_id', $materialIds)->pluck('id'));
            }
        }
        if ($config['table'] === 'discussions' && !$user->isAdmin()) {
            $query->where(fn ($q) => $q->where('user_id', $user->id)->orWhere('status', 'visible'));
        }
        if ($config['table'] === 'announcements' && !$user->isAdmin() && !$user->isInstitution()) {
            $query->whereNotNull('published_at');
        }
        if ($config['table'] === 'announcements' && $user->isInstitution()) {
            $query->where('user_id', $user->id);
        }
        return $query;
    }
}
