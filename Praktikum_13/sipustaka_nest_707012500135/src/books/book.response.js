// Bentuk data buku yang dibaca ReactJS Modul 12
export function bookToResponse(book, appUrl) {
  return {
    id: book.id,
    judul: book.judul,
    penulis: book.penulis,
    penerbit: book.penerbit,
    tahun_terbit: book.tahun_terbit,
    stok: book.stok,
    cover_name: book.cover_name,
    cover_url: book.cover_path ? `${appUrl}/api/books/${book.id}/cover` : null,
    created_at: book.created_at,
    updated_at: book.updated_at,
  };
}
