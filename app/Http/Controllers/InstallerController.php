<?php

namespace App\Http\Controllers;

use App\Services\Installer\InstallerService;
use App\Support\PersianNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

final class InstallerController extends Controller
{
    public function __construct(private readonly InstallerService $installer)
    {
    }

    public function requirements(): View|RedirectResponse
    {
        if ($this->installer->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.requirements', [
            'pageTitle' => 'بررسی آماده بودن هاست',
            'requirements' => $this->installer->requirements(),
            'passed' => $this->installer->requirementsPassed(),
            'step' => 1,
        ]);
    }

    public function confirmRequirements(): RedirectResponse
    {
        if (! $this->installer->requirementsPassed()) {
            return back()->with('error', 'برخی نیازهای هاست هنوز آماده نیستند.');
        }

        return redirect()->route('installer.database');
    }

    public function database(): View|RedirectResponse
    {
        if ($this->installer->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.database', [
            'pageTitle' => 'اتصال پایگاه داده',
            'step' => 2,
            'data' => $this->installer->getStepData('database'),
        ]);
    }

    public function storeDatabase(Request $request): RedirectResponse
    {
        $request->merge([
            'port' => PersianNumber::normalize($request->input('port')),
        ]);

        $data = $request->validate([
            'host' => ['required', 'string', 'max:120'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'database' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'max:250'],
        ]);

        $data['password'] = $data['password'] ?? '';
        $result = $this->installer->testDatabase($data);

        if ($result['status'] !== true) {
            return back()->withInput()->with('error', $result['message']);
        }

        $this->installer->saveStepData('database', $data);

        return redirect()->route('installer.application')->with('success', $result['message']);
    }

    public function application(): View|RedirectResponse
    {
        if ($this->installer->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.application', [
            'pageTitle' => 'تنظیمات برنامه',
            'step' => 3,
            'data' => $this->installer->getStepData('application'),
        ]);
    }

    public function storeApplication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:250'],
        ]);

        $this->installer->saveStepData('application', $data);

        return redirect()->route('installer.admin');
    }

    public function admin(): View|RedirectResponse
    {
        if ($this->installer->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.admin', [
            'pageTitle' => 'ساخت مدیر اصلی',
            'step' => 4,
            'data' => $this->installer->getStepData('admin'),
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8', 'max:100'],
        ]);

        $data['mobile'] = $data['mobile'] ? PersianNumber::normalize($data['mobile']) : null;
        $data['password'] = Hash::make($data['password']);

        $this->installer->saveStepData('admin', $data);

        return redirect()->route('installer.initialize');
    }

    public function initialize(): View|RedirectResponse
    {
        if ($this->installer->isInstalled()) {
            return redirect()->route('home');
        }

        return view('installer.initialize', [
            'pageTitle' => 'آماده‌سازی نهایی',
            'step' => 5,
        ]);
    }

    public function runInitialization(): RedirectResponse
    {
        $result = $this->installer->runInitialization();

        if ($result['status'] !== true) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('installer.complete')->with('success', $result['message']);
    }

    public function complete(): View|RedirectResponse
    {
        if (! $this->installer->isInstalled()) {
            return redirect()->route('installer.requirements');
        }

        return view('installer.complete', [
            'pageTitle' => 'نصب کامل شد',
            'step' => 6,
        ]);
    }
}
