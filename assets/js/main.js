document.addEventListener('DOMContentLoaded', () => {
  const category = document.querySelector('#category');
  const department = document.querySelector('#department');
  if (category && department) {
    const options = [...department.querySelectorAll('option[data-category]')];
    const filter = () => {
      const selected = category.value;
      options.forEach(option => {
        option.hidden = selected !== '' && option.dataset.category !== selected;
        if (option.hidden && option.selected) department.value = '';
      });
    };
    category.addEventListener('change', filter); filter();
  }
});