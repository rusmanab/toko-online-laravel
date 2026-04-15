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
      product_name: {
        validators: {
          notEmpty: { message: 'Produk harus dipilih.' },
        },
      },
      description: {
        validators: {
          notEmpty: { message: 'Deskripsi harus diisi.' },
        },
      },
      price: {
        validators: {
          notEmpty: { message: 'Price harus diisi.' },
        },
      },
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

    // Sync TinyMCE ke textarea sebelum validasi
    const editor = window.tinymce?.get('description');
    if (editor) {
      window.tinymce.triggerSave();
      const descEl = document.getElementById('description') as HTMLTextAreaElement | null;
      if (descEl) descEl.value = editor.getContent();
    }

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