document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('jobSearch');
  const keyword = document.getElementById('keyword');
  const location = document.getElementById('location');
  const experience = document.getElementById('experience');
  const cards = Array.from(document.querySelectorAll('.job-item'));
  const noResults = document.getElementById('noResults');

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    const q = keyword.value.trim().toLowerCase();
    const place = location.value.trim().toLowerCase();
    const level = experience.value.trim().toLowerCase();
    let visible = 0;
    cards.forEach(card => {
      const title = (card.dataset.title + ' ' + card.dataset.company).toLowerCase();
      const city = card.dataset.location.toLowerCase();
      const jobLevel = card.dataset.level.toLowerCase();
      const match = (!q || title.includes(q)) && (!place || city.includes(place)) && (!level || jobLevel === level);
      card.classList.toggle('d-none', !match);
      if (match) visible++;
    });
    noResults.classList.toggle('d-none', visible !== 0);
    document.getElementById('recent-jobs').scrollIntoView({ behavior: 'smooth' });
  });

  document.querySelectorAll('.trending a, .category-card').forEach(link => {
    link.addEventListener('click', function () {
      const text = this.textContent.trim().replace('Explore opportunities', '').trim();
      if (text && !text.includes('Explore')) keyword.value = text;
      form.dispatchEvent(new Event('submit'));
    });
  });

  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    backToTop.style.display = window.scrollY > 450 ? 'grid' : 'none';
  });
  backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
});