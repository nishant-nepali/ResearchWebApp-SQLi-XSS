document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('textarea[maxlength]').forEach((area) => {
    const counter = document.createElement('small');
    counter.className = 'muted';
    area.parentNode.appendChild(counter);
    const update = () => counter.textContent = `${area.value.length}/${area.maxLength} characters`;
    area.addEventListener('input', update);
    update();
  });
});
