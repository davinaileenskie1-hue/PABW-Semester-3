<tr id="loan-row-{{ $loan->id }}">
    <td class="text-secondary">#{{ $loan->id }}</td>
    <td>
        <div class="fw-semibold">{{ $loan->book->judul ?? '-' }}</div>
        <small class="text-secondary">{{ $loan->book->penulis ?? '' }}</small>
    </td>
    <td>
        {{ $loan->user->name ?? '-' }}
        <small class="d-block text-secondary">{{ $loan->user->email ?? '' }}</small>
    </td>
    <td class="small">{{ $loan->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
    <td class="small">{{ $loan->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
    <td>
        {!! $loan->status_badge !!}
        @if ($loan->is_terlambat)
            <span class="badge text-bg-danger">Terlambat</span>
        @endif
    </td>
    <td class="text-end text-nowrap">
        @if ($canManage)
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-loan"
                    data-id="{{ $loan->id }}"
                    data-book="{{ $loan->book_id }}"
                    data-user="{{ $loan->user_id }}"
                    data-pinjam="{{ $loan->tanggal_pinjam?->format('Y-m-d') }}"
                    data-kembali="{{ $loan->tanggal_kembali?->format('Y-m-d') }}"
                    data-status="{{ $loan->status }}"
                    title="Edit">
                <i class="bi bi-pencil"></i>
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-loan"
                    data-id="{{ $loan->id }}"
                    data-name="peminjaman #{{ $loan->id }}"
                    title="Hapus">
                <i class="bi bi-trash"></i>
            </button>
        @else
            <span class="text-secondary small">-</span>
        @endif
    </td>
</tr>
