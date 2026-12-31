<?php

namespace App\Http\Controllers;

use App\Models\PmbRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\ProgramStudi;

class PmbRegistrationController extends Controller
{
    public function create(Request $request)
    {
        $pmb_is_open = \App\Models\Setting::get_value('pmb_is_open', '1');
        $pmb_end_date = \App\Models\Setting::get_value('pmb_end_date', date('Y-m-d\TH:i:s', strtotime('+30 days')));

        if ($pmb_is_open != '1' || strtotime($pmb_end_date) < time()) {
            return redirect()->route('pmb')->with('error', 'Pendaftaran Mahasiswa Baru saat ini telah ditutup.');
        }

        $type = $request->query('type', 'pai');
        
        // Tracking Affiliate
        if ($request->has('ref')) {
            session(['pmb_referrer' => $request->query('ref')]);
        }
        
        // Check if IDAD prodi exists if type is idad
        if ($type == 'idad') {
            $idadExists = ProgramStudi::where('is_active', 1)
                ->where(function($q) {
                    $q->where('nama', 'LIKE', '%I\'DAD%')
                      ->orWhere('singkatan', 'LIKE', '%IDAD%');
                })->exists();
                
            if (!$idadExists) {
                return redirect()->route('pmb.register', ['type' => 'pai']);
            }
        }

        $programs = ProgramStudi::where('is_active', 1)->orderBy('urutan')->get();

        // Determine the selected program based on type (Robust matching)
        $selectedProgram = null;
        if ($type == 'idad') {
            $selectedProgram = $programs->first(function($p) {
                $cleanName = str_replace("'", "", strtolower($p->nama));
                return str_contains($cleanName, 'idad');
            });
        } else {
            $selectedProgram = $programs->first(function($p) {
                $lowerName = strtolower($p->nama);
                return str_contains($lowerName, 'pendidikan') || str_contains(strtolower($p->singkatan), 'pai');
            });
        }

        return view('pmb.register', compact('programs', 'selectedProgram', 'type'));
    }

    public function store(Request $request)
    {
        $pmb_is_open = \App\Models\Setting::get_value('pmb_is_open', '1');
        $pmb_end_date = \App\Models\Setting::get_value('pmb_end_date', date('Y-m-d\TH:i:s', strtotime('+30 days')));

        if ($pmb_is_open != '1' || strtotime($pmb_end_date) < time()) {
            return redirect()->route('pmb')->with('error', 'Pendaftaran Mahasiswa Baru saat ini telah ditutup.');
        }

        $validated = $request->validate([
            // Section 1: Data Pribadi
            'full_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\\s]+$/', // Letters and spaces only
            ],
            'reference' => 'nullable|string|max:255',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'whatsapp_number' => [
                'required',
                'string',
                'min:10',
                'max:15',
                'regex:/^[0-9]+$/',
                function ($attribute, $value, $fail) {
                    $exists = \App\Models\PmbRegistration::all(['id', 'whatsapp_number'])->contains(function ($reg) use ($value) {
                        return $reg->whatsapp_number === $value;
                    });
                    if ($exists) {
                        $fail('Nomor WhatsApp ini sudah terdaftar.');
                    }
                },
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = \App\Models\PmbRegistration::all(['id', 'email'])->contains(function ($reg) use ($value) {
                        return $reg->email === $value;
                    });
                    if ($exists) {
                        $fail('Email ini sudah terdaftar dalam sistem PMB kami.');
                    }
                },
            ],
            'address' => 'required|string|max:500',
            'activity_status' => 'required|string|max:255',
            'school_name' => [
                'required',
                'string',
                'max:255',
            ],
            'graduation_year' => [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],
            'study_program' => 'required|string|max:255',
            'registration_type' => 'required|in:pai,idad',

            // Section 2: Ilmu Syar'i & Technology
            'main_interest' => 'required|string|max:255',
            'tech_experience' => 'required|string|max:255',
            'skill_to_learn' => 'required|string|max:255',
            'motivation' => 'required|string', // Motivasi Kuliah
            'urgency_opinion' => 'required|string',
            'future_career' => 'required|string',
            'degree_importance' => 'required|string',
            'commitment_check' => 'required|accepted',

            // Honeypot field to trap bots
            'website' => 'nullable|max:0',

            // Section 4: Administrasi
            'payment_proof' => 'required|file|image|max:5120', // Max 5MB
            'affiliate_code' => 'nullable|string|exists:affiliates,affiliate_code',
        ], [
            'affiliate_code.exists' => 'Kode referral tidak ditemukan atau sudah tidak aktif.',
            'full_name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'whatsapp_number.min' => 'Nomor WhatsApp minimal 10 digit.',
            'email.email' => 'Format email tidak valid atau domain tidak ditemukan.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem PMB kami.',
            'whatsapp_number.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'commitment_check.accepted' => 'Anda harus menyetujui komitmen belajar.',
            'website.max' => 'Bot detected.',
        ]);

        // --- GLOBAL INPUT SANITIZATION (Anti-XSS & Cleaning) ---
        $validated = array_map(function($value) {
            if (is_string($value)) {
                return trim(strip_tags($value));
            }
            return $value;
        }, $validated);

        // Mapping checkbox commitment to boolean
        $validated['commitment_check'] = $request->has('commitment_check');

        // Handle payment proof upload
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('pmb_payments', 'public');
            $validated['payment_proof'] = $path;
        }

        // Generate Registration Code (Safe from collisions & sequential enumeration)
        $year = date('Y');
        $count = \App\Models\PmbRegistration::withTrashed()->whereYear('created_at', $year)->count() + 1;
        do {
            $candidateCode = 'PMB-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT) . '-' . strtoupper(\Illuminate\Support\Str::random(4));
        } while (\App\Models\PmbRegistration::withTrashed()->where('registration_code', $candidateCode)->exists());
        $validated['registration_code'] = $candidateCode;
        
        // Add IP Address for security audit
        $validated['ip_address'] = $request->ip();

        // --- Affiliate Logic (Tiered Check) ---
        $affiliate = null;
        $manualCode = $request->input('affiliate_code');
        $sessionCode = session('pmb_referrer');

        if ($manualCode) {
            $affiliate = \App\Models\Affiliate::where('affiliate_code', strtoupper($manualCode))
                ->where('is_active', true)
                ->first();
        }

        // Fallback to session if manual is empty or invalid
        if (!$affiliate && $sessionCode) {
            $affiliate = \App\Models\Affiliate::where('affiliate_code', strtoupper($sessionCode))
                ->where('is_active', true)
                ->first();
        }

        if ($affiliate) {
            $validated['affiliate_id'] = $affiliate->id;
        }

        // Store to database
        $registration = \App\Models\PmbRegistration::create($validated);

        // Create Commission Record if using affiliate
        if ($affiliate) {
            // Clear referrer from session
            session()->forget('pmb_referrer');
        }

        // Send Telegram & Email Notification
        try {
            // Telegram
            $notification = new \App\Notifications\NewRegistrationNotification($registration);
            $notification->toTelegram(null);

            // Email (To admin address defined in mail config)
            $adminEmail = config('mail.from.address'); // Fallback to from address if no dedicated admin email
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\NewRegistrationMail($registration));
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Registration Notification Failed: ' . $e->getMessage());
        }

        // Store authorized registration code in session
        session(['pmb_registered_code' => $registration->registration_code]);

        return redirect()->route('pmb.success', $registration->registration_code);
    }

    public const DEFAULT_WA_GROUP_PAI = 'https://chat.whatsapp.com/Ilq8HDxy6sM8yQFBvuxk0Q?s=cl&p=a&iam=2';
    public const DEFAULT_WA_GROUP_IDAD = 'https://chat.whatsapp.com/HLs23aLXrXo5mBNSpvbovy?s=cl&p=a&iam=2';

    /**
     * Resolve official WhatsApp group URL and label for a PMB registration.
     *
     * @return array{url: string, label: string}
     */
    public static function resolveWaGroup(PmbRegistration $registration): array
    {
        $cleanProgram = str_replace("'", '', strtolower($registration->study_program ?? ''));
        $isIdad = ($registration->registration_type === 'idad') || str_contains($cleanProgram, 'idad');

        $url = $isIdad
            ? (\App\Models\Setting::get_value('pmb_wa_group_idad', self::DEFAULT_WA_GROUP_IDAD) ?: self::DEFAULT_WA_GROUP_IDAD)
            : (\App\Models\Setting::get_value('pmb_wa_group_pai', self::DEFAULT_WA_GROUP_PAI) ?: self::DEFAULT_WA_GROUP_PAI);

        $label = $isIdad
            ? 'Grup Idad Lughowi - Semester 1 - Angkatan 5'
            : 'Grup PAI - Semester 1 - Angkatan 5';

        return ['url' => $url, 'label' => $label];
    }

    public function success($registration_code)
    {
        // Enforce session check to prevent enumeration
        if (session('pmb_registered_code') !== $registration_code) {
            abort(403, 'Akses tidak sah.');
        }

        $registration = PmbRegistration::where('registration_code', $registration_code)->firstOrFail();

        $waGroup = self::resolveWaGroup($registration);
        $waGroupUrl = $waGroup['url'];
        $waGroupLabel = $waGroup['label'];

        return view('pmb.success', compact('registration', 'waGroupUrl', 'waGroupLabel'));
    }
}
