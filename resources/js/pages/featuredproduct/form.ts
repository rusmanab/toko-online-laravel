import handleSubmit from './handleSubmit';
import {initSelect2Ajax} from '../../components/select2/select2'

export default async function form(): Promise<void> {
    initSelect2Ajax({
        selector: '#product_id',
        placeholder: 'Pilih Status',
        multiple: true,
        ajaxUrl: '../product/select2',
        onSelected: (selected) => {
            console.log(`seleted ${selected}`)
        },
    });
    handleSubmit();
}