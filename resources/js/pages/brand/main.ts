import initDatatable from './list'
import form from './form'


export default  function main(): void {
  const page = document.body.dataset.page;
  console.log(`Brand ${page}`);
  if (!page) return;

  if (page.includes('index')) {
    initDatatable();
  } else if (page.includes('form')) {
    console.log(`Brand ${page} form`);
    form();
  }
}