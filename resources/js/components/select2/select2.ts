import 'select2-bootstrap-5-theme/dist/select2-bootstrap-5-theme.min.css';
const $ = window.jQuery;

interface Select2AjaxResult {
  id: string | number;
  text: string;
  [key: string]: unknown;
}

interface Select2AjaxResponse {
  results: Select2AjaxResult[];
  hasMore?: boolean;
}

type OnSelectedCallback = (data: Select2AjaxResult | null) => void;
type OnMultiSelectedCallback = (data: Select2AjaxResult[]) => void;

interface Select2AjaxOptions {
  selector: string;
  ajaxUrl?: string;
  placeholder?: string;
  multiple?: boolean;                          
  maxSelection?: number;                       
  additionalOptions?: Record<string, unknown>;
  onSelected?: OnSelectedCallback;
  onMultiSelected?: OnMultiSelectedCallback;  
}

export function initSelect2Ajax({
  selector,
  ajaxUrl,
  placeholder = 'Pilih opsi',
  multiple = false,
  maxSelection,
  additionalOptions = {},
  onSelected = () => {},
  onMultiSelected = () => {},
}: Select2AjaxOptions): void {
  if (!selector) return;

  const $el = $(selector);
  if (!$el.length) {
    console.warn(`initSelect2Ajax: element "${selector}" tidak ditemukan.`);
    return;
  }

  // Bangun options dasar
  const options: Record<string, unknown> = {
    width: '100%',
    theme: 'bootstrap-5',
    placeholder,
    allowClear: true,
    multiple,
    maximumSelectionLength: maxSelection ?? Infinity,
    ...additionalOptions,
  };

  // Tambahkan ajax hanya jika ajaxUrl tidak kosong
  if (ajaxUrl) {
    options.ajax = {
      url: ajaxUrl,
      dataType: 'json',
      delay: 250,
      data: (params: { term?: string; page?: number }) => ({
        q: params.term,
        page: params.page || 1,
      }),
      processResults: (data: Select2AjaxResponse, params: { page?: number }) => {
        params.page = params.page || 1;
     
        return {
          results: data.results,
          pagination: {
            more: data.hasMore ?? false,
          },
        };
      },
      cache: true,
    };
  }

  $el.select2(options);

  if (multiple) {
    $el.on('select2:select select2:unselect', function () {
      const selectedData = $el.select2('data') as Select2AjaxResult[];
      onMultiSelected(selectedData);
    });

    $el.on('select2:clear', function () {
      onMultiSelected([]);
    });
  } else {
    $el.on('select2:select', function (e: any) {
      const selectedData = e.params.data as Select2AjaxResult;
      onSelected(selectedData);
    });

    $el.on('select2:clear', function () {
      onSelected(null);
    });
  }
}