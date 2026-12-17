(() => {
  const fileInput = document.querySelector('#artifact');
  if (fileInput) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files && fileInput.files[0];
      if (file && file.size > 65536) {
        fileInput.setCustomValidity('Choose a training artifact smaller than 64 KiB.');
      } else {
        fileInput.setCustomValidity('');
      }
    });
  }
})();
