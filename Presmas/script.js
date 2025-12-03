// script.js — render data, enable search/filter/sort, modal detail
const cardsEl = document.getElementById('cards');
const searchInput = document.getElementById('search');
const filterCategory = document.getElementById('filterCategory');
const sortSelect = document.getElementById('sort');
const emptyEl = document.getElementById('empty');
const modal = document.getElementById('modal');
const modalContent = document.getElementById('modalContent');
const closeModal = document.getElementById('closeModal');
const yearEl = document.getElementById('year');
yearEl.textContent = new Date().getFullYear();

let awards = [];

// build URL relatif yang robust terhadap subfolder
const awardsUrl = new URL('./awards.json', window.location.href).toString();

fetch(awardsUrl)
  .then(r => {
    if (!r.ok) throw new Error('fetch failed ' + r.status);
    return r.json();
  })
  .then(data => { awards = data; render(awards); })
  .catch(err => {
    console.warn('Gagal fetch awards.json, pakai fallback sample. Error:', err);
    awards = [
      {"id":"a1","title":"Juara 1 Nasional Olimpiade Matematika","student":"Andi Saputra","category":"Akademik","competition":"Olimpiade Matematika Nasional","year":2024,"level":"Nasional","description":"Mendapatkan medali emas dalam babak final ONM 2024.","image":""},
      {"id":"a2","title":"Juara 2 Lomba Debat Bahasa Inggris","student":"Sari Putri","category":"Non-Akademik","competition":"Intercollegiate Debate 2023","year":2023,"level":"Regional","description":"Tim Esa Unggul meraih posisi runner-up dalam kompetisi debat antar perguruan tinggi.","image":""},
      {"id":"a3","title":"Pemenang Hackathon Kesehatan Digital","student":"Tim DevMed","category":"Non-Akademik","competition":"HackHealth 2025","year":2025,"level":"Nasional","description":"Mengembangkan prototipe aplikasi monitoring pasien berbasis AI.","image":""}
    ];
    render(awards);
  });

function render(list){
  const q = searchInput.value.trim().toLowerCase();
  const category = filterCategory.value;
  let filtered = list.filter(item=>{
    const text = `${item.title} ${item.student} ${item.competition} ${item.year}`.toLowerCase();
    if (q && !text.includes(q)) return false;
    if (category !== 'all' && item.category !== category) return false;
    return true;
  });

  const sort = sortSelect.value;
  if (sort === 'newest') filtered.sort((a,b)=>b.year - a.year);
  else if (sort === 'oldest') filtered.sort((a,b)=>a.year - b.year);
  else if (sort === 'name') filtered.sort((a,b)=>a.student.localeCompare(b.student));

  cardsEl.innerHTML = '';
  if (filtered.length === 0){
    emptyEl.hidden = false;
    return;
  } else {
    emptyEl.hidden = true;
  }

  filtered.forEach(item=>{
    const div = document.createElement('article');
    div.className = 'card';
    div.innerHTML = `
      <div class="thumb" aria-hidden="true">${(item.student||'') .split(' ').map(s=>s[0]).slice(0,2).join('')}</div>
      <div>
        <h4>${escapeHtml(item.title)}</h4>
        <div class="meta"><strong>${escapeHtml(item.student)}</strong> · ${escapeHtml(item.year)} · ${escapeHtml(item.level || '')}</div>
        <div class="tags">
          <span class="tag">${escapeHtml(item.category)}</span>
          <span class="tag">${escapeHtml(item.competition)}</span>
        </div>
      </div>
      <div class="card-actions">
        <button class="btn" data-id="${escapeHtml(item.id)}">Detail</button>
      </div>
    `;
    cardsEl.appendChild(div);
  });

  document.querySelectorAll('.btn[data-id]').forEach(b=>{
    b.addEventListener('click', e=>{
      const id = b.getAttribute('data-id');
      const item = list.find(x=>x.id===id);
      if (item) openModal(item);
    });
  });
}

function openModal(item){
  modalContent.innerHTML = `
    <h3>${escapeHtml(item.title)}</h3>
    <p class="meta"><strong>${escapeHtml(item.student)}</strong> · ${escapeHtml(item.year)} · ${escapeHtml(item.level || '')}</p>
    <p><strong>Kompetisi:</strong> ${escapeHtml(item.competition)}</p>
    <p>${escapeHtml(item.description || '')}</p>
    <div style="margin-top:0.8rem">
      <button id="closeInModal" class="btn secondary">Tutup</button>
    </div>
  `;
  modal.setAttribute('aria-hidden','false');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
  modal.addEventListener('click', onModalClick);
  document.getElementById('closeInModal').addEventListener('click', closeModalHandler);
  closeModal.addEventListener('click', closeModalHandler);
  document.addEventListener('keydown', onKeyDown);
}

function closeModalHandler(){
  modal.setAttribute('aria-hidden','true');
  modal.style.display = 'none';
  document.body.style.overflow = '';
  modal.removeEventListener('click', onModalClick);
  document.removeEventListener('keydown', onKeyDown);
}

function onModalClick(e){
  if (e.target === modal) closeModalHandler();
}
function onKeyDown(e){
  if (e.key === 'Escape') closeModalHandler();
}

[searchInput, filterCategory, sortSelect].forEach(el=>{
  el.addEventListener('input', ()=>render(awards));
});

function escapeHtml(str){
  if (!str) return '';
  return String(str).replace(/[&<>"'`=\/]/g, s=>({
    '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'
  })[s]);
}