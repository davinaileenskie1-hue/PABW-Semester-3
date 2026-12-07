@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Peminjaman Buku</h4>
            <p class="text-secondary mb-0 small">
                @if ($canManage)
                    Kelola transaksi peminjaman &mdash; tambah, ubah, dan hapus tanpa refresh halaman (AJAX jQuery).
                @else
                    Daftar peminjaman milik Anda.
                @endif
            </p>
        </div>
        <button class="btn btn-primary" id="btn-add-loan">
            <i class="bi bi-plus-lg me-1"></i>Tambah Peminjaman
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Filter & pencarian (server-side) --}}
            <form method="GET" action="{{ route('loan.index') }}" class="row g-2 mb-3 no-loader">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $keyword }}" class="form-control"
                               placeholder="Cari judul buku atau nama peminjam...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                        <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary" type="submit">Terapkan</button>
                    @if ($keyword !== '' || $status)
                        <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="loan-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">ID</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="loan-body">
                        @forelse ($loans as $loan)
                            @include('loan::partials.row', ['loan' => $loan, 'canManage' => $canManage])
                        @empty
                            <tr id="loan-empty-row">
                                <td colspan="7" class="text-center text-secondary py-5">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary">
                    Menampilkan {{ $loans->firstItem() ?? 0 }}&ndash;{{ $loans->lastItem() ?? 0 }}
                    dari {{ $loans->total() }} peminjaman
                </small>
                {{ $loans->links() }}
            </div>
        </div>
    </div>

    {{-- Modal form peminjaman (dipakai untuk create & update) --}}
    <div class="modal fade" id="loan-modal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="loan-form" novalidate>
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="loan-modal-title">Tambah Peminjaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="book_id" class="form-label">Buku <span class="text-danger">*</span></label>
                                <select name="book_id" id="book_id" class="form-select" required>
                                    <option value="">-- Pilih buku --</option>
                                    @foreach ($books as $book)
                                        <option value="{{ $book->id }}">
                                            {{ $book->judul }} (tersedia: {{ $book->stok_tersedia }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="user_id" class="form-label">Anggota <span class="text-danger">*</span></label>
                                @if ($canManage)
                                    <select name="user_id" id="user_id" class="form-select" required>
                                        <option value="">-- Pilih anggota --</option>
                                        @foreach ($anggota as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                @else
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                                    <input type="hidden" name="user_id" id="user_id" value="{{ auth()->id() }}">
                                    <div class="invalid-feedback"></div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="dikembalikan">Dikembalikan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="loan-submit">
                            <span class="spinner-border spinner-border-sm d-none me-1" id="loan-spinner"></span>
                            <i class="bi bi-save me-1" id="loan-save-icon"></i>
                            <span id="loan-submit-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        const storeUrl = "{{ route('loan.store') }}";
        const updateUrl = "{{ route('loan.update', '__ID__') }}";
        const destroyUrl = "{{ route('loan.destroy', '__ID__') }}";
        const canManage = @json($canManage);

        const modalEl = document.getElementById('loan-modal');
        const modal = new bootstrap.Modal(modalEl);
        const $form = $('#loan-form');
        let mode = 'create';
        let editId = null;

        // ---------- Buka modal: tambah ----------
        $('#btn-add-loan').on('click', function () {
            mode = 'create';
            editId = null;
            $form[0].reset();
            App.clearErrors('#loan-form');
            $('#loan-modal-title').text('Tambah Peminjaman');
            $('#loan-submit-text').text('Simpan');
            $('#tanggal_pinjam').val(new Date().toISOString().slice(0, 10));
            $('#status').val('dipinjam');
            modal.show();
        });

        // ---------- Buka modal: edit ----------
        $(document).on('click', '.btn-edit-loan', function () {
            const btn = $(this);
            mode = 'update';
            editId = btn.data('id');

            $form[0].reset();
            App.clearErrors('#loan-form');
            $('#loan-modal-title').text('Edit Peminjaman #' + editId);
            $('#loan-submit-text').text('Perbarui');

            $('#book_id').val(String(btn.data('book')));
            $('#user_id').val(String(btn.data('user')));
            $('#tanggal_pinjam').val(btn.data('pinjam'));
            $('#tanggal_kembali').val(btn.data('kembali') || '');
            $('#status').val(btn.data('status'));

            modal.show();
        });

        // ---------- Submit via AJAX (FormData + JSON) ----------
        $form.on('submit', function (event) {
            event.preventDefault();
            App.clearErrors('#loan-form');

            const formData = new FormData(this);
            if (mode === 'update') {
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: mode === 'create' ? storeUrl : updateUrl.replace('__ID__', editId),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                beforeSend: function () {
                    $('#loan-submit').prop('disabled', true);
                    $('#loan-spinner').removeClass('d-none');
                    $('#loan-save-icon').addClass('d-none');
                },
                success: function (response) {
                    const $row = $(response.row);
                    $('#loan-empty-row').remove();

                    if (mode === 'create') {
                        $('#loan-body').prepend($row);
                    } else {
                        $('#loan-row-' + response.id).replaceWith($row);
                    }

                    $row.addClass('fade-in');
                    App.toast(response.message, 'success');
                    modal.hide();
                    $form[0].reset();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON) {
                        App.showErrors('#loan-form', xhr.responseJSON.errors || {});
                        App.toast(xhr.responseJSON.message || 'Data belum valid, periksa kembali.', 'danger');
                    } else if (xhr.status === 403) {
                        App.toast('Anda tidak memiliki hak akses untuk aksi ini.', 'danger');
                    } else {
                        App.toast('Terjadi kesalahan pada server (' + xhr.status + ').', 'danger');
                    }
                },
                complete: function () {
                    $('#loan-submit').prop('disabled', false);
                    $('#loan-spinner').addClass('d-none');
                    $('#loan-save-icon').removeClass('d-none');
                }
            });
        });

        // ---------- Hapus via AJAX ----------
        $(document).on('click', '.btn-delete-loan', function () {
            const id = $(this).data('id');
            const name = $(this).data('name');

            App.confirmDelete('Yakin ingin menghapus ' + name + '?', function () {
                $.ajax({
                    url: destroyUrl.replace('__ID__', id),
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (response) {
                        $('#loan-row-' + id).fadeOut(200, function () {
                            $(this).remove();
                            if ($('#loan-body tr').length === 0) {
                                $('#loan-body').html(
                                    '<tr id="loan-empty-row"><td colspan="7" class="text-center text-secondary py-5">' +
                                    '<i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data peminjaman.</td></tr>'
                                );
                            }
                        });
                        App.toast(response.message, 'success');
                    },
                    error: function (xhr) {
                        App.toast(xhr.status === 403
                            ? 'Anda tidak memiliki hak akses untuk menghapus data ini.'
                            : 'Gagal menghapus data.', 'danger');
                    }
                });
            });
        });
    });
</script>
@endpush
