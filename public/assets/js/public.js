document.querySelectorAll('img[data-lazy]').forEach((img) => {
  img.setAttribute('loading', 'lazy');
});
