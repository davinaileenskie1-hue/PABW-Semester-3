import { Transform, Type } from 'class-transformer';
import { IsInt, IsNotEmpty, IsString, Max, MaxLength, Min } from 'class-validator';

const trim = ({ value }) => (typeof value === 'string' ? value.trim() : value);

export class CreateBookDto {
  @Transform(trim)
  @IsString({ message: 'Judul harus berupa teks.' })
  @IsNotEmpty({ message: 'Judul buku wajib diisi.' })
  @MaxLength(200, { message: 'Judul buku maksimal 200 karakter.' })
  judul;

  @Transform(trim)
  @IsString({ message: 'Penulis harus berupa teks.' })
  @IsNotEmpty({ message: 'Nama penulis wajib diisi.' })
  @MaxLength(150, { message: 'Nama penulis maksimal 150 karakter.' })
  penulis;

  @Transform(trim)
  @IsString({ message: 'Penerbit harus berupa teks.' })
  @IsNotEmpty({ message: 'Nama penerbit wajib diisi.' })
  @MaxLength(150, { message: 'Nama penerbit maksimal 150 karakter.' })
  penerbit;

  @Type(() => Number)
  @IsInt({ message: 'Tahun terbit harus berupa angka.' })
  @Min(1900, { message: 'Tahun terbit tidak boleh kurang dari 1900.' })
  @Max(new Date().getFullYear(), {
    message: 'Tahun terbit tidak boleh melebihi tahun sekarang.',
  })
  tahun_terbit;

  @Type(() => Number)
  @IsInt({ message: 'Stok harus berupa angka.' })
  @Min(0, { message: 'Stok tidak boleh bernilai negatif.' })
  stok;
}
