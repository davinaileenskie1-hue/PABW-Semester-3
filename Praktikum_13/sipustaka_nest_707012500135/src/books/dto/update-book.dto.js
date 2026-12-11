import { Transform, Type } from 'class-transformer';
import {
  IsIn,
  IsInt,
  IsNotEmpty,
  IsOptional,
  IsString,
  Max,
  MaxLength,
  Min,
} from 'class-validator';

const trim = ({ value }) => (typeof value === 'string' ? value.trim() : value);

export class UpdateBookDto {
  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Judul harus berupa teks.' })
  @IsNotEmpty({ message: 'Judul buku wajib diisi.' })
  @MaxLength(200, { message: 'Judul buku maksimal 200 karakter.' })
  judul;

  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Penulis harus berupa teks.' })
  @IsNotEmpty({ message: 'Nama penulis wajib diisi.' })
  @MaxLength(150, { message: 'Nama penulis maksimal 150 karakter.' })
  penulis;

  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Penerbit harus berupa teks.' })
  @IsNotEmpty({ message: 'Nama penerbit wajib diisi.' })
  @MaxLength(150, { message: 'Nama penerbit maksimal 150 karakter.' })
  penerbit;

  @IsOptional()
  @Type(() => Number)
  @IsInt({ message: 'Tahun terbit harus berupa angka.' })
  @Min(1900, { message: 'Tahun terbit tidak boleh kurang dari 1900.' })
  @Max(new Date().getFullYear(), {
    message: 'Tahun terbit tidak boleh melebihi tahun sekarang.',
  })
  tahun_terbit;

  @IsOptional()
  @Type(() => Number)
  @IsInt({ message: 'Stok harus berupa angka.' })
  @Min(0, { message: 'Stok tidak boleh bernilai negatif.' })
  stok;

  // Dikirim ReactJS saat mengubah buku (method spoofing)
  @IsOptional()
  @IsIn(['PATCH'], { message: 'Method tidak valid.' })
  _method;

  // Bernilai '1' jika sampul lama ingin dihapus
  @IsOptional()
  @IsIn(['0', '1'], { message: 'Nilai remove_cover tidak valid.' })
  remove_cover;
}
