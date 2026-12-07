import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/app-layout';
import { type Book } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft, LoaderCircle, Save } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface BookFormProps {
    book: Book | null;
    kategori: string[];
}

interface BookFormData {
    judul: string;
    penulis: string;
    penerbit: string;
    tahun: string;
    kategori: string;
    stok: string;
    cover: File | null;
    [key: string]: string | File | null;
}

export default function BookForm({ book, kategori }: BookFormProps) {
    const isEdit = book !== null;

    const { data, setData, post, put, processing, errors } = useForm<BookFormData>({
        judul: book?.judul ?? '',
        penulis: book?.penulis ?? '',
        penerbit: book?.penerbit ?? '',
        tahun: book ? String(book.tahun) : '',
        kategori: book?.kategori ?? '',
        stok: book ? String(book.stok) : '1',
        cover: null,
    });

    const [preview, setPreview] = useState<string | null>(book?.cover_url ?? null);

    const submit = (event: FormEvent) => {
        event.preventDefault();

        // Inertia otomatis mengirim multipart/form-data saat ada file
        if (isEdit) {
            put(`/books/${book?.id}`, { forceFormData: true, preserveScroll: true });
        } else {
            post('/books', { forceFormData: true, preserveScroll: true });
        }
    };

    return (
        <AppLayout
            breadcrumbs={[
                { title: 'Buku', href: '/books' },
                { title: isEdit ? 'Edit' : 'Tambah', href: isEdit ? `/books/${book.id}/edit` : '/books/create' },
            ]}
        >
            <Head title={isEdit ? 'Edit Buku' : 'Tambah Buku'} />

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="flex items-center gap-2">
                    <Button asChild variant="ghost" size="icon">
                        <Link href="/books">
                            <ArrowLeft className="size-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 className="text-xl font-semibold">{isEdit ? 'Edit Buku' : 'Tambah Buku Baru'}</h1>
                        <p className="text-muted-foreground text-sm">
                            {isEdit ? 'Perbarui data buku dan cover bila perlu.' : 'Lengkapi data buku beserta cover (opsional).'}
                        </p>
                    </div>
                </div>

                <Card className="max-w-3xl">
                    <CardHeader>
                        <CardTitle className="text-base">Form Buku</CardTitle>
                        <CardDescription>Field bertanda * wajib diisi.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={submit} className="grid gap-4">
                            <div className="grid gap-2">
                                <Label htmlFor="judul">Judul Buku *</Label>
                                <Input id="judul" value={data.judul} onChange={(e) => setData('judul', e.target.value)} />
                                <InputError message={errors.judul} />
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="penulis">Penulis *</Label>
                                    <Input id="penulis" value={data.penulis} onChange={(e) => setData('penulis', e.target.value)} />
                                    <InputError message={errors.penulis} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="penerbit">Penerbit *</Label>
                                    <Input id="penerbit" value={data.penerbit} onChange={(e) => setData('penerbit', e.target.value)} />
                                    <InputError message={errors.penerbit} />
                                </div>
                            </div>

                            <div className="grid gap-4 sm:grid-cols-3">
                                <div className="grid gap-2">
                                    <Label htmlFor="tahun">Tahun Terbit *</Label>
                                    <Input
                                        id="tahun"
                                        type="number"
                                        min={1900}
                                        max={new Date().getFullYear() + 1}
                                        value={data.tahun}
                                        onChange={(e) => setData('tahun', e.target.value)}
                                    />
                                    <InputError message={errors.tahun} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="kategori">Kategori *</Label>
                                    <select
                                        id="kategori"
                                        value={data.kategori}
                                        onChange={(e) => setData('kategori', e.target.value)}
                                        className="border-input bg-background focus-visible:ring-ring h-10 w-full rounded-md border px-3 text-sm focus-visible:ring-2 focus-visible:outline-none"
                                    >
                                        <option value="">-- Pilih kategori --</option>
                                        {kategori.map((item) => (
                                            <option key={item} value={item}>
                                                {item}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.kategori} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="stok">Stok *</Label>
                                    <Input
                                        id="stok"
                                        type="number"
                                        min={0}
                                        max={999}
                                        value={data.stok}
                                        onChange={(e) => setData('stok', e.target.value)}
                                    />
                                    <InputError message={errors.stok} />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="cover">Cover Buku (jpg/png/webp, maks 2 MB)</Label>
                                <div className="flex items-center gap-4">
                                    {preview && <img src={preview} alt="preview" className="h-24 w-16 rounded border object-cover" />}
                                    <div className="flex-1">
                                        <Input
                                            id="cover"
                                            type="file"
                                            accept="image/*"
                                            onChange={(e) => {
                                                const file = e.target.files?.[0] ?? null;
                                                setData('cover', file);
                                                setPreview(file ? URL.createObjectURL(file) : (book?.cover_url ?? null));
                                            }}
                                        />
                                        <p className="text-muted-foreground mt-1 text-xs">
                                            {isEdit ? 'Biarkan kosong jika tidak ingin mengganti cover.' : 'Opsional.'}
                                        </p>
                                    </div>
                                </div>
                                <InputError message={errors.cover} />
                            </div>

                            <div className="flex gap-2 pt-2">
                                <Button type="submit" disabled={processing}>
                                    {processing ? <LoaderCircle className="size-4 animate-spin" /> : <Save className="size-4" />}
                                    {isEdit ? 'Simpan Perubahan' : 'Simpan Buku'}
                                </Button>
                                <Button asChild variant="outline">
                                    <Link href="/books">Batal</Link>
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
