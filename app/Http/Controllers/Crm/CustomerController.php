<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Crm\Customer;
use App\Models\User;
use App\Support\PersianNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $importance = (string) $request->query('importance', '');

        $customers = Customer::query()
            ->with('owner')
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
            ->when($importance !== '', fn ($query) => $query->where('importance', $importance))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('crm.customers.index', [
            'pageTitle' => 'مدیریت مشتریان',
            'customers' => $customers,
            'search' => $search,
            'status' => $status,
            'importance' => $importance,
        ]);
    }

    public function create(): View
    {
        return view('crm.customers.create', [
            'pageTitle' => 'افزودن مشتری',
            'users' => $this->assignableUsers(),
            'customer' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;
        $data['full_name'] = $this->makeFullName($data['first_name'] ?? null, $data['last_name'] ?? null, $data['company_name'] ?? null);

        Customer::query()->create($data);

        return redirect()->route('crm.customers.index')->with('success', 'مشتری با موفقیت ثبت شد.');
    }

    public function show(Customer $customer): View
    {
        return view('crm.customers.show', [
            'pageTitle' => 'پروفایل مشتری',
            'customer' => $customer->load('owner', 'creator', 'updater'),
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('crm.customers.edit', [
            'pageTitle' => 'ویرایش مشتری',
            'customer' => $customer,
            'users' => $this->assignableUsers(),
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $this->validatedData($request, $customer);
        $data['updated_by'] = $request->user()->id;
        $data['full_name'] = $this->makeFullName($data['first_name'] ?? null, $data['last_name'] ?? null, $data['company_name'] ?? null);

        $customer->update($data);

        return redirect()->route('crm.customers.show', $customer)->with('success', 'اطلاعات مشتری با موفقیت ذخیره شد.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('crm.customers.index')->with('success', 'مشتری حذف شد.');
    }

    private function validatedData(Request $request, ?Customer $customer = null): array
    {
        $request->merge([
            'mobile' => PersianNumber::normalize($request->input('mobile')),
            'phone' => PersianNumber::normalize($request->input('phone')),
        ]);

        return $request->validate([
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'mobile' => ['nullable', 'string', 'max:30', Rule::unique('customers', 'mobile')->ignore($customer?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'company_name' => ['nullable', 'string', 'max:190'],
            'job_title' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
            'source' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive', 'potential'])],
            'importance' => ['required', Rule::in(['low', 'medium', 'high'])],
            'description' => ['nullable', 'string', 'max:2000'],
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

        return 'مشتری بدون نام';
    }

    private function assignableUsers()
    {
        return User::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
