const app = document.getElementById('app');
const { api, token, role } = app.dataset;
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan-api');
const list = document.getElementById('daftar-artikel');

async function request(url, method = 'GET', body) {
  const response = await fetch(url, {
    method,
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
    body: body ? JSON.stringify(body) : undefined
  });
  const result = await response.json();
  if (!response.ok) throw new Error(result.message || `HTTP ${response.status}`);
  return result;
}

function tombol(teks, aksi) {
  const b = document.createElement('button');
  b.type = 'button';
  b.textContent = teks;
  b.addEventListener('click', aksi);
  return b;
}

async function loadArtikel() {
  list.textContent = 'Memuat data...';
  try {
    const { data } = await request(api);
    list.replaceChildren();
    if (!data.length) list.textContent = 'Belum ada artikel.';
    data.forEach((a) => {
      const item = document.createElement('article');
      const judul = document.createElement('h3');
      const isi = document.createElement('p');
      judul.textContent = a.judul;
      isi.textContent = a.isi;
      item.append(judul, isi);
      if (form) item.append(tombol('Ubah', () => {
        form.elements.id.value = a.id;
        form.elements.judul.value = a.judul;
        form.elements.isi.value = a.isi;
        form.scrollIntoView();
      }));
      if (role === 'admin') item.append(tombol('Hapus', async () => {
        if (!confirm('Hapus artikel ini?')) return;
        try {
          pesan.textContent = (await request(`${api}?id=${a.id}`, 'DELETE')).message;
          await loadArtikel();
        } catch (e) { pesan.textContent = 'Gagal: ' + e.message; }
      }));
      list.append(item);
    });
  } catch (e) {
    list.textContent = 'Gagal memuat data: ' + e.message;
  }
}

if (form) {
  const id = form.elements.id;
  form.addEventListener('reset', () => { id.value = ''; });
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = { judul: form.elements.judul.value.trim(), isi: form.elements.isi.value.trim() };
    pesan.textContent = 'Mengirim data...';
    try {
      const result = id.value
        ? await request(`${api}?id=${id.value}`, 'PUT', payload)
        : await request(api, 'POST', payload);
      pesan.textContent = result.message;
      form.reset();
      await loadArtikel();
    } catch (e) { pesan.textContent = 'Gagal: ' + e.message; }
  });
}
loadArtikel();
