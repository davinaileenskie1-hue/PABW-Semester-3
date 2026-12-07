import { type Paginated } from '@/types';
import { Link } from '@inertiajs/react';

/**
 * Pagination berbasis links paginator Laravel (server-side pagination).
 */
export function Pagination({ paginator }: { paginator: Paginated<unknown> }) {
    if (!paginator || paginator.last_page <= 1) {
        return null;
    }

    return (
        <div className="flex flex-wrap items-center gap-1">
            {paginator.links.map((link, index) =>
                link.url ? (
                    <Link
                        key={index}
                        href={link.url}
                        preserveScroll
                        className={`inline-flex h-9 min-w-9 items-center justify-center rounded-md border px-3 text-sm transition ${
                            link.active
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'border-input bg-background hover:bg-accent hover:text-accent-foreground'
                        }`}
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                ) : (
                    <span
                        key={index}
                        className="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-input px-3 text-sm opacity-40"
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                ),
            )}
        </div>
    );
}
