@extends('layouts.backend')

@section('title', 'Direktori Dosen')
@section('breadcrumb', 'Akademik / Dosen')

@section('content')
<div class="space-y-5" x-data="{ q: '' }">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-[22px] font-bold text-[#111915] tracking-[-0.02em] leading-tight">Direktori Dosen</h1>
            <p class="mt-1 text-[13px] text-[#5F7068]">Daftar staf pengajar dan dosen aktif Matla Islamic Academy.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('backend.admin.users.create', ['role' => 'dosen']) }}" class="admin-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Tambah Dosen</span>
            </a>
        </div>
    </div>

    <div class="admin-panel overflow-hidden">
        {{-- Live Search Toolbar --}}
        <div class="px-5 py-3.5 border-b border-[#EAEFED] bg-[#FAFBFB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-sm">
                <svg class="w-3.5 h-3.5 text-[#5F7068] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                </svg>
                <input type="search"
                       x-model="q"
                       placeholder="Cari nama atau email dosen..."
                       aria-label="Cari dosen"
                       class="admin-input w-full pl-8 pr-3">
            </div>
            <span class="text-[12px] text-[#5F7068] tabular-nums">Total: {{ $users->count() }} dosen</span>
        </div>

        <div class="overflow-x-auto">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Profil Dosen</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    @php
                        $initial = strtoupper(substr(trim((string) $user->name), 0, 1) ?: 'D');
                        $hasCustomAvatar = $user->avatar_url && !str_contains($user->avatar_url, 'ui-avatars');
                        $searchBlob = strtolower($user->name . ' ' . ($user->email ?? ''));
                    @endphp
                    <tr x-show="!q.trim() || @js($searchBlob).includes(q.trim().toLowerCase())">
                        <td>
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($hasCustomAvatar)
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-7 h-7 rounded-[6px] object-cover border border-[#DCE2DF] shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-[6px] bg-[#EEF4FB] border border-[#C2D6EE] text-[#1D4678] text-[12px] font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ $initial }}</span>
                                @endif
                                <span class="font-semibold text-[#111915] text-[13px] capitalize truncate">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[#43524B]">{{ $user->email ?: '-' }}</td>
                        <td>
                            <span class="ui-badge ui-badge-dsn uppercase">{{ $user->role }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('backend.admin.users.show', $user) }}" class="admin-icon-btn" title="Detail Profil" aria-label="Detail {{ $user->name }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('backend.admin.users.edit', $user) }}" class="admin-icon-btn" title="Edit Dosen" aria-label="Edit {{ $user->name }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-[13px] text-[#5F7068]">Belum ada data dosen terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
