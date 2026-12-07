import { ConfirmDialog } from '@/components/confirm-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import { type Book, type SharedData } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ArrowLeft, LoaderCircle, Pencil, Trash2 } from 'lucide-react';
import { useState } from 'react';

export default function BookShow({ book }: { book: Book }) {
    const { auth } = usePage<SharedData>().props;
    const canManage = ['admin', 'petugas'].includes(auth.user.role);
    const [confirming, setConfirming] = useState(false);
    const [deleting, setDeleting] = useState(false);

    const remove = () => {
        setDeleting(true);
        router.delete(`/books/${book.id}`, {
            onFinish: () => setDeleting(false),
        });
    };

    return (
        <AppLayout
            breadcrumbs={[
                { title: 'Buku', href: '/books' },
                { title: book.judul, href: `/books/${book.id}` },
            ]}
        >
            <Head title={book.judul} />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="flex items-center gap-2">
                    <Button asChild variant="ghost" size="icon">
                        <Link href="/books">
                            <ArrowLeft className="size-4" />
                        </Link>
                    </Button>
                    <h1 className="text-xl font-semibold">Detail Buku</h1>
                </div>

                <div className="grid gap-4 lg:grid-cols-3">
                    <Card>
                        <CardContent className="flex flex-col items-center p-6 text-center">
                            <img src={book.cover_url} alt={book.judul} className="mb-4 h-56 w-40 rounded-lg object-cover shadow" />
                            <h2 className="text-lg font-semibold">{book.judul}</h2>
                            <p className="text-muted-foreground mb-2 text-sm">{book.penulis}</p>
                            <Badge>{book.kategori}</Badge>

                            <dl className="mt-4 w-full space-y-2 text-left text-sm">
                                <div className="flex justify-between">
                                    <dt className="text-muted-foreground">Penerbit</dt>
                                    <dd>{book.penerbit}</dd>
                                </div>
                                <div className="flex justify-between">
                                    <dt className="text-muted-foreground">Tahun</dt>
                                    <dd>{book.tahun}</dd>
                                </div>
                                <div className="flex justify-between">
                                    <dt className="text-muted-foreground">Stok</dt>
                                    <dd>{book.stok}</dd>
                                </div>
                                <div className="flex justify-between">
                                    <dt className="text-muted-foreground">Tersedia</dt>
                                    <dd className={book.is_tersedia ? 'text-emerald-600' : 'text-red-600'}>{book.stok_tersedia}</dd>
                                </div>
                            </dl>

                            {canManage && (
                                <div className="mt-4 grid w-full gap-2">
                                    <Button asChild variant="outline" size="sm">
                                        <Link href={`/books/${book.id}/edit`}>
                                            <Pencil className="size-4" />
                                            Edit Buku
                                        </Link>
                                    </Button>
                                    <Button variant="destructive" size="sm" onClick={() => setConfirming(true)}>
                                        <Trash2 className="size-4" />
                                        Hapus Buku
                                    </Button>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card className="lg:col-span-2">
                        <CardHeader>
                            <CardTitle className="text-base">Riwayat Peminjaman Buku Ini</CardTitle>
                        </CardHeader>
                        <CardContent className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead>
                                    <tr className="text-muted-foreground border-b text-left">
                                        <th className="py-2 font-medium">Peminjam</th>
                                        <th className="py-2 font-medium">Tanggal Pinjam</th>
                                        <th className="py-2 font-medium">Tanggal Kembali</th>
                                        <th className="py-2 font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {(book.loans ?? []).length === 0 && (
                                        <tr>
                                            <td colSpan={4} className="text-muted-foreground py-8 text-center">
                                                Buku ini belum pernah dipinjam.
                                            </td>
                                        </tr>
                                    )}
                                    {(book.loans ?? []).map((loan) => (
                                        <tr key={loan.id} className="border-b last:border-0">
                                            <td className="py-2">{loan.user?.name ?? '-'}</td>
                                            <td className="text-muted-foreground py-2 text-xs">{loan.tanggal_pinjam}</td>
                                            <td className="text-muted-foreground py-2 text-xs">{loan.tanggal_kembali ?? '-'}</td>
                                            <td className="py-2">
                                                <Badge
                                                    className={
                                                        loan.status === 'dipinjam'
                                                            ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                                            : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                    }
                                                >
                                                    {loan.status_label ?? loan.status}
                                                </Badge>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </CardContent>
                    </Card>
                </div>
            </div>

            <ConfirmDialog
                open={confirming}
                description={`Yakin ingin menghapus buku "${book.judul}"? Tindakan ini tidak dapat dibatalkan.`}
                loading={deleting}
                onConfirm={remove}
                onCancel={() => setConfirming(false)}
            />

            {deleting && (
                <div className="fixed inset-0 z-40 flex items-center justify-center bg-black/30">
                    <LoaderCircle className="size-8 animate-spin text-white" />
                </div>
            )}
        </AppLayout>
    );
}
