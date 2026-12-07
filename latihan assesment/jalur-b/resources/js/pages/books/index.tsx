import { ConfirmDialog } from '@/components/confirm-dialog';
import { Pagination } from '@/components/pagination';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/app-layout';
import { type Book, type Paginated } from '@/types';
import { Head, Link, router } from '@inertiajs/react';
import { BookOpen, Eye, LoaderCircle, Pencil, Plus, Search, Trash2 } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface BooksIndexProps {
    books: Paginated<Book>;
    filters: { q: string };
    totalBuku: number;
    totalStok: number;
    canManage: boolean;
}

export default function BooksIndex({ books, filters, totalBuku, totalStok, canManage }: BooksIndexProps) {
    const [keyword, setKeyword] = useState(filters.q ?? '');
    const [searching, setSearching] = useState(false);
    const [deleting, setDeleting] = useState(false);
    const [target, setTarget] = useState<Book | null>(null);
    const [error, setError] = useState<string | null>(null);

    const submitSearch = (event: FormEvent) => {
        event.preventDefault();
        setSearching(true);
        router.get(
            '/books',
            { q: keyword },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => setSearching(false),
            },
        );
    };

    const confirmDelete = () => {
        if (!target) return;

        setDeleting(true);
        setError(null);
        router.delete(`/books/${target.id}`, {
            preserveScroll: true,
            onSuccess: () => setTarget(null),
            onError: () => setError('Gagal menghapus buku. Silakan coba lagi.'),
            onFinish: () => setDeleting(false),
        });
    };

    return (
        <AppLayout breadcrumbs={[{ title: 'Buku', href: '/books' }]}>
            <Head title="Daftar Buku" />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Katalog Buku</h1>
                        <p className="text-muted-foreground text-sm">
                            {totalBuku} judul &middot; {totalStok} stok total
                        </p>
                    </div>
                    {canManage && (
                        <Button asChild>
                            <Link href="/books/create">
                                <Plus className="size-4" />
                                Tambah Buku
                            </Link>
                        </Button>
                    )}
                </div>

                <Card>
                    <CardContent className="p-4">
                        <form onSubmit={submitSearch} className="mb-4 flex flex-wrap gap-2">
                            <div className="relative min-w-64 flex-1">
                                <Search className="text-muted-foreground absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                                <Input
                                    value={keyword}
                                    onChange={(e) => setKeyword(e.target.value)}
                                    placeholder="Cari judul, penulis, penerbit, atau kategori..."
                                    className="pl-9"
                                />
                            </div>
                            <Button type="submit" variant="outline" disabled={searching}>
                                {searching ? <LoaderCircle className="size-4 animate-spin" /> : <Search className="size-4" />}
                                Cari
                            </Button>
                            {filters.q && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    onClick={() => {
                                        setKeyword('');
                                        router.get('/books', {}, { preserveState: true, replace: true });
                                    }}
                                >
                                    Reset
                                </Button>
                            )}
                        </form>

                        {filters.q && (
                            <p className="text-muted-foreground mb-3 text-sm">
                                Hasil pencarian <span className="font-medium">"{filters.q}"</span>: {books.total} data ditemukan.
                            </p>
                        )}

                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead>
                                    <tr className="text-muted-foreground border-b text-left">
                                        <th className="py-3 font-medium">Cover</th>
                                        <th className="py-3 font-medium">Buku</th>
                                        <th className="py-3 font-medium">Kategori</th>
                                        <th className="py-3 font-medium">Tahun</th>
                                        <th className="py-3 text-center font-medium">Stok</th>
                                        <th className="py-3 text-center font-medium">Tersedia</th>
                                        <th className="py-3 text-right font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {books.data.length === 0 && (
                                        <tr>
                                            <td colSpan={7} className="text-muted-foreground py-10 text-center">
                                                <BookOpen className="mx-auto mb-2 size-8 opacity-40" />
                                                Tidak ada data buku{filters.q ? ` untuk kata kunci "${filters.q}"` : ''}.
                                            </td>
                                        </tr>
                                    )}

                                    {books.data.map((book) => (
                                        <tr key={book.id} className="border-b last:border-0">
                                            <td className="py-3">
                                                <img src={book.cover_url} alt={book.judul} className="h-16 w-12 rounded object-cover" />
                                            </td>
                                            <td className="py-3">
                                                <div className="font-medium">{book.judul}</div>
                                                <div className="text-muted-foreground text-xs">
                                                    {book.penulis} &middot; {book.penerbit}
                                                </div>
                                            </td>
                                            <td className="py-3">
                                                <Badge variant="outline">{book.kategori}</Badge>
                                            </td>
                                            <td className="py-3">{book.tahun}</td>
                                            <td className="py-3 text-center">{book.stok}</td>
                                            <td className="py-3 text-center">
                                                <Badge
                                                    className={
                                                        book.is_tersedia
                                                            ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                            : 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300'
                                                    }
                                                >
                                                    {book.is_tersedia ? book.stok_tersedia : 'Habis'}
                                                </Badge>
                                            </td>
                                            <td className="py-3">
                                                <div className="flex justify-end gap-1">
                                                    <Button asChild size="icon" variant="ghost" title="Detail">
                                                        <Link href={`/books/${book.id}`}>
                                                            <Eye className="size-4" />
                                                        </Link>
                                                    </Button>
                                                    {canManage && (
                                                        <>
                                                            <Button asChild size="icon" variant="ghost" title="Edit">
                                                                <Link href={`/books/${book.id}/edit`}>
                                                                    <Pencil className="size-4" />
                                                                </Link>
                                                            </Button>
                                                            <Button
                                                                size="icon"
                                                                variant="ghost"
                                                                title="Hapus"
                                                                className="text-red-600 hover:text-red-700"
                                                                onClick={() => {
                                                                    setError(null);
                                                                    setTarget(book);
                                                                }}
                                                            >
                                                                <Trash2 className="size-4" />
                                                            </Button>
                                                        </>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        {error && <InputError message={error} className="mt-3" />}

                        <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <p className="text-muted-foreground text-xs">
                                Menampilkan {books.from ?? 0}&ndash;{books.to ?? 0} dari {books.total} buku
                            </p>
                            <Pagination paginator={books} />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <ConfirmDialog
                open={target !== null}
                description={`Yakin ingin menghapus buku "${target?.judul ?? ''}"? Tindakan ini tidak dapat dibatalkan.`}
                loading={deleting}
                onConfirm={confirmDelete}
                onCancel={() => setTarget(null)}
            />
        </AppLayout>
    );
}
