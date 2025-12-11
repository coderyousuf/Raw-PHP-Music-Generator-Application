<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Raw PHP Music Store</title>
<style>
body{ font-family: Arial, sans-serif; margin:0; padding:0 }
.toolbar{ display:flex; gap:12px; padding:12px; align-items:center; background:#f5f5f5 }
.toolbar label{ font-size:14px }
.controls{ display:flex; gap:8px; align-items:center }
.container{ padding:12px }
table{ width:100%; border-collapse:collapse }
th,td{ border:1px solid #ddd; padding:8px }
.gallery{ display:grid; grid-template-columns: repeat(auto-fill,minmax(200px,1fr)); gap:12px }
.card{ border:1px solid #ccc; padding:8px }
.toggle{ margin-left:auto }
.pagination{ margin-top:8px }
</style>
</head>
<body>

<div class="toolbar">
<!-- <div class="controls">

<label>Language:
<select id="langSelect">
<option value="en_US">English (US)</option>
<option value="de_DE">Deutsch (DE)</option>
</select>
</label>

<label>Seed:
<input id="seedInput" type="text" placeholder="random or custom" style="width:160px">
<button id="randSeed">Random</button>
</label>
<label>Likes avg:
<input id="likesInput" type="range" min="0" max="10" step="0.1" value="1">
<span id="likesVal">1.0</span>
</label>

</div> -->
<div class="controls">
  <label class="control-label">Language:
    <select id="langSelect" class="control-select">
      <option value="en_US">English (US)</option>
      <option value="de_DE">Deutsch (DE)</option>
    </select>
  </label>

  <label class="control-label">Seed:
    <input id="seedInput" type="text" placeholder="random or custom" class="control-input">
    <button id="randSeed" class="control-btn">Random</button>
  </label>

  <label class="control-label">Likes avg:
    <input id="likesInput" type="range" min="0" max="10" step="0.1" value="1" class="control-range">
    <span id="likesVal" class="likes-value">1.0</span>
  </label>
</div>

<style>
.controls {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  padding: 15px;
  background: #f5f7fa;
  border-radius: 12px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.05);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.control-label {
  display: flex;
  flex-direction: column;
  font-weight: 500;
  color: #333;
  min-width: 180px;
}

.control-select,
.control-input {
  margin-top: 5px;
  padding: 8px 12px;
  border: 2px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.3s ease;
}

.control-select:focus,
.control-input:focus {
  border-color: #5b8df9;
  box-shadow: 0 0 8px rgba(91,141,249,0.3);
  outline: none;
}

.control-btn {
  margin-top: 5px;
  padding: 8px 14px;
  background: linear-gradient(135deg, #5b8df9, #1f64e6);
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}

.control-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(91,141,249,0.4);
}

.control-range {
  width: 100%;
  margin-top: 5px;
  accent-color: #5b8df9;
}

.likes-value {
  display: inline-block;
  margin-left: 10px;
  font-weight: bold;
  color: #5b8df9;
}
</style>


<script>
const likesInput = document.getElementById('likesInput');
const likesVal = document.getElementById('likesVal');

likesInput.addEventListener('input', () => {
  likesVal.textContent = parseFloat(likesInput.value).toFixed(1);
});
</script>


<!-- <div class="toggle">
<button id="modeTable">Table Views</button>
<button id="modeGallery">Gallery View</button>
</div> -->
<div class="toggle">
  <button id="modeTable">
    📊 Table View
  </button>
  <button id="modeGallery">
    🖼️ Gallery View
  </button>
</div>

<style>
.toggle {
  display: flex;
  gap: 10px;
}

.toggle button {
  padding: 8px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 5px;
  transition: background-color 0.2s;
}

/* Button colors */
#modeTable {
  background-color: #4CAF50; /* green */
  color: white;
}

#modeTable:hover {
  background-color: #45a049;
}

#modeGallery {
  background-color: #2196F3; /* blue */
  color: white;
}

#modeGallery:hover {
  background-color: #0b7dda;
}
</style>

</div>

<div class="container">

<div id="tableView" style="display:block">
<table>
<thead>
<tr><th>#</th><th>Title</th><th>Artist</th><th>Album</th><th>Genre</th><th>Likes</th></tr>
</thead>
<tbody id="tableBody"></tbody>
</table>

<!-- <div class="pagination">
<button id="prevPage">Prev</button>
<span id="pageInfo">Page 1</span>
<button id="nextPage">Next</button>
</div> -->
<div class="pagination">
  <button id="prevPage">⏮️ Prev</button>
  <span id="pageInfo">Page 1</span>
  <button id="nextPage">Next ⏭️</button>
</div>

<style>
.pagination {
  display: flex;
  justify-content: center; /* center horizontally */
  align-items: center;
  gap: 15px;
  margin: 20px 0;
  font-family: Arial, sans-serif;
}

.pagination button {
  padding: 8px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
  color: white;
  transition: transform 0.2s, background-color 0.2s;
}

/* Prev button color */
#prevPage {
  background-color: #f39c12; /* orange */
}

#prevPage:hover {
  background-color: #e67e22;
  transform: scale(1.05);
}

/* Next button color */
#nextPage {
  background-color: #16a085; /* teal */
}

#nextPage:hover {
  background-color: #1abc9c;
  transform: scale(1.05);
}

/* Page info */
#pageInfo {
  font-weight: bold;
  font-size: 16px;
  color: #333;
}
</style>

</div>

<div id="galleryView" style="display:none">
<div id="gallery" class="gallery"></div>
<div id="galleryLoading">Scroll to load more...</div>
</div>
</div>

<script>
    /* ------------------------------
   GLOBAL STATE
------------------------------ */
const state = {
    lang: 'en_US',
    seed: Date.now(),         // initial random seed
    likesAvg: 1.0,
    mode: 'table',
    page: 1,
    per_page: 12,
    galleryPage: 1
};

/* ------------------------------
   ELEMENTS
------------------------------ */
const elems = {
    langSelect: document.getElementById('langSelect'),
    seedInput: document.getElementById('seedInput'),
    randSeed: document.getElementById('randSeed'),
    likesInput: document.getElementById('likesInput'),
    likesVal: document.getElementById('likesVal'),
    modeTable: document.getElementById('modeTable'),
    modeGallery: document.getElementById('modeGallery'),
    tableView: document.getElementById('tableView'),
    galleryView: document.getElementById('galleryView'),
    tableBody: document.getElementById('tableBody'),
    prevPage: document.getElementById('prevPage'),
    nextPage: document.getElementById('nextPage'),
    pageInfo: document.getElementById('pageInfo'),
    gallery: document.getElementById('gallery')
};

/* ------------------------------
   RANDOM 64-BIT SEED GENERATOR
------------------------------ */
function generateRandomSeed() {
    const high = Math.floor(Math.random() * 0xFFFFFFFF);
    const low  = Math.floor(Math.random() * 0xFFFFFFFF);
    return (high * 4294967296 + low) % Number.MAX_SAFE_INTEGER;
}

/* ------------------------------
   API FETCH
------------------------------ */
async function fetchBatch(page, per_page){
    const params = new URLSearchParams({
        lang: state.lang,
        seed: state.seed,
        page,
        per_page,
        likesAvg: state.likesAvg
    });

    try {
        const response = await fetch('/iTransition/Task5-myMusic/Raw-php-music-generator/api/generate.php?' + params);
        if(!response.ok) throw new Error('Network response not ok');
        return await response.json();
    } catch(err) {
        console.error('Fetch error:', err);
        return { results: [], page };
    }
}

/* ------------------------------
   TABLE RENDERING
------------------------------ */
async function renderTable(page){
    const data = await fetchBatch(page, state.per_page);
    state.page = page;
    elems.tableBody.innerHTML = '';

    data.results.forEach(r=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${r.index}</td>
            <td>${r.title}</td>
            <td>${r.artist}</td>
            <td>${r.album}</td>
            <td>${r.genre}</td>
            <td>${r.likes}</td>
        `;
        tr.addEventListener('click', ()=> toggleExpanded(tr, r));
        elems.tableBody.appendChild(tr);
    });

    elems.pageInfo.textContent = 'Page ' + data.page;
}

function toggleExpanded(row, record){
    const next = row.nextElementSibling;
    if (next && next.classList.contains('expanded')) { next.remove(); return; }

    document.querySelectorAll('.expanded').forEach(e=>e.remove());

    const tr = document.createElement('tr');
    tr.classList.add('expanded');

    const td = document.createElement('td');
    td.colSpan = 6;
    td.innerHTML = `
        <div style="display:flex; gap:12px;">
            <img src="${record.cover_url}" width="160">
            <div>
                <h3>${record.title}</h3>
                <p>${record.artist} — ${record.album}</p>
                <audio controls src="${record.audio_url}"></audio>
                <p>A quirky, generated review for ${record.title}.</p>
            </div>
        </div>
    `;

    tr.appendChild(td);
    row.parentNode.insertBefore(tr, row.nextSibling);
}

/* ------------------------------
   GALLERY RENDER
------------------------------ */
let loading = false; // scroll flag

async function loadGalleryPage(page){
    loading = true;
    const data = await fetchBatch(page, state.per_page);

    data.results.forEach(r=>{
        const div = document.createElement('div');
        div.className = 'card';
        div.innerHTML = `
            <img src="${r.cover_url}" width="100%">
            <h4>${r.title}</h4>
            <p>${r.artist}</p>
            <p>❤ ${r.likes}</p>
            <audio controls src="${r.audio_url}"></audio>
        `;
        elems.gallery.appendChild(div);
    });
    loading = false;
}

/* ------------------------------
   RESET HELPERS
------------------------------ */
function resetTable(){
    state.page = 1;
    renderTable(1);
}

function resetGallery(){
    state.galleryPage = 1;
    elems.gallery.innerHTML = '';
    loadGalleryPage(1);
    window.scrollTo(0,0);
}

/* ------------------------------
   EVENT HANDLERS
------------------------------ */
elems.langSelect.addEventListener('change', ()=>{
    state.lang = elems.langSelect.value;
    resetTable();
    resetGallery();
});

elems.randSeed.addEventListener('click', ()=>{
    const newSeed = generateRandomSeed();
    state.seed = newSeed;
    elems.seedInput.value = newSeed;
    resetTable();
    resetGallery();
});

elems.seedInput.addEventListener('input', ()=>{
    state.seed = parseInt(elems.seedInput.value) || generateRandomSeed();
    resetTable();
    resetGallery();
});

elems.likesInput.addEventListener('input', ()=>{
    state.likesAvg = parseFloat(elems.likesInput.value);
    elems.likesVal.textContent = state.likesAvg.toFixed(1);

    if (state.mode === 'table') renderTable(state.page);
    else {
        elems.gallery.innerHTML='';
        state.galleryPage=1;
        loadGalleryPage(1);
    }
});

elems.modeTable.addEventListener('click', ()=>{
    state.mode='table';
    elems.tableView.style.display='block';
    elems.galleryView.style.display='none';
    resetTable();
});
elems.modeGallery.addEventListener('click', ()=>{
    state.mode='gallery';
    elems.tableView.style.display='none';
    elems.galleryView.style.display='block';
    resetGallery();
});

elems.prevPage.addEventListener('click', ()=>{
    if (state.page>1) renderTable(state.page-1);
});
elems.nextPage.addEventListener('click', ()=>{
    renderTable(state.page+1);
});

/* ------------------------------
   INFINITE SCROLL
------------------------------ */
window.addEventListener('scroll', ()=>{
    if (state.mode !== 'gallery') return;
    if (loading) return;

    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 200) {
        state.galleryPage++;
        loadGalleryPage(state.galleryPage);
    }
});

/* ------------------------------
   INITIAL PAGE LOAD
------------------------------ */
resetTable();
resetGallery();

</script>

</body>
</html>


        