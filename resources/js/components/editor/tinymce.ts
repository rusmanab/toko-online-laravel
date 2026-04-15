import tinymce from 'tinymce/tinymce';
import 'tinymce/themes/silver';
import 'tinymce/icons/default';
import 'tinymce/models/dom';
import 'tinymce/plugins/image';
import 'tinymce/plugins/media';
import 'tinymce/skins/ui/oxide/skin.min.css';
import 'tinymce/skins/ui/oxide-dark/skin.min.css';
import 'tinymce/skins/content/default/content.min.css';

declare const KTThemeMode: { getMode: () => string } | undefined;

window.tinymce = tinymce;

function getUploadHandler(uploadUrl: string) {
  return function (
    blobInfo: { blob: () => Blob; filename: () => string },
    success: (url: string) => void,
    failure: (msg: string) => void
  ) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', uploadUrl);

    const token = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');
    if (token) {
      xhr.setRequestHeader('X-CSRF-TOKEN', token.getAttribute('content') ?? '');
    }

    xhr.onload = function () {
      if (xhr.status !== 200) {
        failure('HTTP Error: ' + xhr.status);
        return;
      }

      let json: { location?: string };
      try {
        json = JSON.parse(xhr.responseText);
      } catch {
        failure('Invalid JSON: ' + xhr.responseText);
        return;
      }

      if (!json?.location) {
        failure('Upload gagal: ' + xhr.responseText);
        return;
      }

      success(json.location);
    };

    const formData = new FormData();
    formData.append('file', blobInfo.blob(), blobInfo.filename());
    xhr.send(formData);
  };
}

function buildOptions(selector: string, uploadUrl: string): Record<string, unknown> {
  const options: Record<string, unknown> = {
    selector,
    height: 480,
    branding: false,
    promotion: false,
    plugins: 'image media',
    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | image media',
    images_upload_handler: getUploadHandler(uploadUrl),
      skin: false,
    content_css: false,
  };

  if (typeof KTThemeMode !== 'undefined' && KTThemeMode.getMode() === 'dark') {
    options.skin = 'oxide-dark';
    options.content_css = 'dark';
  }

  return options;
}

export default function initTinyMCE(
  selector = '#description',
  uploadUrl = '/api/upload-image'
): void {
  tinymce.init(buildOptions(selector, uploadUrl));
}

export function initTinyMCEAsync(
  selector = '#description',
  uploadUrl = '/api/upload-image'
): Promise<unknown> {
  return new Promise((resolve) => {
    tinymce.init({
      ...buildOptions(selector, uploadUrl),
      setup(editor) {
        editor.on('init', () => resolve(editor));
      },
    });
  });
}