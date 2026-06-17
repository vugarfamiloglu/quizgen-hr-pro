export const resizable = {
  mounted(el) {
    const table = el.matches('table.rt') ? el : el.querySelector('table.rt');
    if (!table) return;
    const ths = [...table.querySelectorAll('thead th')];
    ths.forEach((th, i) => {
      if (i === ths.length - 1 || th.querySelector('.col-resizer')) return;
      th.style.position = 'relative';
      const h = document.createElement('span');
      h.className = 'col-resizer';
      let sx = 0, sw = 0;
      const move = (e) => { th.style.width = `${Math.max(60, sw + (e.pageX - sx))}px`; };
      const up = () => { h.classList.remove('drag'); document.removeEventListener('mousemove', move); document.removeEventListener('mouseup', up); document.body.style.userSelect = ''; };
      h.addEventListener('mousedown', (e) => { sx = e.pageX; sw = th.offsetWidth; h.classList.add('drag'); document.body.style.userSelect = 'none'; document.addEventListener('mousemove', move); document.addEventListener('mouseup', up); e.preventDefault(); });
      th.appendChild(h);
    });
  },
};
