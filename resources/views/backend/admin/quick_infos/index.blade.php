@extends('layouts.backend')

@section('title', 'Quick Info Ticker')
@section('breadcrumb', 'Konten / Quick Info Ticker')

@section('content')
<div class="space-y-5">
    <div class="min-w-0">
        <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Quick Info Ticker</h1>
        <p class="mt-1 text-[13px] text-[#5F7068]">Kelola tautan informasi cepat yang berjalan di halaman depan situs.</p>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[320px_minmax(0,1fr)] gap-5 items-start">
        {{-- Form Tambah --}}
        <div class="admin-panel overflow-hidden lg:sticky lg:top-6">
            <div class="px-5 py-3.5 border-b border-[#EAEFED]">
                <h2 class="text-[14px] font-semibold text-[#111915]">Tambah Item Ticker</h2>
            </div>

            <form action="{{ route('backend.admin.quick-infos.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label for="quick-info-label" class="block text-[12px] font-semibold text-[#43524B] mb-1">Label Informasi</label>
                    <input id="quick-info-label" type="text" name="label" required placeholder="Contoh: Kurikulum S1 PAI" class="admin-input w-full px-3">
                </div>

                <div>
                    <label for="quick-info-link" class="block text-[12px] font-semibold text-[#43524B] mb-1">Link Tujuan (Opsional)</label>
                    <input id="quick-info-link" type="text" name="link" placeholder="https://... atau /pmb" class="admin-input w-full px-3">
                </div>

                <button type="submit" class="admin-btn-primary w-full">Simpan Item</button>
            </form>
        </div>

        {{-- Daftar Tombol --}}
        <div class="admin-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEFED] flex items-center justify-between gap-2">
                <h2 class="text-[14px] font-semibold text-[#111915]">Daftar Item Aktif</h2>
                <span class="ui-badge ui-badge-neutral tabular-nums">{{ $items->count() }} item</span>
            </div>

            <div class="overflow-x-auto">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">No</th>
                            <th>Label &amp; Tautan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td class="text-center text-[12.5px] text-[#5F7068] tabular-nums">{{ $loop->iteration }}</td>
                            <td>
                                <div class="font-semibold text-[#111915] text-[13px]">{{ $item->label }}</div>
                                @if($item->link)
                                    <div class="text-[12px] text-[#0B4F30] truncate max-w-md mt-0.5">{{ $item->link }}</div>
                                @else
                                    <div class="text-[11.5px] text-[#5F7068] mt-0.5">Tanpa tautan</div>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button" onclick="editItem({{ $item->id }}, @js($item->label), @js($item->link ?? ''))" class="admin-icon-btn" title="Edit item">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </button>
                                    <form action="{{ route('backend.admin.quick-infos.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-icon-btn is-danger" title="Hapus item">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada item quick info.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div id="edit-modal" class="fixed inset-0 bg-[#111915]/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-[#FFFFFF] w-full max-w-md rounded-[8px] border border-[#DCE2DF] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EAEFED] flex items-center justify-between">
            <h3 class="text-[15px] font-semibold text-[#111915]">Edit Item Ticker</h3>
            <button type="button" onclick="closeEditModal()" class="p-1 text-[#5F7068] hover:text-[#111915] rounded-[6px] hover:bg-[#F2F5F3] cursor-pointer" aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <form id="edit-form" method="POST" class="p-5 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit-label" class="block text-[12px] font-semibold text-[#43524B] mb-1">Label Informasi</label>
                <input type="text" name="label" id="edit-label" required class="admin-input w-full px-3">
            </div>

            <div>
                <label for="edit-link" class="block text-[12px] font-semibold text-[#43524B] mb-1">Link Tujuan</label>
                <input type="text" name="link" id="edit-link" class="admin-input w-full px-3">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#EAEFED]">
                <button type="button" onclick="closeEditModal()" class="admin-btn-secondary">Batal</button>
                <button type="submit" class="admin-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function editItem(id, label, link) {
        const modal = document.getElementById('edit-modal');
        document.getElementById('edit-form').action = `/backend/admin/quick-infos/${id}`;
        document.getElementById('edit-label').value = label;
        document.getElementById('edit-link').value = link;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('edit-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
