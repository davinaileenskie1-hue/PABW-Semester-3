import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { LoaderCircle, TriangleAlert } from 'lucide-react';

interface ConfirmDialogProps {
    open: boolean;
    title?: string;
    description: string;
    confirmLabel?: string;
    loading?: boolean;
    onConfirm: () => void;
    onCancel: () => void;
}

/**
 * Modal konfirmasi (dipakai sebelum menghapus data).
 */
export function ConfirmDialog({
    open,
    title = 'Konfirmasi Hapus',
    description,
    confirmLabel = 'Ya, Hapus',
    loading = false,
    onConfirm,
    onCancel,
}: ConfirmDialogProps) {
    return (
        <Dialog open={open} onOpenChange={(value) => !value && onCancel()}>
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle className="flex items-center gap-2">
                        <TriangleAlert className="size-5 text-red-600" />
                        {title}
                    </DialogTitle>
                    <DialogDescription>{description}</DialogDescription>
                </DialogHeader>
                <DialogFooter className="gap-2">
                    <Button variant="outline" onClick={onCancel} disabled={loading}>
                        Batal
                    </Button>
                    <Button variant="destructive" onClick={onConfirm} disabled={loading}>
                        {loading && <LoaderCircle className="size-4 animate-spin" />}
                        {confirmLabel}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
