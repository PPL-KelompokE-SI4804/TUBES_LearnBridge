<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Material extends Model
{
    protected $fillable = [
        'program_type',
        'program_id',
        'title',
        'body',
        'source_url',
        'file_path',
        'file_name',
        'video_path',
        'video_name',
        'position',
        'section_number',
        'section_title',
    ];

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
        $programIsAccessible = DB::table($programTable)->where('id', $this->program_id)->where('status', 'published')
            ->whereIn('institution_id', DB::table('institutions')->where('is_active', true)->select('id'))
            ->exists();
        if (! $programIsAccessible) {
            return false;
        }

        if ($this->program_type !== 'bootcamp') {
            return true;
        }

        $previousMaterial = DB::table('materials')
            ->where('program_type', 'bootcamp')
            ->where('program_id', $this->program_id)
            ->where(function ($query) {
                $query->where('section_number', '<', $this->section_number)
                    ->orWhere(function ($sameSection) {
                        $sameSection->where('section_number', $this->section_number)
                            ->where('position', '<', $this->position);
                    })
                    ->orWhere(function ($samePosition) {
                        $samePosition->where('section_number', $this->section_number)
                            ->where('position', $this->position)
                            ->where('id', '<', $this->id);
                    });
            })
            ->orderByDesc('section_number')
            ->orderByDesc('position')
            ->orderByDesc('id')
            ->first();

        if (! $previousMaterial) {
            return true;
        }

        return DB::table('material_progress')
            ->where('user_id', $user->id)
            ->where('material_id', $previousMaterial->id)
            ->where('completed', true)
            ->exists();
    }
}
