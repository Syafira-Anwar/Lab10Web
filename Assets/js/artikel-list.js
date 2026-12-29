const $ = (id) => document.getElementById(id);
const api = $('daftar').dataset.api;
let timer;
let controller;

async function load(page = 1) {
  controller?.abort(); // batalkan request lama agar hasil tidak tertukar
  controller = new AbortController();
  $('status').textContent = 'Memuat data...';
  const params = new URLSearchParams({ q: $('keyword').value.trim(), page, per_page: $('per').value, sort: $('sort').value });
  try {
    const response = await fetch(`${api}?${params}`, { signal: controller.signal });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const { data, pagination: p } = await response.json();
    $('article-list').replaceChildren(...data.map((item) => {
      const article = document.createElement('article');
      const judul = document.createElement('h3');
      const isi = document.createElement('p');
      judul.textContent = item.judul;
      isi.textContent = item.isi;
      article.append(judul, isi);
      return article;
    }));
    $('status').textContent = p.total ? `${p.total} data ditemukan.` : 'Data tidak ditemukan.';
    renderPagination(p);
  } catch (error) {
    if (error.name === 'AbortError') return;
    $('article-list').replaceChildren();
    $('pagination').replaceChildren();
    $('status').textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function renderPagination({ current_page: now, total_pages: total }) {
  const nav = $('pagination');
  nav.replaceChildren();
  if (total <= 1) return;
  const tombol = (teks, page, disabled) => {
    const b = document.createElement('button');
    b.textContent = teks;
    b.disabled = disabled;
    b.addEventListener('click', () => load(page));
    nav.append(b, ' ');
  };
  tombol('Sebelumnya', now - 1, now <= 1);
  for (let i = Math.max(1, now - 2); i <= Math.min(total, now + 2); i++) tombol(i, i, i === now);
  tombol('Berikutnya', now + 1, now >= total);
}

$('keyword').addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(load, 350, 1);
});
$('per').addEventListener('change', () => load(1));
$('sort').addEventListener('change', () => load(1));
load();
