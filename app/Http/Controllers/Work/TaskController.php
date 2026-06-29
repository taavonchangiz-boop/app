<?php

namespace App\Http\Controllers\Work;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Work\Task;
use App\Support\JalaliDate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $tasks = Task::query()->with('assignee')->when($status !== '', fn ($q) => $q->where('status', $status))->latest('id')->paginate(15)->withQueryString();
        return view('work.tasks.index', ['pageTitle' => 'کارها', 'tasks' => $tasks, 'status' => $status]);
    }

    public function create(): View
    {
        return view('work.tasks.create', ['pageTitle' => 'افزودن کار', 'task' => null, 'users' => $this->users()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->data($request);
        $data['created_by'] = $request->user()->id;
        Task::query()->create($data);
        return redirect()->route('work.tasks.index')->with('success', 'کار با موفقیت ثبت شد.');
    }

    public function edit(Task $task): View
    {
        return view('work.tasks.edit', ['pageTitle' => 'ویرایش کار', 'task' => $task, 'users' => $this->users()]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->data($request));
        return redirect()->route('work.tasks.index')->with('success', 'کار با موفقیت ذخیره شد.');
    }

    public function done(Task $task): RedirectResponse
    {
        $task->forceFill(['status' => 'done', 'completed_at' => now()])->save();
        return back()->with('success', 'کار انجام شد.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();
        return back()->with('success', 'کار حذف شد.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', Rule::in(['open', 'done', 'cancelled'])],
        ]);
        $data['due_at'] = JalaliDate::fromJalaliParts($request->input('due_at_year'), $request->input('due_at_month'), $request->input('due_at_day'), $request->input('due_at_time'));
        return $data;
    }

    private function users()
    {
        return User::query()->where('status', 'active')->orderBy('name')->get(['id', 'name']);
    }
}
