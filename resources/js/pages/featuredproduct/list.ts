import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import 'datatables.net-bs5';
import { DATATABLE_LANGUAGE } from '../../constants/datatable';
import Swal from 'sweetalert2';
import axios from 'axios';

export default function initDatatable(): void {
  console.log("List product_name");

  const tableEl = document.getElementById('tableList') as HTMLElement | null;
  if (!tableEl) return;

  const routeAjax   = tableEl.dataset.routelist ?? '';
  const routeDelete = tableEl.dataset.routedelete ?? '';

  const table = $('#tableList').DataTable({
    processing: true,
    serverSide: true,
    //dom: "<'row mb-3'<'col-md-4 mb-3 mb-md-0'l><'col-md-8 text-right'<'d-flex justify-content-end'fB>>>t<'row align-items-center'<'mr-auto col-md-6 mb-3 mb-md-0 mt-n2'i><'mb-0 col-md-6'p>>",
    searching: false,     
    lengthChange: false,  
    lengthMenu: [10, 20, 30, 40, 50],
    responsive: true,
    language: DATATABLE_LANGUAGE,
    order: [[1, 'desc']],
    ajax: routeAjax,
    columns: [
      { data: 'id',name: 'id',orderable: false,searchable: false  },
      { data: 'product_name',name: 'product_name',orderable: true },
      { data: 'price',name: 'price',orderable: true },
      { data: 'action',  name: 'action',  orderable: false, searchable: false  },  
    ],
  });
  table.on('draw.dt', function () {
      KTMenu.createInstances();
  });
  // Auto re-index nomor urut
  table.on('order.dt search.dt', function () {
    let i = 1;
    table.cells(null, 0, { search: 'applied', order: 'applied' }).every(function () {
      this.data(i++);
    });
  }).draw();

  // Handler delete
  $('body').on('click', '.delete', async function () {
    const dataid = $(this).data('id') as string | number;

    const confirm = await Swal.fire({
      title: 'Apakah Anda yakin akan menghapus data?',
      text: 'Anda tidak bisa mengembalikan data ini!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Hapus',
      cancelButtonText: 'Batal',
    });

    if (!confirm.isConfirmed) return;

    try {
      const { data: result } = await axios.post(routeDelete, { id: dataid });

      await Swal.fire({
        title: result.message,
        icon: result.success ? 'success' : 'error',
      });

      table.ajax.reload();
    } catch (error) {
      Swal.fire({
        title: 'Terjadi kesalahan sistem.',
        icon: 'error',
      });
      console.error('Delete Error:', error);
    }
  });
}