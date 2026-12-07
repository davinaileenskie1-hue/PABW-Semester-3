import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, BookOpen, Layers, ShieldCheck, Zap } from 'lucide-react';

const features = [
    {
        icon: Layers,
        title: 'HMVC Modular',
        description: 'Dashboard, Book, Loan, dan User dipisah per modul dengan nwidart/laravel-modules.',
    },
    {
        icon: ShieldCheck,
        title: 'Authorization',
        description: 'Tiga role (admin, petugas, anggota) dengan middleware dan halaman 403 kustom.',
    },
    {
        icon: Zap,
        title: 'AJAX fetch()',
        description: 'CRUD peminjaman memakai FormData + respons JSON tanpa refresh halaman.',
    },
    {
        icon: BookOpen,
        title: 'Storage & Inertia',
        description: 'Upload cover lewat Laravel Storage, antarmuka React + Inertia + Tailwind.',
    },
];

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="SIPUS - Sistem Informasi Perpustakaan" />

            <div className="min-h-screen bg-gradient-to-br from-neutral-50 via-white to-blue-50 text-neutral-900 dark:from-neutral-950 dark:via-neutral-900 dark:to-neutral-950 dark:text-neutral-100">
                <header className="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
                    <div className="flex items-center gap-2 font-semibold">
                        <span className="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white">
                            <BookOpen className="size-5" />
                        </span>
                        SIPUS
                        <span className="rounded-full border px-2 py-0.5 text-xs font-normal">Jalur B</span>
                    </div>
                    <nav className="flex items-center gap-2 text-sm">
                        {auth.user ? (
                            <Link href="/dashboard" className="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                                Dashboard
                            </Link>
                        ) : (
                            <>
                                <Link href="/login" className="rounded-md px-4 py-2 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                                    Masuk
                                </Link>
                                <Link href="/register" className="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                                    Daftar
                                </Link>
                            </>
                        )}
                    </nav>
                </header>

                <main className="mx-auto grid max-w-6xl gap-10 px-6 py-12 lg:grid-cols-2 lg:py-20">
                    <div>
                        <span className="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                            Asesmen 2 Praktikum PABW &middot; React + Inertia
                        </span>
                        <h1 className="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">
                            Sistem Informasi Perpustakaan berbasis <span className="text-blue-600 dark:text-blue-400">HMVC Laravel</span>
                        </h1>
                        <p className="mt-4 text-neutral-600 dark:text-neutral-400">
                            Demo aplikasi dengan autentikasi multi-role, CRUD buku, peminjaman berelasi, pencarian, pagination, upload cover, dan
                            AJAX <code className="rounded bg-neutral-100 px-1 text-sm dark:bg-neutral-800">fetch()</code> tanpa reload.
                        </p>
                        <div className="mt-6 flex flex-wrap gap-2">
                            <Link
                                href={auth.user ? '/dashboard' : '/login'}
                                className="inline-flex items-center gap-2 rounded-md bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700"
                            >
                                {auth.user ? 'Buka Dashboard' : 'Masuk'}
                                <ArrowRight className="size-4" />
                            </Link>
                            <Link
                                href="/register"
                                className="inline-flex items-center rounded-md border px-5 py-2.5 font-medium hover:bg-neutral-100 dark:hover:bg-neutral-800"
                            >
                                Daftar Anggota
                            </Link>
                        </div>

                        <div className="mt-8 rounded-xl border bg-white/70 p-4 text-sm dark:bg-neutral-900/70">
                            <p className="font-medium">Akun demo &mdash; password <code className="rounded bg-neutral-100 px-1 dark:bg-neutral-800">password</code></p>
                            <ul className="mt-2 space-y-1 text-neutral-600 dark:text-neutral-400">
                                <li>admin@sipus.test &mdash; admin</li>
                                <li>petugas@sipus.test &mdash; petugas</li>
                                <li>anggota@sipus.test &mdash; anggota</li>
                            </ul>
                        </div>
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        {features.map((feature) => (
                            <div key={feature.title} className="rounded-xl border bg-white p-5 shadow-sm dark:bg-neutral-900">
                                <div className="mb-3 flex size-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                                    <feature.icon className="size-5" />
                                </div>
                                <h3 className="font-semibold">{feature.title}</h3>
                                <p className="mt-1 text-sm text-neutral-600 dark:text-neutral-400">{feature.description}</p>
                            </div>
                        ))}
                    </div>
                </main>
            </div>
        </>
    );
}
