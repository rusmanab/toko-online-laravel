import handleSubmit from './handleSubmit';
import { initTinyMCEAsync  } from '../../components/editor/tinymce';
import {initSelect2Ajax} from '../../components/select2/select2'

export default async function form(): Promise<void> {
    const ajaxUrlPelanggaran = "";

    await  initTinyMCEAsync(
        '#category_desc'
    );
    initSelect2Ajax({
        selector: '#status',
        placeholder: 'Pilih Status',
        onSelected: (selected) => {
            console.log(`seleted ${selected}`)
        },
    });
    handleSubmit();
}