import Swal from 'sweetalert2';
import { formValidation } from '@form-validation/bundle/popular';
import { Trigger } from '@form-validation/plugin-trigger';
import { Bootstrap5 } from '@form-validation/plugin-bootstrap5';
import { SubmitButton } from '@form-validation/plugin-submit-button';

export default function handleSubmit(): void {
 
  const form = document.getElementById('formAdd') as HTMLFormElement | null;
  const btnSimpan = document.getElementById('btnSimpan') as HTMLButtonElement | null;

  if (!form || !btnSimpan) {
    console.warn('handleSubmit: form atau btnSimpan tidak ditemukan.');
    return;
  }

  const validator = formValidation(form, {
    fields: {
      coupon_name: {
        validators: {
          notEmpty: { message: 'Nama kupon wajib diisi.' },
        },
      },
      code: {
        validators: {
          notEmpty: { message: 'Kode kupon wajib diisi.' },
        },
      },
      coupon_type: {
        validators: {
          notEmpty: { message: 'Tipe kupon wajib dipilih.' },
        },
      },
      shipping: {
        validators: {
          notEmpty: { message: 'Status free shipping wajib dipilih.' },
        },
      },
      value: {
        validators: {
          notEmpty: { message: 'Nilai kupon wajib diisi.' },
        },
      },
      start_date: {
        validators: {
          notEmpty: { message: 'Tanggal mulai wajib diisi.' },
        },
      },
      end_date: {
        validators: {
          notEmpty: { message: 'Tanggal akhir wajib diisi.' },
        },
      }
    },
    plugins: {
        trigger: new Trigger(),
        submitButton: new SubmitButton(),
        bootstrap: new Bootstrap5({
            formClass: 'was-validated',
            rowPattern: /^(.*)$/,
            rowInvalidClass: 'has-error',
            rowValidClass: 'has-success',
            rowSelector: '.fv-row',
            eleInvalidClass: 'is-invalid',
            eleValidClass: 'is-valid',
        }),
    },
  });

  btnSimpan.addEventListener('click', async (e) => {
    e.preventDefault();


    const status = await validator.validate();
    if (status !== 'Valid') return;

    btnSimpan.setAttribute('data-kt-indicator', 'on');
    btnSimpan.disabled = true;

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
      });
      const result = await response.json();

      btnSimpan.removeAttribute('data-kt-indicator');
      btnSimpan.disabled = false;

      if (result.success) {
        await Swal.fire({
          text: result.message || 'Data berhasil disimpan!',
          icon: 'success',
          confirmButtonText: 'OK',
        });
        window.location.href = result.redirect || document.referrer;
      } else {
        Swal.fire({
          text: result.message || 'Terjadi kesalahan saat menyimpan data.',
          icon: 'error',
          confirmButtonText: 'OK',
        });
      }
    } catch (error) {
      btnSimpan.removeAttribute('data-kt-indicator');
      btnSimpan.disabled = false;

      Swal.fire({
        text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
        icon: 'error',
        confirmButtonText: 'OK',
      });
      console.error('Submit Error:', error);
    }
  });
}