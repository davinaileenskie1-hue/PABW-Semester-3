import { LucideIcon } from 'lucide-react';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavGroup {
    title: string;
    items: NavItem[];
}

export interface NavItem {
    title: string;
    url: string;
    icon?: LucideIcon | null;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    flash?: {
        success?: string | null;
        error?: string | null;
    };
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'petugas' | 'anggota';
    role_label?: string;
    avatar?: string;
    foto_url?: string | null;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
}

/** Struktur paginator Laravel yang dikirim ke Inertia */
export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
}

export interface Book {
    id: number;
    judul: string;
    penulis: string;
    penerbit: string;
    tahun: number;
    kategori: string;
    stok: number;
    cover: string | null;
    cover_url: string;
    stok_tersedia: number;
    is_tersedia: boolean;
    loans_active_count?: number;
    loans?: Loan[];
}

export interface Loan {
    id: number;
    book_id: number;
    user_id: number;
    tanggal_pinjam: string;
    tanggal_kembali: string | null;
    status: 'dipinjam' | 'dikembalikan';
    status_label?: string;
    is_terlambat?: boolean;
    book?: Book;
    user?: User;
}
