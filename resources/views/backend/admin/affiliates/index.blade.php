@extends('layouts.backend')

@section('title', 'Manajemen Afiliasi')
@section('breadcrumb', 'PMB / Afiliasi')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Manajemen Afiliasi</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola program referral, kode afiliator, dan komisi pendaftaran PMB.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.affiliates.commissions') }}" class="admin-btn-secondary">Data Komisi</a>
            <a href="{{ route('backend.admin.affiliates.tiers') }}" class="admin-btn-secondary">Tier Komisi</a>
            <button type="button" onclick="document.getElementById('addAffiliateModal').classList.remove('hidden')" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Afiliator</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    {{-- Table Panel --}}
    <div class="admin-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB] flex items-center justify-between gap-2">
            <h2 class="text-[14px] font-semibold text-[#111915]">Daftar Afiliator</h2>
            <span class="text-[12px] text-[#5F7068] tabular-nums">Total: {{ number_format($affiliates->total()) }} afiliator</span>
        </div>

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Afiliator</th>
                        <th>Kode &amp; Link Referral</th>
                        <th class="text-center">Total Referral</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($affiliates as $index => $aff)
                    <tr>
                        <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ $affiliates->firstItem() + $index }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-[6px] bg-[#EEF6F1] border border-[#C3DFCE] text-[#115133] text-[12px] font-bold inline-flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(trim((string) $aff->display_name), 0, 1) ?: 'A') }}
                                </span>
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#111915] text-[13px] truncate">{{ $aff->display_name }}</div>
                                    <div class="text-[11.5px] text-[#5F7068]">
                                        {{ $aff->user ? strtoupper($aff->user->role) : 'EKSTERNAL' }} &middot; <span class="font-mono">{{ $aff->display_whatsapp }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-[12px] font-semibold text-[#0B4F30] bg-[#ECF7F0] border border-[#B7DEC6] px-2 py-0.5 rounded-[4px]">{{ $aff->affiliate_code }}</span>
                                <button type="button" onclick="copyLink('{{ $aff->link }}')" class="admin-icon-btn w-6 h-6" title="Salin link referral" aria-label="Salin link referral">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                </button>
                            </div>
                            <div class="text-[11px] text-[#5F7068] truncate max-w-[240px] mt-0.5">{{ $aff->link }}</div>
                        </td>
                        <td class="text-center tabular-nums">
                            <span class="font-semibold text-[#111915]">{{ $aff->registrations_count }}</span>
                            <span class="text-[11.5px] text-[#5F7068]">pendaftar</span>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('backend.admin.affiliates.toggle', $aff) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="ui-badge cursor-pointer {{ $aff->is_active ? 'ui-badge-success' : 'ui-badge-danger' }}">
                                    {{ $aff->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <form action="{{ route('backend.admin.affiliates.destroy', $aff) }}" method="POST" onsubmit="return confirm('Hapus afiliator ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-icon-btn is-danger" title="Hapus afiliator">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada data afiliator.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($affiliates->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $affiliates->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Tambah Afiliator --}}
<div id="addAffiliateModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-[#111915]/40" onclick="document.getElementById('addAffiliateModal').classList.add('hidden')"></div>
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="bg-[#FFFFFF] rounded-[8px] border border-[#DCE2DF] w-full max-w-md overflow-hidden" x-data="{ mode: 'internal', userId: '' }">
            <div class="px-5 py-4 border-b border-[#EAEFED] flex items-center justify-between">
                <h3 class="text-[15px] font-semibold text-[#111915]">Tambah Afiliator</h3>
                <button type="button" onclick="document.getElementById('addAffiliateModal').classList.add('hidden')" class="p-1 text-[#5F7068] hover:text-[#111915] rounded-[6px] hover:bg-[#F2F5F3] cursor-pointer" aria-label="Tutup modal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <form action="{{ route('backend.admin.affiliates.store') }}" method="POST" class="p-5 space-y-4">
                @csrf

                <div class="grid grid-cols-2 rounded-[6px] border border-[#DCE2DF] bg-[#FAFBFB] p-0.5">
                    <button type="button" @click="mode = 'internal'" :class="mode == 'internal' ? 'bg-[#0B4F30] text-white font-semibold' : 'text-[#43524B]'" class="py-1.5 rounded-[5px] text-[12px] transition-colors cursor-pointer">Internal (User)</button>
                    <button type="button" @click="mode = 'external'; userId = ''" :class="mode == 'external' ? 'bg-[#0B4F30] text-white font-semibold' : 'text-[#43524B]'" class="py-1.5 rounded-[5px] text-[12px] transition-colors cursor-pointer">Eksternal</button>
                </div>

                <div x-show="mode == 'internal'">
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Pilih User</label>
                    <select name="user_id" x-model="userId" class="admin-select w-full px-3">
                        <option value="">Pilih Mahasiswa / Dosen</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="mode == 'external'" class="space-y-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Nama Lengkap</label>
                        <input type="text" name="name" :required="mode == 'external'" placeholder="Nama afiliator" class="admin-input w-full px-3">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Nomor WhatsApp</label>
                        <input type="tel" name="whatsapp_number" :required="mode == 'external'" placeholder="0812..." class="admin-input w-full px-3">
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#43524B] mb-1">Kode Referral</label>
                    <div class="flex gap-2">
                        <input type="text" id="affiliate_code_input" name="affiliate_code" required placeholder="MTL001" class="admin-input flex-1 px-3 font-mono uppercase">
                        <button type="button" onclick="generateRandomCode()" class="admin-btn-secondary h-[34px]">Generate</button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#EAEFED]">
                    <button type="button" onclick="document.getElementById('addAffiliateModal').classList.add('hidden')" class="admin-btn-secondary">Batal</button>
                    <button type="submit" class="admin-btn-primary">Simpan Afiliator</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function copyLink(link) {
        navigator.clipboard.writeText(link).then(() => {
            if (window.showAdminToast) {
                window.showAdminToast('Link referral berhasil disalin.', false);
            }
        });
    }

    function generateRandomCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = 'MTL';
        for (let i = 0; i < 4; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('affiliate_code_input').value = code;
    }
</script>
@endsection
