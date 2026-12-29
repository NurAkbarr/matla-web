@extends('layouts.backend')

@section('title', 'Manajemen User')
@section('breadcrumb', 'User Management')

@section('content')
<div class="space-y-5">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Daftar Pengguna</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Kelola seluruh akun sivitas akademika dan pengelola sistem.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('backend.admin.users.create') }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Tambah User</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert-success">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="admin-alert-danger">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Main Table Panel --}}
    <div class="admin-panel overflow-hidden">
        {{-- Search & Role Filter Toolbar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB]">
            <form action="{{ route('backend.admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan nama, NIM, atau email..."
                           aria-label="Cari pengguna"
                           class="admin-input w-full pl-8 pr-3">
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <select name="role"
                            onchange="this.form.submit()"
                            aria-label="Filter role pengguna"
                            class="admin-select px-3 pr-8 min-w-[180px] cursor-pointer">
                        <option value="">Semua Role</option>
                        @foreach($roles as $r)
                            <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $r)) }}
                            </option>
                        @endforeach
                    </select>
                    @if(request('search') || request('role'))
                        <a href="{{ route('backend.admin.users.index') }}" class="admin-btn-secondary h-[34px] text-[12px]">Reset</a>
                    @endif
                </div>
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
                <span class="text-[12.5px] font-semibold text-[#B42318] tabular-nums" id="selectedCount">0 pengguna terpilih</span>
                <button type="button" onclick="confirmBulkDelete()" class="admin-btn-danger h-8">
                    Hapus Terpilih
                </button>
            </div>
        </div>
        @endif

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                        <th class="w-10 text-center">
                            <input type="checkbox" id="selectAll" aria-label="Pilih semua pengguna" class="w-3.5 h-3.5 accent-[#0B4F30] cursor-pointer">
                        </th>
                        @endif
                        <th>Nama Pengguna</th>
                        <th>Email / Kontak</th>
                        <th>Role</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    @php
                        $roleBadgeClass = match ($user->role) {
                            'super_admin', 'admin' => 'ui-badge-adm',
                            'dosen' => 'ui-badge-dsn',
                            'mahasiswa' => 'ui-badge-mhs',
                            default => 'ui-badge-neutral',
                        };
                        $initial = strtoupper(substr(trim((string) $user->name), 0, 1) ?: 'U');
                        $hasCustomAvatar = $user->avatar_url && !str_contains($user->avatar_url, 'ui-avatars');
                    @endphp
                    <tr>
                        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                        <td class="text-center">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" aria-label="Pilih {{ $user->name }}" class="user-checkbox w-3.5 h-3.5 accent-[#0B4F30] cursor-pointer" onclick="updateBulkDeleteUI()">
                        </td>
                        @endif
                        <td>
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($hasCustomAvatar)
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-7 h-7 rounded-[6px] object-cover border border-[#DCE2DF] shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-[6px] bg-[#EEF6F1] border border-[#C3DFCE] text-[#115133] text-[12px] font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ $initial }}</span>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#111915] text-[13px] capitalize truncate">{{ strtolower($user->name) }}</div>
                                    @if($user->nim)
                                        <div class="font-mono text-[11.5px] text-[#5F7068]">{{ $user->nim }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-[13px] text-[#43524B]">
                            @if($user->email)
                                {{ strtolower($user->email) }}
                            @else
                                <span class="text-[12px] text-[#5F7068] font-mono">{{ $user->phone ?: 'Tanpa email' }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="ui-badge {{ $roleBadgeClass }} uppercase">
                                {{ str_replace('_', ' ', $user->role) }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.users.show', $user) }}" class="admin-icon-btn" title="Detail User" aria-label="Detail {{ $user->name }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('backend.admin.users.edit', $user) }}" class="admin-icon-btn" title="Edit User" aria-label="Edit {{ $user->name }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @if((Auth::user()->role === 'super_admin' || (Auth::user()->role === 'admin' && !in_array($user->role, ['admin', 'super_admin']))) && auth()->id() !== $user->id && $user->role !== 'super_admin')
                                <form action="{{ route('backend.admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-icon-btn is-danger" title="Hapus User" aria-label="Hapus {{ $user->name }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ in_array(Auth::user()->role, ['super_admin', 'admin']) ? 5 : 4 }}" class="py-10 text-center text-[13px] text-[#5F7068]">
                            Data pengguna tidak ditemukan.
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

@if(in_array(Auth::user()->role, ['super_admin', 'admin']))
<script>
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
            selectedCountText.innerText = checkedCount + ' pengguna terpilih';
        } else {
            actionContainer.classList.add('hidden');
        }

        if (selectAllBtn) {
            selectAllBtn.checked = checkedCount === checkboxes.length && checkboxes.length > 0;
        }
    }

    function confirmBulkDelete() {
        if (confirm('PERINGATAN! Anda yakin ingin menghapus massal semua pengguna yang dipilih? Tindakan ini tidak dapat dibatalkan.')) {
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
</script>
@endif
@endsection
