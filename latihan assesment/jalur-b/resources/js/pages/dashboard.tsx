import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import { type Book, type Loan, type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeftRight, BookOpen, Boxes, Clock, Users } from 'lucide-react';

interface DashboardProps {
    stats: Record<string, number>;
    loans: Loan[];
    bukuTerbaru: Book[];
    role: 'admin' | 'petugas' | 'anggota';
}

const roleDescription: Record<string, string> = {
    admin: 'Akses penuh: kelola buku, peminjaman, dan role pengguna.',
    petugas: 'Kelola katalog buku dan transaksi peminjaman.',
    anggota: 'Lihat katalog buku dan pantau peminjaman Anda.',
};

export default function Dashboard({ stats, loans, bukuTerbaru, role }: DashboardProps) {
    const { auth } = usePage<SharedData>().props;

    const cards =
        role === 'anggota'
            ? [
                  { label: 'Pinjaman Saya', value: stats.pinjaman_saya, icon: BookOpen, color: 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' },
                  { label: 'Sedang Dipinjam', value: stats.pinjaman_saya_aktif, icon: Clock, color: 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' },
                  { label: 'Koleksi Buku', value: stats.total_buku, icon: BookOpen, color: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' },
                  { label: 'Total Stok', value: stats.total_stok, icon: Boxes, color: 'bg-violet-100 text-violet-700 dark:bg-violet-950 dark:text-violet-300' },
              ]
            : [
                  { label: 'Total Buku', value: stats.total_buku, icon: BookOpen, color: 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' },
                  { label: 'Peminjaman Aktif', value: stats.peminjaman_aktif, icon: Clock, color: 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' },
                  { label: 'Total Peminjaman', value: stats.total_peminjaman, icon: ArrowLeftRight, color: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' },
                  { label: 'Total Anggota', value: stats.total_anggota, icon: Users, color: 'bg-violet-100 text-violet-700 dark:bg-violet-950 dark:text-violet-300' },
              ];

    return (
        <AppLayout breadcrumbs={[{ title: 'Dashboard', href: '/dashboard' }]}>
            <Head title="Dashboard" />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Halo, {auth.user.name} 👋</h1>
                        <p className="text-muted-foreground text-sm">{roleDescription[role]}</p>
                    </div>
                    <div className="flex gap-2">
                        <Badge className="capitalize">{auth.user.role_label ?? role}</Badge>
                        <Button asChild size="sm" variant="outline">
                            <Link href="/books">Katalog Buku</Link>
                        </Button>
                        <Button asChild size="sm">
                            <Link href="/loans">Peminjaman</Link>
                        </Button>
                    </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {cards.map((card) => (
                        <Card key={card.label}>
                            <CardContent className="flex items-center justify-between p-5">
                                <div>
                                    <p className="text-muted-foreground text-sm">{card.label}</p>
                                    <p className="text-3xl font-bold">{card.value ?? 0}</p>
                                </div>
                                <div className={`flex size-12 items-center justify-center rounded-xl ${card.color}`}>
                                    <card.icon className="size-6" />
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                <div className="grid gap-4 lg:grid-cols-7">
                    <Card className="lg:col-span-4">
                        <CardHeader className="flex-row items-center justify-between">
                            <div>
                                <CardTitle className="text-base">Peminjaman Terbaru</CardTitle>
                                <CardDescription>5 transaksi terakhir</CardDescription>
                            </div>
                            <Button asChild variant="link" size="sm">
                                <Link href="/loans">Lihat semua</Link>
                            </Button>
                        </CardHeader>
                        <CardContent className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead>
                                    <tr className="text-muted-foreground border-b text-left">
                                        <th className="py-2 font-medium">Buku</th>
                                        <th className="py-2 font-medium">Peminjam</th>
                                        <th className="py-2 font-medium">Tanggal</th>
                                        <th className="py-2 font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {loans.length === 0 && (
                                        <tr>
                                            <td colSpan={4} className="text-muted-foreground py-6 text-center">
                                                Belum ada data peminjaman.
                                            </td>
                                        </tr>
                                    )}
                                    {loans.map((loan) => (
                                        <tr key={loan.id} className="border-b last:border-0">
                                            <td className="py-2">
                                                <div className="font-medium">{loan.book?.judul ?? '-'}</div>
                                                <div className="text-muted-foreground text-xs">{loan.book?.penulis}</div>
                                            </td>
                                            <td className="py-2">{loan.user?.name ?? '-'}</td>
                                            <td className="text-muted-foreground py-2 text-xs">{loan.tanggal_pinjam}</td>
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

                    <Card className="lg:col-span-3">
                        <CardHeader>
                            <CardTitle className="text-base">Buku Terbaru</CardTitle>
                            <CardDescription>Koleksi yang baru ditambahkan</CardDescription>
                        </CardHeader>
                        <CardContent className="flex flex-col gap-3">
                            {bukuTerbaru.map((book) => (
                                <Link
                                    key={book.id}
                                    href={`/books/${book.id}`}
                                    className="hover:bg-accent flex items-center gap-3 rounded-lg p-2 transition"
                                >
                                    <img src={book.cover_url} alt={book.judul} className="h-14 w-10 rounded object-cover" />
                                    <div className="min-w-0 flex-1">
                                        <p className="truncate text-sm font-medium">{book.judul}</p>
                                        <p className="text-muted-foreground truncate text-xs">
                                            {book.penulis} &middot; {book.tahun}
                                        </p>
                                    </div>
                                    <Badge variant="outline">{book.kategori}</Badge>
                                </Link>
                            ))}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}
