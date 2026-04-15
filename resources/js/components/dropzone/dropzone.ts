import Dropzone from 'dropzone';

// Nonaktifkan auto discover bawaan Dropzone
Dropzone.autoDiscover = false;

interface DropzoneOptions {
  selector: string;
  uploadUrl: string;
  maxFiles?: number;
  maxFilesize?: number;        // dalam MB
  acceptedFiles?: string;      // contoh: 'image/*' atau '.jpg,.png,.pdf'
  addRemoveLinks?: boolean;
  onSuccess?: (file: Dropzone.DropzoneFile, response: unknown) => void;
  onError?: (file: Dropzone.DropzoneFile, message: string) => void;
  onRemoved?: (file: Dropzone.DropzoneFile) => void;
  onMaxFilesReached?: () => void;
}

export function initDropzone({
  selector,
  uploadUrl,
  maxFiles = 10,
  maxFilesize = 10,
  acceptedFiles = 'image/*',
  addRemoveLinks = true,
  onSuccess = () => {},
  onError = () => {},
  onRemoved = () => {},
  onMaxFilesReached = () => {},
}: DropzoneOptions): Dropzone | null {
  const el = document.querySelector<HTMLElement>(selector);
  if (!el) {
    console.warn(`initDropzone: element "${selector}" tidak ditemukan.`);
    return null;
  }

  // Ambil CSRF token
  const csrfToken = document
    .querySelector<HTMLMetaElement>('meta[name="csrf-token"]')
    ?.getAttribute('content') ?? '';

  const dz = new Dropzone(el, {
    url: uploadUrl,
    maxFiles,
    maxFilesize,
    acceptedFiles,
    addRemoveLinks,
    headers: {
      'X-CSRF-TOKEN': csrfToken,
    },
    dictDefaultMessage: 'Klik atau seret file ke sini untuk upload',
    dictRemoveFile: 'Hapus',
    dictMaxFilesExceeded: 'Maksimal file sudah tercapai',
    dictInvalidFileType: 'Tipe file tidak diizinkan',
    dictFileTooBig: `Ukuran file terlalu besar. Maksimal ${maxFilesize}MB`,

    init() {
      this.on('success', (file, response) => {
        onSuccess(file, response);
      });

      this.on('error', (file, message) => {
        onError(file, message as string);
      });

      this.on('removedfile', (file) => {
        onRemoved(file);
      });

      this.on('maxfilesreached', () => {
        onMaxFilesReached();
      });
    },
  });

  return dz;
}