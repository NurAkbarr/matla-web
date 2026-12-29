@extends('layouts.backend')

@section('title', 'Manajemen Mahasiswa')
@section('breadcrumb', 'Akademik / Mahasiswa')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Manajemen Mahasiswa</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola data, angkatan, status akademik, dan import/export mahasiswa.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{-- Export / Import Dropdown --}}
            <div class="relative">
                <button type="button" onclick="toggleImportDropdown()" class="admin-btn-secondary">
                    <svg class="w-4 h-4 text-[#0B4F30]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Import / Export</span>
                </button>

                <div id="import-export-dropdown" style="display: none;" class="absolute right-0 mt-1.5 w-52 bg-[#FFFFFF] rounded-[8px] border border-[#DCE2DF] z-40 overflow-hidden py-1">
                    <button type="button" onclick="document.getElementById('import-modal').style.display='flex'; document.getElementById('import-export-dropdown').style.display='none';" class="w-full text-left px-3.5 py-2 text-[12.5px] font-medium text-[#111915] hover:bg-[#157347] hover:text-white transition-colors flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                        <span>Import CSV (Excel)</span>
                    </button>
                    <a href="{{ route('backend.admin.mahasiswa.export.excel', request()->query()) }}" class="px-3.5 py-2 text-[12.5px] font-medium text-[#111915] hover:bg-[#157347] hover:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>Download CSV</span>
                    </a>
                    <a href="{{ route('backend.admin.mahasiswa.export.pdf', request()->query()) }}" target="_blank" class="px-3.5 py-2 text-[12.5px] font-medium text-[#111915] hover:bg-[#157347] hover:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        <span>Cetak PDF / Print</span>
                    </a>
                </div>
            </div>

            <a href="{{ route('backend.admin.users.create', ['role' => 'mahasiswa']) }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Mahasiswa</span>
            </a>
        </div>
    </div>

    {{-- Modal Import CSV --}}
    <div id="import-modal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#111915]/45 p-4">
        <div onclick="document.getElementById('import-modal').style.display='none'" class="absolute inset-0"></div>
        <div class="relative bg-[#FFFFFF] rounded-[8px] border border-[#DCE2DF] w-full max-w-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-[#EAEFED] flex justify-between items-center">
                <h3 class="text-[15px] font-semibold text-[#111915]">Import Data Mahasiswa</h3>
                <button type="button" onclick="document.getElementById('import-modal').style.display='none'" class="p-1 text-[#5F7068] hover:text-[#111915] rounded-[6px] hover:bg-[#F2F5F3] cursor-pointer" aria-label="Tutup modal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <form action="{{ route('backend.admin.mahasiswa.import') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf
                <div class="bg-[#EEF4FB] border border-[#C2D6EE] p-4 rounded-[6px] text-[#1D4678] space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-[12px] font-semibold uppercase tracking-wide">Format Kolom CSV</h4>
                        <a href="data:text/csv;charset=utf-8,%EF%BB%BFNIM%2CNama%2CEmail%2CNo%20Telepon%2CProgram%20Studi%2CAngkatan%2CSemester%2CStatus%2CJenis%20Kelamin%0A202601001%2CBudi%20Santoso%2Cbudi%40example.com%2C08123456789%2CPendidikan%20Agama%20Islam%2C2026%2C1%2CAKTIF%2CL" download="template_mahasiswa.csv" class="text-[12px] font-semibold underline hover:no-underline inline-flex items-center gap-1">
                            Unduh Template
                        </a>
                    </div>
                    <p class="text-[12.5px] leading-relaxed">
                        Kolom: <strong>1: NIM, 2: Nama, 3: Email, 4: No Telepon, 5: Program Studi, 6: Angkatan, 7: Semester, 8: Status, 9: Jenis Kelamin</strong>.
                    </p>
                    <p class="text-[12px]">Password awal akun baru: <strong>password123</strong>. Mahasiswa yang sudah terdaftar akan diperbarui datanya tanpa mereset password.</p>
                </div>

                <div>
                    <label class="block text-[12.5px] font-semibold text-[#111915] mb-1.5">Pilih File CSV (Maks. 4MB)</label>
                    <input type="file" name="csv_file" accept=".csv" required class="block w-full text-[12.5px] text-[#43524B] file:mr-3 file:py-2 file:px-3 file:rounded-[6px] file:border file:border-[#DCE2DF] file:text-[12px] file:font-semibold file:bg-[#FAFBFB] file:text-[#111915] hover:file:bg-[#EDF7F1] border border-dashed border-[#C6D0CA] rounded-[6px] p-3 cursor-pointer">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#EAEFED]">
                    <button type="button" onclick="document.getElementById('import-modal').style.display='none'" class="admin-btn-secondary">Batal</button>
                    <button type="submit" class="admin-btn-primary">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Main Panel --}}
    <div class="admin-panel overflow-hidden">
        {{-- Filter Toolbar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
            <form action="{{ route('backend.admin.mahasiswa') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIM, WA..." aria-label="Cari mahasiswa" class="admin-input w-full pl-8 pr-3">
                </div>

                <select name="program_studi" onchange="this.form.submit()" aria-label="Filter Program Studi" class="admin-select px-3 cursor-pointer">
                    <option value="">Semua Program Studi</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->nama }}" {{ request('program_studi') == $prodi->nama ? 'selected' : '' }}>{{ $prodi->nama }}</option>
                    @endforeach
                </select>

                <select name="angkatan" onchange="this.form.submit()" aria-label="Filter Angkatan" class="admin-select px-3 cursor-pointer">
                    <option value="">Semua Angkatan</option>
                    @foreach($angkatans as $year)
                        <option value="{{ $year }}" {{ request('angkatan') == $year ? 'selected' : '' }}>Angkatan {{ $year }}</option>
                    @endforeach
                </select>

                <select name="semester" onchange="this.form.submit()" aria-label="Filter Semester" class="admin-select px-3 cursor-pointer">
                    <option value="">Semua Semester</option>
                    @foreach($semesters as $smt)
                        <option value="{{ $smt }}" {{ request('semester') == $smt ? 'selected' : '' }}>Semester {{ $smt }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" aria-label="Filter Status" class="admin-select px-3 cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="AKTIF" {{ request('status') == 'AKTIF' ? 'selected' : '' }}>Aktif</option>
                    <option value="CUTI" {{ request('status') == 'CUTI' ? 'selected' : '' }}>Cuti</option>
                    <option value="KELUAR" {{ request('status') == 'KELUAR' ? 'selected' : '' }}>Keluar</option>
                    <option value="LULUS" {{ request('status') == 'LULUS' ? 'selected' : '' }}>Lulus</option>
                </select>
            </form>
        </div>

        {{-- Hidden Bulk Delete Form --}}
        <form action="{{ route('backend.admin.users.bulk_delete') }}" method="POST" id="bulkDeleteForm" class="hidden">
            @csrf
            <div id="hiddenInputsContainer"></div>
        </form>

        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
        <div class="px-5 py-2.5 border-b border-[#F5C2C2] bg-[#FEF2F2] hidden" id="bulkActionContainer">
            <div class="flex items-center justify-between gap-3">
                <span class="text-[12.5px] font-semibold text-[#B42318] tabular-nums" id="selectedCount">0 mahasiswa terpilih</span>
                <button type="button" onclick="confirmBulkDelete()" class="admin-btn-danger h-8">
                    Hapus Terpilih
                </button>
            </div>
        </div>
        @endif

        {{-- Data Table --}}
        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                        <th class="w-10 text-center">
                            <input type="checkbox" id="selectAll" aria-label="Pilih semua mahasiswa" class="w-3.5 h-3.5 accent-[#0B4F30] cursor-pointer">
                        </th>
                        @endif
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Kontak</th>
                        <th class="text-center">Angkatan / Smt</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                    @php
                        $displayNim = $user->nim;
                        if ($displayNim && is_numeric($displayNim) && str_contains(strtoupper((string)$displayNim), 'E')) {
                            $displayNim = number_format((float)$displayNim, 0, '', '');
                        }
                        $displayPhone = $user->phone;
                        $cleanPhone = null;
                        if ($displayPhone) {
                            if (is_numeric($displayPhone) && str_contains(strtoupper((string)$displayPhone), 'E')) {
                                $displayPhone = number_format((float)$displayPhone, 0, '', '');
                            }
                            $cleanPhone = preg_replace('/[^0-9]/', '', $displayPhone);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
                        }
                        $statusMhs = strtoupper(trim((string) ($user->status ?: 'AKTIF')));
                        $statusBadge = match ($statusMhs) {
                            'AKTIF', 'LULUS' => 'ui-badge-success',
                            'CUTI' => 'ui-badge-warning',
                            default => 'ui-badge-danger',
                        };
                    @endphp
                    <tr>
                        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                        <td class="text-center">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" aria-label="Pilih {{ $user->name }}" class="user-checkbox w-3.5 h-3.5 accent-[#0B4F30] cursor-pointer" onclick="updateBulkDeleteUI()">
                        </td>
                        @endif
                        <td>
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($user->avatar_url && !str_contains($user->avatar_url, 'ui-avatars'))
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-7 h-7 rounded-[6px] object-cover border border-[#DCE2DF] shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-[6px] bg-[#EEF6F1] border border-[#C3DFCE] text-[#115133] text-[12px] font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#111915] text-[13px] truncate">{{ $user->name }}</div>
                                    @if(!empty($user->education['program_studi']))
                                        <div class="text-[11.5px] text-[#5F7068] truncate max-w-[220px]" title="{{ $user->education['program_studi'] }}">{{ $user->education['program_studi'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap">
                            @if($displayNim)
                                <span class="font-mono text-[12px] font-semibold text-[#0B4F30]">{{ $displayNim }}</span>
                            @else
                                <span class="text-[#5F7068] text-[12px]">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-[12.5px] text-[#43524B] truncate max-w-[210px]">{{ strtolower($user->email) }}</div>
                            @if($cleanPhone)
                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1 mt-0.5 font-mono text-[11.5px] text-[#0B4F30] hover:underline" title="Hubungi via WhatsApp">
                                    {{ $displayPhone }}
                                </a>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap tabular-nums text-[12.5px] text-[#43524B]">
                            {{ $user->angkatan ?? '-' }} <span class="text-[#C6D0CA] mx-0.5">/</span> Smt {{ $user->semester ?? '-' }}
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <span class="ui-badge {{ $statusBadge }}">{{ $statusMhs }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.users.show', $user) }}" class="admin-icon-btn" title="Detail">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>
                                <a href="{{ route('backend.admin.users.ktm', $user) }}" target="_blank" class="admin-icon-btn" title="Lihat & Cetak KTM">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                                </a>
                                <a href="{{ route('backend.admin.users.edit', $user) }}" class="admin-icon-btn" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                                @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                                <form action="{{ route('backend.admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus mahasiswa ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn is-danger" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ in_array(Auth::user()->role, ['super_admin', 'admin']) ? 7 : 6 }}" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Data mahasiswa tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="px-5 py-3.5 bg-[#FAFBFB] border-t border-[#EAEFED]">
            {{ $users->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function toggleImportDropdown() {
        const dropdown = document.getElementById('import-export-dropdown');
        dropdown.style.display = (dropdown.style.display === 'none' || dropdown.style.display === '') ? 'block' : 'none';
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('import-export-dropdown');
        const button = event.target.closest('button[onclick="toggleImportDropdown()"]');
        if (dropdown && !button && !dropdown.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });

    @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
    const selectAllBtn = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const actionContainer = document.getElementById('bulkActionContainer');
    const selectedCountText = document.getElementById('selectedCount');
    const form = document.getElementById('bulkDeleteForm');

    if (selectAllBtn) {
        selectAllBtn.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBulkDeleteUI();
        });
    }

    function updateBulkDeleteUI() {
        const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
        if (checkedCount > 0) {
            actionContainer.classList.remove('hidden');
            selectedCountText.innerText = checkedCount + ' mahasiswa terpilih';
        } else {
            actionContainer.classList.add('hidden');
        }

        if (selectAllBtn) {
            selectAllBtn.checked = checkedCount === checkboxes.length && checkboxes.length > 0;
        }
    }

    function confirmBulkDelete() {
        if (confirm('PERINGATAN! Anda yakin ingin menghapus massal semua mahasiswa yang dipilih? Tindakan ini tidak dapat dibatalkan.')) {
            const container = document.getElementById('hiddenInputsContainer');
            container.innerHTML = '';

            document.querySelectorAll('.user-checkbox:checked').forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });

            form.submit();
        }
    }
    @endif
</script>
@endsection
