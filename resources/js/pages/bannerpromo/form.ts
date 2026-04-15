import handleSubmit from './handleSubmit';
import { initTinyMCEAsync  } from '../../components/editor/tinymce';
import {initSelect2Ajax} from '../../components/select2/select2'

export default async function form(): Promise<void> {
    const ajaxUrlPelanggaran = "";

    initSelect2Ajax({
        selector: '#category_id',
        placeholder: 'Select a brand',
        ajaxUrl: '../category/select2',
        multiple: true,
        onSelected: (selected) => {
            console.log(`seleted ${selected}`)
        },
    });
    await  initTinyMCEAsync(
        '#desc'
    );
    handleSubmit();
}