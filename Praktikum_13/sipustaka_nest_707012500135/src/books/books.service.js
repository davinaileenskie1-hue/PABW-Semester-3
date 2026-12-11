import { Dependencies, Injectable, NotFoundException } from '@nestjs/common';
import { ConfigService } from '@nestjs/config';
import { getRepositoryToken } from '@nestjs/typeorm';
import { existsSync } from 'node:fs';
import { Book } from './book.entity';
import { bookToResponse } from './book.response';
import { deleteStoredFile } from './upload.config';

@Injectable()
@Dependencies(getRepositoryToken(Book), ConfigService)
export class BooksService {
  constructor(booksRepository, config) {
    this.booksRepository = booksRepository;
    this.config = config;
  }

  toResponse(book) {
    const appUrl = this.config.get('APP_URL') || 'http://localhost:3000';
    return bookToResponse(book, appUrl);
  }

  async findEntity(id) {
    const book = await this.booksRepository.findOne({
      where: { id: Number(id) },
    });

    if (!book) throw new NotFoundException('Buku tidak ditemukan');

    return book;
  }

  async findAll() {
    const books = await this.booksRepository.find({
      order: { created_at: 'DESC' },
    });
    return books.map((book) => this.toResponse(book));
  }

  async findOne(id) {
    return this.toResponse(await this.findEntity(id));
  }

  async create(data, file) {
    const book = await this.booksRepository.save(
      this.booksRepository.create({
        judul: data.judul,
        penulis: data.penulis,
        penerbit: data.penerbit,
        tahun_terbit: data.tahun_terbit,
        stok: data.stok,
        cover_name: file ? file.originalname : null,
        cover_path: file ? file.path : null,
      }),
    );

    return this.findOne(book.id);
  }

  async update(id, data, file) {
    const book = await this.findEntity(id);

    if (data.judul !== undefined) book.judul = data.judul;
    if (data.penulis !== undefined) book.penulis = data.penulis;
    if (data.penerbit !== undefined) book.penerbit = data.penerbit;
    if (data.tahun_terbit !== undefined) book.tahun_terbit = data.tahun_terbit;
    if (data.stok !== undefined) book.stok = data.stok;

    if (file) {
      deleteStoredFile(book.cover_path); // ganti sampul lama
      book.cover_name = file.originalname;
      book.cover_path = file.path;
    } else if (data.remove_cover === '1') {
      deleteStoredFile(book.cover_path); // hapus sampul
      book.cover_name = null;
      book.cover_path = null;
    }

    await this.booksRepository.save(book);
    return this.findOne(book.id);
  }

  async remove(id) {
    const book = await this.findEntity(id);
    deleteStoredFile(book.cover_path);
    await this.booksRepository.remove(book);
    return { message: 'Buku berhasil dihapus' };
  }

  async findCover(id) {
    const book = await this.findEntity(id);

    if (!book.cover_path || !existsSync(book.cover_path)) {
      throw new NotFoundException('Sampul tidak ditemukan');
    }

    return book;
  }
}
