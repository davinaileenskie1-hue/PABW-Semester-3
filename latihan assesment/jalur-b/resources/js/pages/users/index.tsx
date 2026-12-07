import { Pagination } from '@/components/pagination';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/app-layout';
import { type Paginated, type User } from '@/types';
import { Head, router } from '@inertiajs/react';
import { LoaderCircle, Search, ShieldCheck, UserCog, Users } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface UsersIndexProps {
    users: Paginated<User & { loans_count: number }>;
    filters: { q: string };
    rekap: { admin: number; petugas: number; anggota: number };
    currentUserId: number;
}

const selectClass =
    'border-input bg-background focus-visible:ring-ring h-9 rounded-md border px-2 text-sm focus-visible:ring-2 focus-visible:outline-none disabled:opacity-50';

export default function UsersIndex({ users, filters, rekap, currentUserId }: UsersIndexProps) {
    const [keyword, setKeyword] = useState(filters.q ?? '');
    const [searching, setSearching] = useState(false);
    const [processingId, setProcessingId] = useState<number | null>(null);

    const submitSearch = (event: FormEvent) => {
        event.preventDefault();
        setSearching(true);
        router.get('/users', { q: keyword }, { preserveState: true, preserveScroll: true, replace: true, onFinish: () => setSearching(false) });
    };

    const changeRole = (user: User, role: string) => {
        setProcessingId(user.id);
        router.put(`/users/${user.id}/role`, { role }, { preserveScroll: true, onFinish: () => setProcessingId(null) });
    };

    const cards = [
        { label: 'Admin', value: rekap.admin, icon: ShieldCheck, color: 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300' },
        { label: 'Petugas', value: rekap.petugas, icon: UserCog, color: 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' },
        { label: 'Anggota', value: rekap.anggota, icon: Users, color: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' },
    ];

    return (
        <AppLayout breadcrumbs={[{ title: 'Kelola User', href: '/users' }]}>
            <Head title="Kelola User" />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">Kelola User &amp; Role</h1>
                    <p className="text-muted-foreground text-sm">
                        Halaman ini dijaga middleware <code className="rounded bg-neutral-100 px-1 dark:bg-neutral-800">role:admin</code>.
                    </p>
                </div>

                <div className="grid gap-4 sm:grid-cols-3">
                    {cards.map((card) => (
                        <Card key={card.label}>
                            <CardContent className="flex items-center justify-between p-5">
                                <div>
                                    <p className="text-muted-foreground text-sm">{card.label}</p>
                                    <p className="text-3xl font-bold">{card.value}</p>
                                </div>
                                <div className={`flex size-12 items-center justify-center rounded-xl ${card.color}`}>
                                    <card.icon className="size-6" />
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                <Card>
                    <CardContent className="p-4">
                        <form onSubmit={submitSearch} className="mb-4 flex flex-wrap gap-2">
                            <div className="relative min-w-64 flex-1">
                                <Search className="text-muted-foreground absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                                <Input
                                    value={keyword}
                                    onChange={(e) => setKeyword(e.target.value)}
                                    placeholder="Cari nama atau email..."
                                    className="pl-9"
                                />
                            </div>
                            <Button type="submit" variant="outline" disabled={searching}>
                                {searching ? <LoaderCircle className="size-4 animate-spin" /> : <Search className="size-4" />}
                                Cari
                            </Button>
                        </form>

                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead>
                                    <tr className="text-muted-foreground border-b text-left">
                                        <th className="py-3 font-medium">User</th>
                                        <th className="py-3 font-medium">Email</th>
                                        <th className="py-3 text-center font-medium">Peminjaman</th>
                                        <th className="py-3 font-medium">Role</th>
                                        <th className="py-3 text-right font-medium">Ubah Role</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {users.data.map((user) => (
                                        <tr key={user.id} className="border-b last:border-0">
                                            <td className="py-3">
                                                <div className="flex items-center gap-2">
                                                    <div className="bg-primary/10 text-primary flex size-9 items-center justify-center rounded-full text-xs font-semibold">
                                                        {user.name
                                                            .split(' ')
                                                            .map((part) => part[0])
                                                            .slice(0, 2)
                                                            .join('')
                                                            .toUpperCase()}
                                                    </div>
                                                    <div>
                                                        <div className="font-medium">{user.name}</div>
                                                        <div className="text-muted-foreground text-xs">ID #{user.id}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="text-muted-foreground py-3 text-xs">{user.email}</td>
                                            <td className="py-3 text-center">{user.loans_count}</td>
                                            <td className="py-3">
                                                <Badge
                                                    className={
                                                        user.role === 'admin'
                                                            ? 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300'
                                                            : user.role === 'petugas'
                                                              ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                                              : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                    }
                                                >
                                                    {user.role_label ?? user.role}
                                                </Badge>
                                            </td>
                                            <td className="py-3">
                                                <div className="flex items-center justify-end gap-2">
                                                    {processingId === user.id && <LoaderCircle className="size-4 animate-spin" />}
                                                    {user.id === currentUserId ? (
                                                        <span className="text-muted-foreground text-xs">Akun Anda</span>
                                                    ) : (
                                                        <select
                                                            value={user.role}
                                                            disabled={processingId === user.id}
                                                            onChange={(e) => changeRole(user, e.target.value)}
                                                            className={selectClass}
                                                        >
                                                            <option value="admin">Admin</option>
                                                            <option value="petugas">Petugas</option>
                                                            <option value="anggota">Anggota</option>
                                                        </select>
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
                                Menampilkan {users.from ?? 0}&ndash;{users.to ?? 0} dari {users.total} user
                            </p>
                            <Pagination paginator={users} />
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
