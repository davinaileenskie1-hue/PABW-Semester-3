import { CheckCircle2, X, XCircle } from 'lucide-react';
import { useEffect } from 'react';

export type ToastType = 'success' | 'error';

export interface ToastItem {
    id: number;
    type: ToastType;
    message: string;
}

export function Toast({ item, onClose }: { item: ToastItem; onClose: (id: number) => void }) {
    useEffect(() => {
        const timer = setTimeout(() => onClose(item.id), 4000);
        return () => clearTimeout(timer);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [item.id]);

    const isSuccess = item.type === 'success';

    return (
        <div
            className={`pointer-events-auto flex w-80 items-start gap-3 rounded-lg border p-3 shadow-lg ${
                isSuccess
                    ? 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100'
                    : 'border-red-200 bg-red-50 text-red-900 dark:border-red-800 dark:bg-red-950 dark:text-red-100'
            }`}
            role="status"
        >
            {isSuccess ? <CheckCircle2 className="mt-0.5 size-5 shrink-0" /> : <XCircle className="mt-0.5 size-5 shrink-0" />}
            <p className="flex-1 text-sm leading-snug">{item.message}</p>
            <button onClick={() => onClose(item.id)} className="text-current/70 hover:text-current" aria-label="Tutup notifikasi">
                <X className="size-4" />
            </button>
        </div>
    );
}

export function ToastStack({ items, onClose }: { items: ToastItem[]; onClose: (id: number) => void }) {
    return (
        <div className="pointer-events-none fixed right-4 bottom-4 z-50 flex flex-col gap-2">
            {items.map((item) => (
                <Toast key={item.id} item={item} onClose={onClose} />
            ))}
        </div>
    );
}
