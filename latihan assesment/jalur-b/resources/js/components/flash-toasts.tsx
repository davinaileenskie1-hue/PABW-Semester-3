import { type SharedData } from '@/types';
import { usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { ToastStack, type ToastItem } from './toast';

/**
 * Menampilkan flash message dari Laravel (session success / error)
 * sebagai toast tanpa reload halaman.
 */
export function FlashToasts() {
    const { flash } = usePage<SharedData>().props;
    const [items, setItems] = useState<ToastItem[]>([]);

    useEffect(() => {
        const incoming: ToastItem[] = [];

        if (flash?.success) {
            incoming.push({ id: Date.now(), type: 'success', message: flash.success });
        }

        if (flash?.error) {
            incoming.push({ id: Date.now() + 1, type: 'error', message: flash.error });
        }

        if (incoming.length > 0) {
            setItems((prev) => [...prev, ...incoming]);
        }
    }, [flash?.success, flash?.error]);

    return <ToastStack items={items} onClose={(id) => setItems((prev) => prev.filter((item) => item.id !== id))} />;
}
