<?php

namespace App\Http\Controllers;

use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Work\FollowUp;
use App\Models\Work\Task;
use Illuminate\Contracts\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'pageTitle' => 'داشبورد',
            'customersCount' => Customer::query()->count(),
            'activeCustomersCount' => Customer::query()->where('status', 'active')->count(),
            'leadsCount' => Lead::query()->count(),
            'openLeadsCount' => Lead::query()->whereIn('status', ['new', 'talking', 'ready'])->count(),
            'openTasksCount' => Task::query()->where('status', 'open')->count(),
            'openFollowUpsCount' => FollowUp::query()->where('status', 'open')->count(),
        ]);
    }
}
