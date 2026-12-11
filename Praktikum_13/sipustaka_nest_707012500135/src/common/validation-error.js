import { UnprocessableEntityException } from '@nestjs/common';

// Error 422 dengan format { message, errors } seperti Form Request Laravel
export function validationError(errors) {
  return new UnprocessableEntityException({
    message: 'Data yang dikirim tidak valid',
    errors,
  });
}
