import { ConfirmDialog } from '@/components/confirm-dialog';
import { Pagination } from '@/components/pagination';
import { ToastStack, type ToastItem, type ToastType } from '@/components/toast';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/app-layout';
import { type Loan, type Paginated, type SharedData } from '@/types';
import { Head, router, usePage } from '@inertiajs/react';
import { CalendarPlus, LoaderCircle, Pencil, Search, Trash2 } from 'lucide-react';
import { FormEvent, useEffect, useRef, useState } from 'react';

interface LoansIndexProps {
    loans: Paginated<Loan>;
    books: { id: number; judul: string; stok_tersedia: number }[];
    anggota: { id: number; name: string }[];
    canManage: boolean;
    filters: { q: string; status: string | null };
}

interface LoanFormState {
    book_id: string;
    user_id: string;
    tanggal_pinjam: string;
    tanggal_kembali: string;
    status: 'dipinjam' | 'dikembalikan';
}

const today = () => new Date().toISOString().slice(0, 10);

/** Ambil token XSRF dari cookie agar fetch() lolos proteksi CSRF Laravel */
function xsrfToken(): string {
    const match = document.cookie.split('; ').find((cookie) => cookie.startsWith('XSRF-TOKEN='));

    return match ? decodeURIComponent(match.split('=').slice(1).join('=')) : '';
}

const selectClass =
    'border-input bg-background focus-visible:ring-ring h-10 w-full rounded-md border px-3 text-sm focus-visible:ring-2 focus-visible:outline-none disabled:opacity-50';

export default function LoansIndex({ loans, books, anggota, canManage, filters }: LoansIndexProps) {
    const { auth } = usePage<SharedData>().props;

    const [rows, setRows] = useState<Loan[]>(loans.data);
    const [keyword, setKeyword] = useState(filters.q ?? '');
    const [statusFilter, setStatusFilter] = useState(filters.status ?? '');
    const [searching, setSearching] = useState(false);

    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState<Loan | null>(null);
    const [form, setForm] = useState<LoanFormState>({
        book_id: '',
        user_id: canManage ? '' : String(auth.user.id),
        tanggal_pinjam: today(),
        tanggal_kembali: '',
        status: 'dipinjam',
    });
    const [errors, setErrors] = useState<Record<string, string[]>>({});
    const [submitting, setSubmitting] = useState(false);

    const [target, setTarget] = useState<Loan | null>(null);
    const [deleting, setDeleting] = useState(false);

    const [toasts, setToasts] = useState<ToastItem[]>([]);
    const toastId = useRef(0);

    useEffect(() => {
        setRows(loans.data);
    }, [loans.data]);

    const pushToast = (type: ToastType, message: string) => {
        toastId.current += 1;
        setToasts((prev) => [...prev, { id: toastId.current, type, message }]);
    };

    const closeToast = (id: number) => setToasts((prev) => prev.filter((item) => item.id !== id));

    /* ----------------------------- Pencarian ----------------------------- */
    const submitFilter = (event: FormEvent) => {
        event.preventDefault();
        setSearching(true);
        router.get(
            '/loans',
            { q: keyword, status: statusFilter || undefined },
            { preserveState: true, preserveScroll: true, replace: true, onFinish: () => setSearching(false) },
        );
    };

    /* ------------------------------ Modal -------------------------------- */
    const openCreate = () => {
        setEditing(null);
        setErrors({});
        setForm({
            book_id: '',
            user_id: canManage ? '' : String(auth.user.id),
            tanggal_pinjam: today(),
            tanggal_kembali: '',
            status: 'dipinjam',
        });
        setModalOpen(true);
    };

    const openEdit = (loan: Loan) => {
        setEditing(loan);
        setErrors({});
        setForm({
            book_id: String(loan.book_id),
            user_id: String(loan.user_id),
            tanggal_pinjam: loan.tanggal_pinjam,
            tanggal_kembali: loan.tanggal_kembali ?? '',
            status: loan.status,
        });
        setModalOpen(true);
    };

    /* --------------------- Simpan via fetch() + FormData ------------------ */
    const submit = async (event: FormEvent) => {
        event.preventDefault();
        setSubmitting(true);
        setErrors({});

        const formData = new FormData();
        Object.entries(form).forEach(([key, value]) => formData.append(key, value));

        if (editing) {
            formData.append('_method', 'PUT');
        }

        try {
            const response = await fetch(editing ? `/loans/${editing.id}` : '/loans', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': xsrfToken(),
                },
                body: formData,
            });

            const payload = await response.json();

            if (!response.ok) {
                if (response.status === 422 && payload.errors) {
                    setErrors(payload.errors);
                    pushToast('error', payload.message ?? 'Data belum valid, periksa kembali form.');
                } else if (response.status === 403) {
                    pushToast('error', 'Anda tidak memiliki hak akses untuk aksi ini.');
                } else {
                    pushToast('error', payload.message ?? `Terjadi kesalahan (${response.status}).`);
                }
                return;
            }

            const saved: Loan = payload.data;

            setRows((prev) => (editing ? prev.map((row) => (row.id === saved.id ? saved : row)) : [saved, ...prev]));
            pushToast('success', payload.message);
            setModalOpen(false);
        } catch {
            pushToast('error', 'Tidak dapat terhubung ke server.');
        } finally {
            setSubmitting(false);
        }
    };

    /* ------------------------- Hapus via fetch() ------------------------- */
    const remove = async () => {
        if (!target) return;

        setDeleting(true);

        try {
            const response = await fetch(`/loans/${target.id}`, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': xsrfToken(),
                },
            });

            const payload = await response.json();

            if (response.ok) {
                setRows((prev) => prev.filter((row) => row.id !== target.id));
                pushToast('success', payload.message);
                setTarget(null);
            } else {
                pushToast('error', payload.message ?? 'Gagal menghapus data.');
            }
        } catch {
            pushToast('error', 'Tidak dapat terhubung ke server.');
        } finally {
            setDeleting(false);
        }
    };

    return (
        <AppLayout breadcrumbs={[{ title: 'Peminjaman', href: '/loans' }]}>
            <Head title="Peminjaman" />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Peminjaman Buku</h1>
                        <p className="text-muted-foreground text-sm">
                            {canManage
                                ? 'Tambah, ubah, dan hapus transaksi lewat AJAX fetch() tanpa refresh halaman.'
                                : 'Daftar peminjaman milik Anda.'}
                        </p>
                    </div>
                    <Button onClick={openCreate}>
                        <CalendarPlus className="size-4" />
                        Tambah Peminjaman
                    </Button>
                </div>

                <Card>
                    <CardContent className="p-4">
                        <form onSubmit={submitFilter} className="mb-4 flex flex-wrap gap-2">
                            <div className="relative min-w-64 flex-1">
                                <Search className="text-muted-foreground absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                                <Input
                                    value={keyword}
                                    onChange={(e) => setKeyword(e.target.value)}
                                    placeholder="Cari judul buku atau nama peminjam..."
                                    className="pl-9"
                                />
                            </div>
                            <select
                                value={statusFilter}
                                onChange={(e) => setStatusFilter(e.target.value)}
                                className={`${selectClass} sm:w-44`}
                            >
                                <option value="">Semua status</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="dikembalikan">Dikembalikan</option>
                            </select>
                            <Button type="submit" variant="outline" disabled={searching}>
                                {searching ? <LoaderCircle className="size-4 animate-spin" /> : <Search className="size-4" />}
                                Terapkan
                            </Button>
                            {(filters.q || filters.status) && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    onClick={() => {
                                        setKeyword('');
                                        setStatusFilter('');
                                        router.get('/loans', {}, { preserveState: true, replace: true });
                                    }}
                                >
                                    Reset
                                </Button>
                            )}
                        </form>

                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead>
                                    <tr className="text-muted-foreground border-b text-left">
                                        <th className="py-3 font-medium">ID</th>
                                        <th className="py-3 font-medium">Buku</th>
                                        <th className="py-3 font-medium">Peminjam</th>
                                        <th className="py-3 font-medium">Tgl Pinjam</th>
                                        <th className="py-3 font-medium">Tgl Kembali</th>
                                        <th className="py-3 font-medium">Status</th>
                                        <th className="py-3 text-right font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {rows.length === 0 && (
                                        <tr>
                                            <td colSpan={7} className="text-muted-foreground py-10 text-center">
                                                Belum ada data peminjaman.
                                            </td>
                                        </tr>
                                    )}

                                    {rows.map((loan) => (
                                        <tr key={loan.id} className="border-b last:border-0">
                                            <td className="text-muted-foreground py-3">#{loan.id}</td>
                                            <td className="py-3">
                                                <div className="font-medium">{loan.book?.judul ?? '-'}</div>
                                                <div className="text-muted-foreground text-xs">{loan.book?.penulis}</div>
                                            </td>
                                            <td className="py-3">
                                                <div>{loan.user?.name ?? '-'}</div>
                                                <div className="text-muted-foreground text-xs">{loan.user?.email}</div>
                                            </td>
                                            <td className="text-muted-foreground py-3 text-xs">{loan.tanggal_pinjam}</td>
                                            <td className="text-muted-foreground py-3 text-xs">{loan.tanggal_kembali ?? '-'}</td>
                                            <td className="py-3">
                                                <div className="flex flex-wrap gap-1">
                                                    <Badge
                                                        className={
                                                            loan.status === 'dipinjam'
                                                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                                                : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                        }
                                                    >
                                                        {loan.status_label ?? loan.status}
                                                    </Badge>
                                                    {loan.is_terlambat && (
                                                        <Badge className="bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300">
                                                            Terlambat
                                                        </Badge>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="py-3">
                                                <div className="flex justify-end gap-1">
                                                    {canManage ? (
                                                        <>
                                                            <Button size="icon" variant="ghost" title="Edit" onClick={() => openEdit(loan)}>
                                                                <Pencil className="size-4" />
                                                            </Button>
                                                            <Button
                                                                size="icon"
                                                                variant="ghost"
                                                                title="Hapus"
                                                                className="text-red-600 hover:text-red-700"
                                                                onClick={() => setTarget(loan)}
                                                            >
                                                                <Trash2 className="size-4" />
                                                            </Button>
                                                        </>
                                                    ) : (
                                                        <span className="text-muted-foreground text-xs">-</span>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <p className="text-muted-foreground text-xs">
                                Menampilkan {loans.from ?? 0}&ndash;{loans.to ?? 0} dari {loans.total} peminjaman
                            </p>
                            <Pagination paginator={loans} />
                        </div>
                    </CardContent>
                </Card>
            </div>

            {/* Modal form peminjaman (create & update) */}
            <Dialog open={modalOpen} onOpenChange={setModalOpen}>
                <DialogContent className="sm:max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>{editing ? `Edit Peminjaman #${editing.id}` : 'Tambah Peminjaman'}</DialogTitle>
                        <DialogDescription>Data dikirim dengan FormData dan respons JSON (tanpa reload).</DialogDescription>
                    </DialogHeader>

                    <form onSubmit={submit} className="grid gap-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="book_id">Buku *</Label>
                                <select
                                    id="book_id"
                                    value={form.book_id}
                                    onChange={(e) => setForm({ ...form, book_id: e.target.value })}
                                    className={selectClass}
                                >
                                    <option value="">-- Pilih buku --</option>
                                    {books.map((book) => (
                                        <option key={book.id} value={book.id}>
                                            {book.judul} (tersedia: {book.stok_tersedia})
                                        </option>
                                    ))}
                                </select>
                                <InputError message={errors.book_id?.[0]} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="user_id">Anggota *</Label>
                                {canManage ? (
                                    <select
                                        id="user_id"
                                        value={form.user_id}
                                        onChange={(e) => setForm({ ...form, user_id: e.target.value })}
                                        className={selectClass}
                                    >
                                        <option value="">-- Pilih anggota --</option>
                                        {anggota.map((member) => (
                                            <option key={member.id} value={member.id}>
                                                {member.name}
                                            </option>
                                        ))}
                                    </select>
                                ) : (
                                    <Input value={auth.user.name} disabled />
                                )}
                                <InputError message={errors.user_id?.[0]} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="tanggal_pinjam">Tanggal Pinjam *</Label>
                                <Input
                                    id="tanggal_pinjam"
                                    type="date"
                                    value={form.tanggal_pinjam}
                                    onChange={(e) => setForm({ ...form, tanggal_pinjam: e.target.value })}
                                />
                                <InputError message={errors.tanggal_pinjam?.[0]} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="tanggal_kembali">Tanggal Kembali</Label>
                                <Input
                                    id="tanggal_kembali"
                                    type="date"
                                    value={form.tanggal_kembali}
                                    onChange={(e) => setForm({ ...form, tanggal_kembali: e.target.value })}
                                />
                                <InputError message={errors.tanggal_kembali?.[0]} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="status">Status *</Label>
                                <select
                                    id="status"
                                    value={form.status}
                                    onChange={(e) => setForm({ ...form, status: e.target.value as 'dipinjam' | 'dikembalikan' })}
                                    className={selectClass}
                                >
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="dikembalikan">Dikembalikan</option>
                                </select>
                                <InputError message={errors.status?.[0]} />
                            </div>
                        </div>

                        <DialogFooter className="gap-2">
                            <Button type="button" variant="outline" onClick={() => setModalOpen(false)} disabled={submitting}>
                                Batal
                            </Button>
                            <Button type="submit" disabled={submitting}>
                                {submitting && <LoaderCircle className="size-4 animate-spin" />}
                                {editing ? 'Perbarui' : 'Simpan'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            <ConfirmDialog
                open={target !== null}
                description={`Yakin ingin menghapus peminjaman #${target?.id ?? ''}?`}
                loading={deleting}
                onConfirm={remove}
                onCancel={() => setTarget(null)}
            />

            <ToastStack items={toasts} onClose={closeToast} />
        </AppLayout>
    );
}
