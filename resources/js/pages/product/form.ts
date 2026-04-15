import handleSubmit from './handleSubmit';
import { initTinyMCEAsync  } from '../../components/editor/tinymce';
import {initSelect2Ajax} from '../../components/select2/select2'
import { initDropzone } from '../../components/dropzone/dropzone';


export default async function form(): Promise<void> {
    const ajaxUrlPelanggaran = "";

    await  initTinyMCEAsync(
        '#description'
    );
    initSelect2Ajax({
        selector: '#status',
        placeholder: 'Pilih Status',
        onSelected: (selected) => {
            console.log(`seleted ${selected}`)
        },
    });
    initSelect2Ajax({
        selector: '#brand_id',
        placeholder: 'Select a brand',
        ajaxUrl: '../brand/select2',
        onSelected: (selected) => {
            
        },
    });
    initSelect2Ajax({
        selector: '#category_id',
        placeholder: 'Select a brand',
        ajaxUrl: '../category/select2',
        onSelected: (selected) => {
            console.log(`seleted ${selected}`)
        },
    });
    initDropzone({
        selector: '#kt_ecommerce_add_product_media',
        uploadUrl: '/api/upload',
        maxFiles: 5,
        maxFilesize: 2,              // 2MB
        acceptedFiles: '.jpg,.png,.webp',
        onSuccess: (file, response) => {
            console.log('Upload berhasil:', file.name, response);
        },
        onError: (file, message) => {
            console.error('Upload gagal:', file.name, message);
        },
        onRemoved: (file) => {
            console.log('File dihapus:', file.name);
        },
        onMaxFilesReached: () => {
            console.warn('Maksimal file tercapai!');
        },
    });
    handleSubmit();
}