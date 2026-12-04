<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Material extends Model
{
    protected $fillable = ['program_type', 'program_id', 'title', 'body', 'source_url', 'file_path', 'file_name', 'position'];

    public function notes(): HasMany
    {
        return $this->hasMany(MaterialNote::class);
    }

    // Aturan akses materi mengikuti pembatasan modul materi pada PortalController:
    // admin melihat semua, institusi melihat materi program miliknya, pelajar
    // melihat materi program tayang yang aktif didaftarinya.
    public function canBeViewedBy(User $user): bool
    {
        if ($user->isAdmin()) return true;
        $programTable = $this->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
        if ($user->isInstitution()) {
            $institution = $user->institution;
            if (!$institution) return false;
            return DB::table($programTable)->where('id', $this->program_id)->where('institution_id', $institution->id)->exists();
        }
        $enrolled = DB::table('enrollments')->where('user_id', $user->id)->where('status', 'active')
            ->where('program_type', $this->program_type)->where('program_id', $this->program_id)->exists();
        if (!$enrolled) return false;
        return DB::table($programTable)->where('id', $this->program_id)->where('status', 'published')
            ->whereIn('institution_id', DB::table('institutions')->where('is_active', true)->select('id'))
            ->exists();
    }
}
