<?php

namespace App\Http\Controllers\Work;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Work\FollowUp;
use App\Support\JalaliDate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class FollowUpController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $followUps = FollowUp::query()->with('assignee')->when($status !== '', fn ($q) => $q->where('status', $status))->latest('id')->paginate(15)->withQueryString();
        return view('work.followups.index', ['pageTitle' => 'پیگیری‌ها', 'followUps' => $followUps, 'status' => $status]);
    }

    public function create(): View
    {
        return view('work.followups.create', ['pageTitle' => 'افزودن پیگیری', 'followUp' => null, 'users' => $this->users()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->data($request);
        $data['created_by'] = $request->user()->id;
        FollowUp::query()->create($data);
        return redirect()->route('work.followups.index')->with('success', 'پیگیری با موفقیت ثبت شد.');
    }

    public function edit(FollowUp $followup): View
    {
        return view('work.followups.edit', ['pageTitle' => 'ویرایش پیگیری', 'followUp' => $followup, 'users' => $this->users()]);
    }

    public function update(Request $request, FollowUp $followup): RedirectResponse
    {
        $followup->update($this->data($request));
        return redirect()->route('work.followups.index')->with('success', 'پیگیری با موفقیت ذخیره شد.');
    }

    public function done(FollowUp $followup): RedirectResponse
    {
        $followup->forceFill(['status' => 'done', 'completed_at' => now()])->save();
        return back()->with('success', 'پیگیری انجام شد.');
    }

    public function destroy(FollowUp $followup): RedirectResponse
    {
        $followup->delete();
        return back()->with('success', 'پیگیری حذف شد.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
            'result' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'type' => ['required', Rule::in(['call', 'message', 'meeting', 'other'])],
            'status' => ['required', Rule::in(['open', 'done', 'cancelled'])],
        ]);
        $data['scheduled_at'] = JalaliDate::fromJalaliParts($request->input('scheduled_at_year'), $request->input('scheduled_at_month'), $request->input('scheduled_at_day'), $request->input('scheduled_at_time'));
        return $data;
    }

    private function users()
    {
        return User::query()->where('status', 'active')->orderBy('name')->get(['id', 'name']);
    }
}
