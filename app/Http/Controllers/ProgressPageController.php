<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ProgressPageController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'pelajar', 403);
        $userId = auth()->id();
        $programs = collect();

        foreach (['course' => 'courses', 'bootcamp' => 'bootcamps'] as $type => $table) {
            $ids = DB::table('enrollments')->where('user_id', $userId)
                ->where('program_type', $type)->where('status', 'active')->pluck('program_id');
            $rows = DB::table($table)->whereIn('id', $ids)->where('status', 'published')->get();
            $materials = DB::table('materials')->where('program_type', $type)
                ->whereIn('program_id', $rows->pluck('id'))->orderBy('section_number')->orderBy('position')->orderBy('id')->get();
            $done = DB::table('material_progress')->where('user_id', $userId)
                ->where('completed', true)->whereIn('material_id', $materials->pluck('id'))->pluck('material_id')->flip();
            $groups = $materials->groupBy('program_id');
            foreach ($rows as $row) {
                $items = $groups->get($row->id, collect());
                $row->type = $type;
                $row->total = $items->count();
                $row->completed = $items->filter(fn ($m) => $done->has($m->id))->count();
                $row->percent = $row->total ? (int) round(100 * $row->completed / $row->total) : 0;
                $row->finished = $row->total > 0 && $row->completed === $row->total;
                $row->url = route($type === 'course' ? 'course.show' : 'bootcamp.show', $row->id);
                $programs->push($row);
            }
        }
        $total = $programs->sum('total');
        $completed = $programs->sum('completed');
        return view('progres.index', [
            'programs' => $programs, 'total' => $total, 'completed' => $completed,
            'overall' => $total ? (int) round(100 * $completed / $total) : 0,
        ]);
    }
}