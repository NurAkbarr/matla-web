<?php

namespace App\Http\Controllers;

use App\Models\QrisTestTransaction;
use App\Services\QrisDynamicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrisTestController extends Controller
{
    public function __construct(private readonly QrisDynamicService $qrisService)
    {
    }

    private function staticPayload(): string
    {
        return (string) (config('services.qris_test.static_payload') ?: QrisDynamicService::DEFAULT_STATIC_QRIS);
    }

    public function index()
    {
        $merchant = $this->qrisService->parseMerchantInfo($this->staticPayload());
        $recentTransactions = QrisTestTransaction::latest()->limit(6)->get();

        return view('qris_test.index', compact('merchant', 'recentTransactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payer_name' => ['required', 'string', 'max:100'],
            'payer_note' => ['nullable', 'string', 'max:180'],
            'base_amount' => ['required', 'integer', 'min:100', 'max:500000'],
            'admin_fee' => ['required', 'integer', 'min:0', 'max:10000'],
        ], [
            'payer_name.required' => 'Nama pembayar wajib diisi.',
            'base_amount.min' => 'Nominal minimal Rp 100.',
            'base_amount.max' => 'Untuk uji coba, nominal maksimal Rp 500.000.',
        ]);

        $baseAmount = (int) $validated['base_amount'];
        $adminFee = (int) $validated['admin_fee'];

        // Pick a unique 3-digit verification code (1..499) that does not collide with active unpaid/uploaded totals
        $usedTotals = QrisTestTransaction::whereIn('status', ['pending', 'uploaded'])
            ->where('created_at', '>=', now()->subHours(24))
            ->pluck('total_amount')
            ->all();

        $uniqueCode = null;
        for ($attempt = 0; $attempt < 60; $attempt++) {
            $candidate = random_int(1, 499);
            if (!in_array($baseAmount + $adminFee + $candidate, $usedTotals, true)) {
                $uniqueCode = $candidate;
                break;
            }
        }
        $uniqueCode ??= random_int(500, 999);

        $totalAmount = $baseAmount + $adminFee + $uniqueCode;
        $dynamicPayload = $this->qrisService->generateDynamic($this->staticPayload(), $totalAmount);

        $referenceCode = 'QT-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        while (QrisTestTransaction::where('reference_code', $referenceCode)->exists()) {
            $referenceCode = 'QT-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        }

        $transaction = QrisTestTransaction::create([
            'reference_code' => $referenceCode,
            'payer_name' => trim($validated['payer_name']),
            'payer_note' => isset($validated['payer_note']) && trim((string) $validated['payer_note']) !== ''
                ? trim((string) $validated['payer_note'])
                : null,
            'base_amount' => $baseAmount,
            'admin_fee' => $adminFee,
            'unique_code' => $uniqueCode,
            'total_amount' => $totalAmount,
            'qris_payload' => $dynamicPayload,
            'status' => 'pending',
            'expires_at' => now()->addHours(2),
        ]);

        return redirect()->route('qris_test.show', $transaction->reference_code);
    }

    public function show(string $referenceCode)
    {
        $transaction = QrisTestTransaction::where('reference_code', $referenceCode)->firstOrFail();
        $merchant = $this->qrisService->parseMerchantInfo($transaction->qris_payload);

        return view('qris_test.show', compact('transaction', 'merchant'));
    }

    public function uploadProof(Request $request, string $referenceCode)
    {
        $transaction = QrisTestTransaction::where('reference_code', $referenceCode)->firstOrFail();

        if ($transaction->status === 'verified') {
            return back()->with('success', 'Transaksi ini sudah terverifikasi lunas.');
        }

        $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'proof_image.required' => 'Pilih gambar bukti pembayaran terlebih dahulu.',
            'proof_image.image' => 'File harus berupa gambar.',
            'proof_image.mimes' => 'Format gambar yang didukung: JPG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran gambar maksimal 3 MB.',
        ]);

        $file = $request->file('proof_image');
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = strtolower($transaction->reference_code) . '-' . Str::random(8) . '.' . $extension;

        if ($transaction->proof_image) {
            Storage::disk('direct_qris_test')->delete($transaction->proof_image);
        }

        Storage::disk('direct_qris_test')->putFileAs('', $file, $filename);

        $transaction->update([
            'proof_image' => $filename,
            'status' => 'uploaded',
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Silakan cek di Panel Verifikasi untuk mencocokkan nominal unik.');
    }

    public function verifyPanel(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $transactions = QrisTestTransaction::query()
            ->when($status !== '' && in_array($status, ['pending', 'uploaded', 'verified', 'rejected'], true), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($search !== '', function ($q) use ($search) {
                $digitsOnly = preg_replace('/\D+/', '', $search);
                $q->where(function ($sub) use ($search, $digitsOnly) {
                    $sub->where('payer_name', 'LIKE', "%{$search}%")
                        ->orWhere('reference_code', 'LIKE', "%{$search}%")
                        ->orWhere('payer_note', 'LIKE', "%{$search}%");
                    if ($digitsOnly !== '') {
                        $sub->orWhere('total_amount', (int) $digitsOnly)
                            ->orWhere('unique_code', (int) $digitsOnly);
                    }
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => QrisTestTransaction::count(),
            'uploaded' => QrisTestTransaction::where('status', 'uploaded')->count(),
            'pending' => QrisTestTransaction::where('status', 'pending')->count(),
            'verified' => QrisTestTransaction::where('status', 'verified')->count(),
        ];

        $merchant = $this->qrisService->parseMerchantInfo($this->staticPayload());

        return view('qris_test.verify', compact('transactions', 'counts', 'search', 'status', 'merchant'));
    }

    public function verify(Request $request, string $referenceCode)
    {
        $transaction = QrisTestTransaction::where('reference_code', $referenceCode)->firstOrFail();

        $verifier = trim((string) $request->input('verified_by', ''));
        if ($verifier === '') {
            $verifier = auth()->user()?->name ?: 'Admin Demo Keuangan';
        }

        $transaction->update([
            'status' => 'verified',
            'verified_by' => Str::limit($verifier, 100, ''),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Transaksi {$transaction->reference_code} (Rp " . number_format($transaction->total_amount, 0, ',', '.') . ") berhasil diverifikasi LUNAS.");
    }

    public function reject(string $referenceCode)
    {
        $transaction = QrisTestTransaction::where('reference_code', $referenceCode)->firstOrFail();

        $transaction->update([
            'status' => 'rejected',
            'verified_at' => null,
        ]);

        return back()->with('success', "Transaksi {$transaction->reference_code} ditandai ditolak.");
    }

    public function destroy(string $referenceCode)
    {
        $transaction = QrisTestTransaction::where('reference_code', $referenceCode)->firstOrFail();

        if ($transaction->proof_image) {
            Storage::disk('direct_qris_test')->delete($transaction->proof_image);
        }

        $transaction->delete();

        return back()->with('success', "Data uji coba {$referenceCode} telah dihapus.");
    }
}

