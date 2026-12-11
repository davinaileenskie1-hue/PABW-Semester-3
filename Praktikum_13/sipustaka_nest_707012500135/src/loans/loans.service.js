import {
  Dependencies,
  ForbiddenException,
  Injectable,
  NotFoundException,
} from '@nestjs/common';
import { ConfigService } from '@nestjs/config';
import { getRepositoryToken } from '@nestjs/typeorm';
import { Book } from '../books/book.entity';
import { bookToResponse } from '../books/book.response';
import { validationError } from '../common/validation-error';
import { Loan } from './loan.entity';

function toIsoDate(value) {
  if (!value) return null;
  return new Date(value).toISOString();
}

@Injectable()
@Dependencies(getRepositoryToken(Loan), getRepositoryToken(Book), ConfigService)
export class LoansService {
  constructor(loansRepository, booksRepository, config) {
    this.loansRepository = loansRepository;
    this.booksRepository = booksRepository;
    this.config = config;
  }

  // Bentuk data yang dibaca ReactJS Modul 12
  toResponse(loan) {
    const appUrl = this.config.get('APP_URL') || 'http://localhost:3000';

    return {
      id: loan.id,
      book_id: loan.book_id,
      user_id: loan.user_id,
      tanggal_pinjam: toIsoDate(loan.tanggal_pinjam),
      tanggal_kembali: toIsoDate(loan.tanggal_kembali),
      status: loan.status,
      created_at: loan.created_at,
      updated_at: loan.updated_at,
      book: loan.book ? bookToResponse(loan.book, appUrl) : null,
    };
  }

  async findEntity(id) {
    const loan = await this.loansRepository.findOne({
      where: { id: Number(id) },
      relations: { book: true },
    });

    if (!loan) throw new NotFoundException('Peminjaman tidak ditemukan');

    return loan;
  }

  async findOwnedLoan(id, userId) {
    const loan = await this.findEntity(id);

    if (loan.user_id !== Number(userId)) {
      throw new ForbiddenException(
        'Anda tidak memiliki izin untuk mengubah peminjaman ini',
      );
    }

    return loan;
  }

  async ensureBook(bookId) {
    const book = await this.booksRepository.findOne({
      where: { id: Number(bookId) },
    });

    if (!book) {
      throw validationError({ book_id: ['Buku tidak ditemukan.'] });
    }

    return book;
  }

  checkDates(tanggalPinjam, tanggalKembali) {
    if (
      tanggalPinjam &&
      tanggalKembali &&
      String(tanggalKembali) < String(tanggalPinjam)
    ) {
      throw validationError({
        tanggal_kembali: [
          'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
        ],
      });
    }
  }

  async findAll(userId) {
    const loans = await this.loansRepository.find({
      where: { user_id: Number(userId) },
      relations: { book: true },
      order: { created_at: 'DESC' },
    });

    return loans.map((loan) => this.toResponse(loan));
  }

  async findOne(id, userId) {
    return this.toResponse(await this.findOwnedLoan(id, userId));
  }

  async create(data, userId) {
    await this.ensureBook(data.book_id);
    this.checkDates(data.tanggal_pinjam, data.tanggal_kembali);

    const loan = await this.loansRepository.save(
      this.loansRepository.create({
        book_id: data.book_id,
        user_id: Number(userId),
        tanggal_pinjam: data.tanggal_pinjam,
        tanggal_kembali: data.tanggal_kembali || null,
        status: data.status || 'Dipinjam',
      }),
    );

    return this.findOne(loan.id, userId);
  }

  async update(id, data, userId) {
    const loan = await this.findOwnedLoan(id, userId);

    if (data.book_id !== undefined) {
      await this.ensureBook(data.book_id);
      loan.book_id = data.book_id;
    }

    this.checkDates(data.tanggal_pinjam, data.tanggal_kembali);

    if (data.tanggal_pinjam !== undefined) {
      loan.tanggal_pinjam = data.tanggal_pinjam;
    }
    if (data.tanggal_kembali !== undefined) {
      loan.tanggal_kembali = data.tanggal_kembali || null;
    }
    if (data.status !== undefined) {
      loan.status = data.status;
    }

    await this.loansRepository.save(loan);
    return this.findOne(loan.id, userId);
  }

  async remove(id, userId) {
    const loan = await this.findOwnedLoan(id, userId);
    await this.loansRepository.remove(loan);
    return { message: 'Peminjaman berhasil dihapus' };
  }
}
