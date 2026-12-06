<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function viewOwnReports(User $user): bool
    {
        return true;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Report $report): bool
    {
        return $user->isAdmin() || (int) $report->user_id === (int) $user->id;
    }

    public function update(User $user, Report $report): bool
    {
        return $user->isAdmin();
    }

    public function resolve(User $user, Report $report): bool
    {
        return $user->isAdmin();
    }

    public function dismiss(User $user, Report $report): bool
    {
        return $user->isAdmin();
    }
}
