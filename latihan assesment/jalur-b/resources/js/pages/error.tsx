import { Button } from '@/components/ui/button';
import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft, Home, ShieldAlert } from 'lucide-react';

interface ErrorPageProps {
    status: number;
    message?: string;
}

/**
 * Halaman error (403 Forbidden) yang dirender oleh Inertia
 * saat middleware role menolak akses.
 */
export default function ErrorPage({ status, message }: ErrorPageProps) {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title={`${status} - ${status === 403 ? 'Forbidden' : 'Error'}`} />

            <div className="flex min-h-screen items-center justify-center bg-neutral-50 p-6 dark:bg-neutral-950">
                <div className="w-full max-w-lg rounded-2xl border bg-white p-8 text-center shadow-sm dark:bg-neutral-900">
                    <div className="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950 dark:text-red-400">
                        <ShieldAlert className="size-8" />
                    </div>
                    <h1 className="text-2xl font-bold">
                        {status} &mdash; {status === 403 ? 'Forbidden' : 'Terjadi Kesalahan'}
                    </h1>
                    <p className="text-muted-foreground mt-2 text-sm">
                        {message ?? 'Anda tidak memiliki hak akses ke halaman ini.'}
                    </p>
                    {auth?.user && (
                        <p className="text-muted-foreground mt-1 text-xs">
                            Role Anda saat ini: <span className="font-semibold capitalize">{auth.user.role_label ?? auth.user.role}</span>
                        </p>
                    )}

                    <div className="mt-6 flex justify-center gap-2">
                        <Button asChild>
                            <Link href="/dashboard">
                                <Home className="size-4" />
                                Dashboard
                            </Link>
                        </Button>
                        <Button asChild variant="outline">
                            <Link href={auth?.user ? '/books' : '/'}>
                                <ArrowLeft className="size-4" />
                                {auth?.user ? 'Katalog Buku' : 'Beranda'}
                            </Link>
                        </Button>
                    </div>
                </div>
            </div>
        </>
    );
}
