<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\AdmissionApplication;
use App\Models\Keahlian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdmissionApplicationController extends Controller
{
    public function create(): View
    {
        return view('admission', [
            'admissions' => Admission::query()
                ->where('status', 'published')
                ->orderByDesc('start_date')
                ->get(),
            'majors' => Keahlian::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'admission_id' => ['required', 'integer', 'exists:admissions,id'],
            'major_id' => ['required', 'integer', 'exists:majors,id'],
            'applicant_name' => ['required', 'string', 'max:255'],
            'nisn' => ['required', 'string', 'max:20'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'origin_school' => ['required', 'string', 'max:255'],
        ]);

        $admission = Admission::query()
            ->whereKey($validated['admission_id'])
            ->where('status', 'published')
            ->firstOrFail();

        $today = now()->startOfDay();
        $startsInFuture = $admission->start_date !== null
            && $admission->start_date->startOfDay()->gt($today);
        $ended = $admission->end_date !== null
            && $admission->end_date->startOfDay()->lt($today);

        if ($startsInFuture || $ended) {
            return back()
                ->withInput()
                ->withErrors([
                    'admission_id' => 'Periode penerimaan saat ini tidak tersedia.',
                ]);
        }

        AdmissionApplication::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('pmb.create')
            ->with('status', 'Pendaftaran berhasil dikirim. Status pendaftaran Anda akan diperiksa oleh admin.');
    }
}
