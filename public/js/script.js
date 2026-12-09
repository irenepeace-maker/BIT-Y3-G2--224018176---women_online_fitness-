document.addEventListener('DOMContentLoaded', () => {
  const search = document.getElementById('programSearch');
  const results = document.getElementById('programResults');
  if (!search || !results) return;
  let timer;
  search.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(async () => {
      try {
        const response = await fetch(`?page=api_search&q=${encodeURIComponent(search.value)}`);
        if (!response.ok) throw new Error('Search failed');
        const programs = await response.json();
        results.replaceChildren();
        if (!programs.length) {
          const p = document.createElement('p'); p.className = 'empty-table'; p.textContent = 'No matching programs found.'; results.append(p); return;
        }
        const table = document.createElement('table');
        table.className = 'data-table';
        table.innerHTML = '<thead><tr><th>Program</th><th>Trainer</th><th>Duration</th><th>Price</th></tr></thead>';
        const tbody = document.createElement('tbody');
        programs.forEach(program => {
          const row = tbody.insertRow();
          row.insertCell().innerHTML = `<strong>${escapeHtml(program.title)}</strong>`;
          row.insertCell().textContent = program.trainer_name;
          row.insertCell().textContent = `${program.duration_weeks} weeks`;
          row.insertCell().textContent = `${Number(program.price).toFixed(2)} RWF`;
        });
        table.append(tbody);
        results.append(table);
      } catch (error) { results.textContent = 'Could not load programs. Please try again.'; }
    }, 250);
  });
});

function escapeHtml(value) {
  const div = document.createElement('div');
  div.textContent = String(value);
  return div.innerHTML;
}
