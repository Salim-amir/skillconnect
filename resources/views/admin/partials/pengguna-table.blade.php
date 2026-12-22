<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Alamat Email</th>
                <th>Role</th>
                <th>Tanggal Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
            <tr>
                <td data-label="ID" style="color: #8f9bd8; font-weight: 600;">#{{ $users->firstItem() + $i }}</td>
                <td data-label="Nama Lengkap" style="font-weight: 700; color: #1c2766;">{{ $user->name }}</td>
                <td data-label="Alamat Email">{{ $user->email }}</td>
                <td data-label="Role">
                    @if($user->role === 'admin')
                        <span class="badge admin">Admin</span>
                    @elseif($user->role === 'creator')
                        <span class="badge creator">Creator</span>
                    @else
                        <span class="badge member">Member</span>
                    @endif
                </td>

                <td data-label="Bergabung" style="color: #8f9bd8;">
                    {{ $user->created_at->format('d M Y') }}
                </td>
                <td data-label="Aksi">
                    @php
                        $userSkillsData = $user->skills->map(function ($s) {
                            return [
                                'nama_skill' => $s->nama_skill,
                                'tingkat_keahlian' => $s->pivot->tingkat_keahlian ?? 'Beginner',
                            ];
                        })->values();
                    @endphp

                    <div class="action-buttons">
                        @if($user->id !== Auth::id())
                        <button type="button" class="action-link view"
                            onclick="openViewModal(this)"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-role="{{ $user->role }}"
                            data-foto="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : '' }}"
                            data-cv="{{ $user->cv_path ?? '' }}"
                            data-portofolio="{{ $user->portofolio ?? '' }}"
                            data-skills='@json($userSkillsData)'>View</button>
                        @endif

                        @if($user->id !== Auth::id())
                        <button type="button" class="action-link edit"
                            onclick="openEditModal(this)"
                            data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-role="{{ $user->role }}">Edit Role</button>
                        @endif

                        @if(strtolower($user->role) !== 'admin' && $user->id !== Auth::id())
                            @if(($user->active_paid_created_projects_count ?? 0) > 0)
                                <button type="button" class="action-link delete disabled" disabled
                                    title="Tidak dapat dihapus: memiliki {{ $user->active_paid_created_projects_count }} proyek aktif yang sudah dibayar lunas dan belum selesai (belum ada fitur refund)">Hapus</button>
                            @else
                                <button type="button" class="action-link delete"
                                    onclick="openDeleteModal(this)"
                                    data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-email="{{ $user->email }}"
                                    data-role="{{ $user->role }}"
                                    data-created-projects="{{ $user->created_projects_count ?? 0 }}"
                                    data-joined-projects="{{ $user->joined_projects_count ?? 0 }}"
                                    data-url="{{ route('pengguna.destroy', $user->id) }}">Hapus</button>
                            @endif
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="6" class="empty-state-cell">
                    @if(!empty($isSearchActive))
                        Pengguna dengan nama lengkap <strong>"{{ $search }}"</strong> tidak ditemukan.
                    @else
                        Belum ada data pengguna.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
<div class="pagination-bar">
    <div class="pagination-info">
        Menampilkan {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
    </div>
    <div class="pagination-controls">
        @if($users->onFirstPage())
            <span class="page-btn disabled">&laquo; Sebelumnya</span>
        @else
            <a href="{{ $users->previousPageUrl() }}" class="page-btn">&laquo; Sebelumnya</a>
        @endif

        @for($p = 1; $p <= $users->lastPage(); $p++)
            @if($p == $users->currentPage())
                <span class="page-btn active">{{ $p }}</span>
            @else
                <a href="{{ $users->url($p) }}" class="page-btn">{{ $p }}</a>
            @endif
        @endfor

        @if($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="page-btn">Berikutnya &raquo;</a>
        @else
            <span class="page-btn disabled">Berikutnya &raquo;</span>
        @endif
    </div>
</div>
@endif
