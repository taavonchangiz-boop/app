<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\User;
use App\Support\PersianNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $leads = Lead::query()
            ->with('owner', 'customer')
            ->when($search !== '', function ($query) use ($search): void {
                $normalized = PersianNumber::normalize($search);
                $query->where(function ($query) use ($search, $normalized): void {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$normalized}%")
                        ->orWhere('phone', 'like', "%{$normalized}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('crm.leads.index', [
            'pageTitle' => 'مدیریت سرنخ‌ها',
            'leads' => $leads,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('crm.leads.create', [
            'pageTitle' => 'افزودن سرنخ',
            'users' => $this->assignableUsers(),
            'lead' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;
        $data['full_name'] = $this->makeFullName($data['first_name'] ?? null, $data['last_name'] ?? null, $data['company_name'] ?? null);

        Lead::query()->create($data);

        return redirect()->route('crm.leads.index')->with('success', 'سرنخ با موفقیت ثبت شد.');
    }

    public function show(Lead $lead): View
    {
        return view('crm.leads.show', [
            'pageTitle' => 'پرونده سرنخ',
            'lead' => $lead->load('owner', 'customer', 'creator', 'updater'),
        ]);
    }

    public function edit(Lead $lead): View
    {
        return view('crm.leads.edit', [
            'pageTitle' => 'ویرایش سرنخ',
            'lead' => $lead,
            'users' => $this->assignableUsers(),
        ]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['updated_by'] = $request->user()->id;
        $data['full_name'] = $this->makeFullName($data['first_name'] ?? null, $data['last_name'] ?? null, $data['company_name'] ?? null);

        $lead->update($data);

        return redirect()->route('crm.leads.show', $lead)->with('success', 'اطلاعات سرنخ با موفقیت ذخیره شد.');
    }

    public function makeCustomer(Request $request, Lead $lead): RedirectResponse
    {
        if ($lead->converted_customer_id !== null) {
            return back()->with('error', 'این سرنخ پیش از این مشتری شده است.');
        }

        if ($lead->mobile && Customer::query()->where('mobile', $lead->mobile)->exists()) {
            return back()->with('error', 'مشتری با این شماره همراه از قبل ثبت شده است.');
        }

        $customer = DB::transaction(function () use ($request, $lead): Customer {
            $customer = Customer::query()->create([
                'owner_id' => $lead->owner_id,
                'first_name' => $lead->first_name,
                'last_name' => $lead->last_name,
                'full_name' => $lead->full_name,
                'mobile' => $lead->mobile,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'company_name' => $lead->company_name,
                'source' => $lead->source,
                'status' => 'active',
                'importance' => 'medium',
                'description' => $lead->description,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);

            $lead->forceFill([
                'status' => 'won',
                'converted_customer_id' => $customer->id,
                'converted_at' => now(),
                'updated_by' => $request->user()->id,
            ])->save();

            return $customer;
        });

        return redirect()->route('crm.customers.show', $customer)->with('success', 'سرنخ به فهرست مشتریان افزوده شد.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('crm.leads.index')->with('success', 'سرنخ حذف شد.');
    }

    private function validatedData(Request $request): array
    {
        $request->merge([
            'mobile' => PersianNumber::normalize($request->input('mobile')),
            'phone' => PersianNumber::normalize($request->input('phone')),
            'estimated_value' => PersianNumber::normalize($request->input('estimated_value')),
        ]);

        return $request->validate([
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'company_name' => ['nullable', 'string', 'max:190'],
            'source' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['new', 'talking', 'ready', 'won', 'lost'])],
            'estimated_value' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'lost_reason' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function makeFullName(?string $firstName, ?string $lastName, ?string $companyName): string
    {
        $fullName = trim((string) $firstName.' '.(string) $lastName);

        if ($fullName !== '') {
            return $fullName;
        }

        if ($companyName !== null && trim($companyName) !== '') {
            return trim($companyName);
        }

        return 'سرنخ بدون نام';
    }

    private function assignableUsers()
    {
        return User::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
