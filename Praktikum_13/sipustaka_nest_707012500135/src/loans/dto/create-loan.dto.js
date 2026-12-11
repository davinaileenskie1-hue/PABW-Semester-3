import { Type } from 'class-transformer';
import {
  IsDateString,
  IsIn,
  IsInt,
  IsNotEmpty,
  IsOptional,
  Min,
} from 'class-validator';

export class CreateLoanDto {
  @Type(() => Number)
  @IsInt({ message: 'ID buku harus berupa angka.' })
  @Min(1, { message: 'Buku wajib dipilih.' })
  book_id;

  @IsNotEmpty({ message: 'Tanggal pinjam wajib diisi.' })
  @IsDateString({}, { message: 'Tanggal pinjam harus berupa tanggal yang valid.' })
  tanggal_pinjam;

  @IsOptional()
  @IsDateString({}, { message: 'Tanggal kembali harus berupa tanggal yang valid.' })
  tanggal_kembali;

  @IsOptional()
  @IsIn(['Dipinjam', 'Dikembalikan'], {
    message: 'Status hanya boleh Dipinjam atau Dikembalikan.',
  })
  status;
}
