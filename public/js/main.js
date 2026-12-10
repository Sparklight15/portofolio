const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
function syncHomeLock(){
  const anyOverlayOpen = $$('.ov.open, .pd-backdrop.open').length > 0;
  document.documentElement.classList.toggle('home-locked', !anyOverlayOpen);
  if(!anyOverlayOpen){
    window.scrollTo(0, 0);
    document.documentElement.scrollTop = 0;
    document.body.scrollTop = 0;
  }
}
syncHomeLock();

function applyTheme(t){document.documentElement.dataset.theme=t;$$('#theme button').forEach(b=>b.classList.toggle('on',b.dataset.t===t))}
function setTheme(t){try{localStorage.setItem('theme',t)}catch(e){}applyTheme(t)}
applyTheme(document.documentElement.dataset.theme||'light');
$$('#theme button').forEach(b=>b.onclick=e=>{e.stopPropagation();setTheme(b.dataset.t)});
const menu=$('#menu'),btn=$('#menuBtn');
function view(v){if($('#vMain'))$('#vMain').hidden=v!=='main';if($('#vContact'))$('#vContact').hidden=v!=='contact';if($('#menuBack'))$('#menuBack').hidden=v==='main';if($('#dots'))$('#dots').style.display=v==='main'?'flex':'none';if($('#mtitle'))$('#mtitle').textContent=v==='contact'?$('#toContact')?.textContent.trim()||'':''}
function toggle(on){menu?.classList.toggle('show',on);btn?.setAttribute('aria-expanded',on);if(on)view('main')}
if(btn)btn.onclick=e=>{e.stopPropagation();toggle(!menu?.classList.contains('show'))};
if($('#toContact'))$('#toContact').onclick=()=>view('contact');
if($('#menuBack'))$('#menuBack').onclick=()=>view('main');
menu?.addEventListener('click',e=>e.stopPropagation());
document.addEventListener('click',()=>toggle(false));

/* ===== Masonry grid halaman Projects ===== */
function layoutMasonry(){
  const m=$('#masonry');
  if(!m||m.hidden)return;
  const gap=parseFloat(getComputedStyle(m).getPropertyValue('--gap'))||12;
  m.classList.add('packed');
  [...m.children].forEach(c=>{
    if(c.hidden){c.style.gridRowEnd='';return}
    c.style.gridRowEnd='span '+Math.ceil(c.offsetHeight+gap);
  });
}
let masonryRaf=0;
function queueMasonry(){
  cancelAnimationFrame(masonryRaf);
  masonryRaf=requestAnimationFrame(layoutMasonry);
}
layoutMasonry();
addEventListener('resize',queueMasonry);
addEventListener('load',queueMasonry);
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(queueMasonry);

/* ===== Splash: gambar bintang → terbang → jatuh → memantul → duduk di headline (teknik FLIP) ===== */
(async function splash(){
  const root=document.documentElement;
  if(!root.classList.contains('splash-on'))return;

  try{sessionStorage.setItem('splashSeen','1')}catch(e){}

  const bg=$('.splash'),star=$('.splash-star');
  const slot=$('.headline .st'),slotSvg=slot&&slot.querySelector('svg');
  const em=$('.headline em'),g=$('.headline .g');
  const wait=ms=>new Promise(r=>setTimeout(r,ms));
  const anims=[];
  let finished=false;

  function revealHome(){root.classList.add('splash-done')}
  function finish(){
    if(finished)return;finished=true;
    root.classList.remove('splash-on');root.classList.add('splash-done');
    if(slot)slot.style.visibility='';
    bg&&bg.remove();star&&star.remove();
    anims.forEach(a=>{try{a.cancel()}catch(e){}});
    syncHomeLock();
  }

  if(!bg||!star||!slotSvg){finish();return}
  slot.style.visibility='hidden';
  setTimeout(finish,7000);

  const T=(x,y,r,sx,sy)=>`translate(${x}px,${y}px) rotate(${r}deg) scale(${sx},${sy})`;
  const W=star.offsetWidth;
  const sx=innerWidth/2-W/2, sy=innerHeight/2-W/2;
  star.style.transform=T(sx,sy,0,1,1);

  [...star.querySelectorAll('path')].forEach((p,i)=>{
    anims.push(p.animate([{strokeDashoffset:1},{strokeDashoffset:0}],
      {duration:360,delay:80+i*90,easing:'cubic-bezier(.3,.7,.3,1)',fill:'both'}));
  });
  anims.push(star.firstElementChild.animate(
    [{transform:'rotate(-40deg)'},{transform:'rotate(0deg)'}],
    {duration:1000,easing:'cubic-bezier(.2,.7,.2,1)'}));

  await Promise.all([wait(1050),Promise.race([document.fonts?document.fonts.ready:0,wait(1500)])]);
  if(finished)return;

  const r=slotSvg.getBoundingClientRect();
  const sc=r.width/W;
  const tx=r.left+r.width/2-W/2, ty=r.top+r.height/2-W/2;
  const hy=Math.max(ty-Math.max(120,innerHeight*.18),24-W/2);
  const bounce=Math.min(30,Math.max(14,r.width*.5));
  const D=1500;

  const fall=star.animate([
    {transform:T(sx,sy,0,1,1),offset:0,easing:'cubic-bezier(.3,.1,.2,1)'},
    {transform:T(tx,hy,200,sc*1.7,sc*1.7),offset:.34,easing:'cubic-bezier(.6,0,.9,.5)'},
    {transform:T(tx,ty,360,sc*1.18,sc*.8),offset:.62,easing:'cubic-bezier(.15,.8,.35,1)'},
    {transform:T(tx,ty-bounce,380,sc*.96,sc*1.06),offset:.77,easing:'cubic-bezier(.6,0,.9,.5)'},
    {transform:T(tx,ty,360,sc*1.08,sc*.92),offset:.9,easing:'ease-out'},
    {transform:T(tx,ty,360,sc,sc),offset:1}
  ],{duration:D,fill:'forwards'});
  anims.push(fall);

  anims.push(bg.animate([{opacity:1},{opacity:0}],{duration:600,delay:150,easing:'ease',fill:'forwards'}));
  const rev=[{opacity:0,filter:'blur(12px)',transform:'translateY(10px)'},{opacity:1,filter:'blur(0)',transform:'translateY(0)'}];
  [em,g].forEach((el,i)=>el&&anims.push(el.animate(rev,{duration:650,delay:300+i*90,easing:'cubic-bezier(.22,1,.36,1)',fill:'forwards'})));

  setTimeout(()=>{
    const push=(el,dx)=>el&&anims.push(el.animate(
      [{transform:'translateX(0)'},{transform:`translateX(${dx}px) rotate(${dx/10}deg)`,offset:.3},{transform:'translateX(0)'}],
      {duration:620,easing:'cubic-bezier(.34,1.56,.64,1)'}));
    push(em,-8);push(g,8);
    revealHome();
  },D*.62);

  fall.onfinish=finish;
})();

/* ===== Lightbox Foto + Sinkronisasi Tombol Back HP ===== */
const lb=document.createElement('div');
lb.id='photoLightbox';
lb.setAttribute('role','dialog');
lb.setAttribute('aria-modal','true');
lb.style.cssText='position:fixed;inset:0;background:rgba(0,0,0,.88);display:none;align-items:center;justify-content:center;z-index:9999;cursor:zoom-out;padding:24px;overflow:auto;touch-action:manipulation';
lb.innerHTML='<img alt="" style="max-width:92vw;max-height:90vh;border-radius:16px;object-fit:contain;pointer-events:none">';

let lbPushed = false;
let lbClosingFromPop = false;

function isLightboxOpen(){
  return lb.style.display === 'flex';
}

function hideLightboxDom(){
  lb.style.display = 'none';
  lb.firstChild.removeAttribute('src');
  lbPushed = false;
}

function openLightbox(src){
  if(!src) return;
  lb.firstChild.src = src;
  lb.style.display = 'flex';
  lbPushed = false;
  try{
    const marker = '#lb';
    const baseUrl = location.href.split('#')[0] + (location.hash || '') + marker;
    history.pushState({ ...(history.state || {}), _lb: 1 }, '', baseUrl);
    lbPushed = true;
  }catch(e){
    lbPushed = false;
  }
}

function closeLightbox(fromPopstate = false){
  if(!isLightboxOpen()) return;
  const hadPush = lbPushed;
  hideLightboxDom();
  if(!fromPopstate && hadPush){
    lbClosingFromPop = true;
    try{
      history.back();
    }catch(e){
      lbClosingFromPop = false;
    }
    setTimeout(() => { lbClosingFromPop = false; }, 250);
  }
}

lb.addEventListener('click', e => {
  e.preventDefault();
  e.stopPropagation();
  closeLightbox(false);
});
document.body.append(lb);

/* Tangkap tombol Back HP/browser di fase paling awal saat lightbox sedang terbuka */
addEventListener('popstate', e => {
  if(lbClosingFromPop){
    lbClosingFromPop = false;
    e.stopImmediatePropagation();
    return;
  }
  if(isLightboxOpen()){
    hideLightboxDom();
    e.stopImmediatePropagation();
  }
}, true);

function buildGal(){
  $$('#about .row').forEach(r=>{
    if(r.querySelector('.gal'))return;
    const ph=(r.dataset.photos||'').split(',').filter(Boolean);
    if(!ph.length)return;
    const g=document.createElement('div');g.className='gal';
    ph.forEach(s=>{const f=document.createElement('figure');f.className='frame';const im=new Image();im.src=s;im.alt='Documentation photo';f.appendChild(im);g.appendChild(f)});
    g.addEventListener('click',e=>{
      const img = e.target && e.target.closest ? e.target.closest('img') : (e.target && e.target.tagName === 'IMG' ? e.target : null);
      if(img){
        e.preventDefault();
        e.stopPropagation();
        openLightbox(img.currentSrc || img.src);
      }
    });
    r.querySelector('div')?.append(g);
  });
}

/* ===== Glass Bento Project Detail Popup Modal ===== */
const VIDEO_RE = /\.(mp4|webm|ogg)$/i;
const PD_TEXT = {
  en: {
    openProject: 'Open project',
    back: 'Back',
    tools: 'tools:',
    projectLink: 'Project Link',
    mediaUnit: 'media',
    emptyGallery: 'No gallery preview yet'
  },
  id: {
    openProject: 'Buka project',
    back: 'Kembali',
    tools: 'tools:',
    projectLink: 'Link Project',
    mediaUnit: 'media',
    emptyGallery: 'Belum ada media galeri'
  }
};

let activeProjectIdx = null;
let pdSwapTimer = 0;

function triggerPdSwap(){
  const modal = $('#projectModal');
  if(!modal) return;
  modal.classList.remove('is-swapping');
  void modal.offsetWidth;
  modal.classList.add('is-swapping');
  clearTimeout(pdSwapTimer);
  pdSwapTimer = setTimeout(() => modal.classList.remove('is-swapping'), 420);
}

function getCurrentLocale(){
  return document.documentElement.lang === 'id' ? 'id' : 'en';
}

function getToolsLabel(loc, T){
  const i18nEl = $('#i18n-data');
  if(i18nEl){
    try{
      const dict = JSON.parse(i18nEl.textContent);
      const fromUi = dict?.[loc]?.ui?.tools_label;
      if(typeof fromUi === 'string' && fromUi.trim()) return fromUi.trim();
    }catch(e){}
  }
  return T?.tools || 'tools:';
}

function getProjectsList(){
  const loc = getCurrentLocale();
  const i18nEl = $('#i18n-data');
  if(i18nEl){
    try{
      const dict = JSON.parse(i18nEl.textContent);
      if(dict?.[loc]?.projects?.length) return dict[loc].projects;
      if(dict?.en?.projects?.length) return dict.en.projects;
      if(dict?.id?.projects?.length) return dict.id.projects;
    }catch(e){}
  }
  const pEl = $('#projects-data');
  if(pEl){
    try{ return JSON.parse(pEl.textContent) || []; }catch(e){}
  }
  return [];
}

function localizeField(val, loc){
  if(val && typeof val === 'object'){
    return val[loc] ?? val.en ?? val.id ?? '';
  }
  return val ?? '';
}

function getToolsList(){
  const loc = getCurrentLocale();
  const i18nEl = $('#i18n-data');
  if(i18nEl){
    try{
      const dict = JSON.parse(i18nEl.textContent);
      const rawTools = dict?.[loc]?.tools || dict?.en?.tools || dict?.id?.tools;
      if(Array.isArray(rawTools) && rawTools.length){
        return rawTools.map(item => ({
          name: localizeField(item.name, loc),
          desc: localizeField(item.desc, loc),
          image: item.image || ''
        }));
      }
    }catch(e){}
  }
  const board = $('#toolsBoard');
  if(board && board.dataset.fallbackTools){
    try{
      const parsed = JSON.parse(board.dataset.fallbackTools);
      if(Array.isArray(parsed)){
        return parsed.map(item => ({
          name: localizeField(item.name, loc),
          desc: localizeField(item.desc, loc),
          image: item.image || ''
        }));
      }
    }catch(e){}
  }
  return [];
}

function resolveAssetUrl(path){
  if(!path) return '';
  path = String(path).trim();
  if(/^([a-z][a-z0-9+.-]*:|\/\/|#)/i.test(path)) return path;
  try{
    return new URL(path.replace(/^\/+/, ''), document.baseURI).href;
  }catch(e){
    return path;
  }
}

buildGal();

/* ===== Grid kotak-kotak kecil halaman Tools ===== */
const TOOL_TINTS = [
  'rgba(109, 63, 214, .16)',
  'rgba(232, 85, 154, .16)',
  'rgba(245, 198, 72, .18)',
  'rgba(78, 168, 222, .17)',
  'rgba(128, 185, 24, .17)',
];

function renderToolsBoard(){
  const stage = $('#toolsStage');
  const board = $('#toolsBoard');
  if(!board) return;

  const isMobile = window.innerWidth <= 560;
  const isTablet = window.innerWidth <= 900;
  const boxSize = isMobile ? 48 : (isTablet ? 58 : 68);
  const gapSize = isMobile ? 6 : (isTablet ? 8 : 10);
  const iconSize = isMobile ? 22 : (isTablet ? 26 : 30);

  if(stage){
    stage.style.cssText = 'min-height:100vh;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:32px 16px 96px;box-sizing:border-box';
  }

  const list = getToolsList();
  const cols = isMobile ? 5 : (isTablet ? 7 : 9);
  const rows = isMobile ? 7 : 5;
  const totalSlots = cols * rows;

  const positions = new Set();
  const count = list.length;
  for(let i = 0; i < count; i++){
    const rowOffset = (i % 2 === 0 ? 1 : rows - 2);
    const colSpan = Math.max(1, cols - 2);
    const c = 1 + Math.floor(((i + 0.5) * colSpan) / Math.max(1, count));
    const r = Math.min(rows - 1, Math.max(0, rowOffset + ((i * 2) % 2)));
    let idx = r * cols + c;
    while(positions.has(idx) && positions.size < totalSlots){
      idx = (idx + 1) % totalSlots;
    }
    positions.add(idx);
  }

  const slotToTool = new Map();
  const orderedPos = [...positions].sort((a, b) => a - b);
  list.forEach((tool, i) => {
    if(orderedPos[i] !== undefined) slotToTool.set(orderedPos[i], tool);
  });

  board.style.cssText = `display:grid;grid-template-columns:repeat(${cols},${boxSize}px);gap:${gapSize}px;justify-content:center;align-content:center;padding:8px`;
  board.innerHTML = '';

  for(let slotIdx = 0; slotIdx < totalSlots; slotIdx++){
    const r = Math.floor(slotIdx / cols);
    const c = slotIdx % cols;
    const edgeDist = Math.abs(c - (cols - 1) / 2) / ((cols - 1) / 2) + Math.abs(r - (rows - 1) / 2) / ((rows - 1) / 2);

    const cell = document.createElement('div');
    cell.className = 'tbox';
    const baseOpacity = edgeDist > 1.35 ? '0.42' : '1';
    cell.style.cssText = `width:${boxSize}px;height:${boxSize}px;border-radius:${isMobile ? 12 : 16}px;background:color-mix(in srgb,var(--card) 72%,var(--pill));border:1px solid var(--line);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:6px;overflow:hidden;box-sizing:border-box;opacity:${baseOpacity}`;

    const tool = slotToTool.get(slotIdx);
    if(tool){
      const tint = TOOL_TINTS[slotIdx % TOOL_TINTS.length];
      cell.classList.add('has-tool');
      cell.style.setProperty('--tbox-tint', tint);
      cell.style.opacity = '1';
      cell.style.background = `color-mix(in srgb,${tint} 75%,var(--card))`;
      cell.style.borderColor = 'color-mix(in srgb,var(--link) 24%,var(--line))';
      cell.style.boxShadow = '0 6px 16px rgba(42,20,80,.08)';
      cell.tabIndex = 0;
      cell.setAttribute('title', tool.desc ? `${tool.name} — ${tool.desc}` : tool.name);

      if(tool.image){
        const im = document.createElement('img');
        im.src = resolveAssetUrl(tool.image);
        im.alt = tool.name || '';
        im.loading = 'eager';
        im.style.cssText = `width:${iconSize}px;height:${iconSize}px;max-width:${iconSize}px;max-height:${iconSize}px;border-radius:8px;object-fit:contain;display:block;flex:none`;
        cell.appendChild(im);
      } else {
        const mono = document.createElement('span');
        mono.className = 'tbox-mono';
        mono.textContent = (tool.name || '?').slice(0, 2);
        mono.style.cssText = `width:${iconSize}px;height:${iconSize}px;border-radius:8px;background:var(--badge1);color:var(--link);display:grid;place-items:center;font:700 10px/1 var(--sans);flex:none`;
        cell.appendChild(mono);
      }

      const cap = document.createElement('span');
      cap.className = 'tbox-name';
      cap.textContent = tool.name || '';
      cap.style.cssText = `font-size:${isMobile ? 8 : 9.5}px;font-weight:600;line-height:1.1;color:var(--fg);max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap`;
      cell.appendChild(cap);
    }

    board.appendChild(cell);
  }
}

function setProjectsFilter(filterKey){
  const masonry = $('#masonry');
  const toolsStage = $('#toolsStage');
  const isTools = filterKey === 'tool';

  $$('#filters button[data-f]').forEach(btn => {
    btn.classList.toggle('on', btn.dataset.f === filterKey);
  });

  if(masonry){
    masonry.hidden = isTools;
    masonry.style.display = isTools ? 'none' : '';
  }
  if(toolsStage){
    toolsStage.hidden = !isTools;
    toolsStage.style.display = isTools ? 'flex' : 'none';
  }

  if(isTools){
    renderToolsBoard();
    if($('#projects')) $('#projects').scrollTop = 0;
  } else {
    $$('.pc').forEach(p => {
      if(p.dataset.hidden === '1'){ p.hidden = true; return; }
      if(filterKey === 'all') p.hidden = (p.dataset.c === 'tool');
      else p.hidden = (p.dataset.c !== filterKey);
    });
    layoutMasonry();
  }
}

function collectGalleryTiles(p, T){
  const tiles = [];
  if(Array.isArray(p.screens) && p.screens.length){
    p.screens.forEach((sc, i) => {
      const src = sc.image ? resolveAssetUrl(sc.image) : '';
      tiles.push({
        label: sc.caption || `${p.title || 'Project'} ${i + 1}`,
        src
      });
    });
  } else if(p.image){
    tiles.push({
      label: p.title || T.mediaUnit,
      src: resolveAssetUrl(p.image)
    });
  }

  if(!tiles.length){
    const fallbackLabels = ['Preview', 'Overview', 'Layout', 'Details'];
    fallbackLabels.forEach(lbl => tiles.push({ label: `${p.title || 'Project'} · ${lbl}`, src: '' }));
  }
  return tiles;
}

/* Susunan kolom puzzle agar foto dan video saling melengkapi tanpa ruang bolong */
function getPuzzleColSpans(items, cols){
  const pattern = cols === 2 ? [2, 1, 1, 2, 1, 1] : [2, 1, 1, 2, 2, 1, 1, 2];
  return items.map((it, i) => {
    const isVid = it && it.src && VIDEO_RE.test(it.src);
    if(isVid) return cols >= 2 ? 2 : 1;
    return Math.min(cols, pattern[i % pattern.length]);
  });
}

function packPuzzleRows(bento){
  if(!bento) return;
  const gap = window.innerWidth <= 960 ? 8 : 10;
  bento.style.gridAutoRows = '1px';
  bento.style.rowGap = '0px';
  bento.style.alignItems = 'start';

  [...bento.children].forEach(tile => {
    const h = tile.getBoundingClientRect().height || tile.offsetHeight || 110;
    tile.style.gridRowEnd = 'span ' + Math.max(1, Math.ceil(h + gap));
  });
}

function applyNativeVideoDimensions(tile, vid, bento, preferredCols){
  const vw = vid.videoWidth;
  const vh = vid.videoHeight;
  if(!vw || !vh || !bento) return;

  const cols = window.innerWidth <= 960 ? 2 : 3;
  const gap = window.innerWidth <= 960 ? 8 : 10;
  const bentoWidth = bento.clientWidth || 600;
  const colWidth = (bentoWidth - gap * (cols - 1)) / cols;

  const isPortrait = vh > vw;
  const spanCols = isPortrait ? 1 : Math.min(preferredCols || 2, cols);
  const tileWidth = colWidth * spanCols + gap * (spanCols - 1);
  const nativeHeight = Math.max(80, Math.round(tileWidth * (vh / vw)));

  tile.style.gridColumn = 'span ' + spanCols;
  tile.style.height = nativeHeight + 'px';
  tile.style.aspectRatio = 'auto';

  vid.style.width = '100%';
  vid.style.height = '100%';
  vid.style.aspectRatio = 'auto';
  vid.style.objectFit = 'contain';

  packPuzzleRows(bento);
}

function renderBentoGrid(items, T){
  const bento = $('#pdBento');
  const countEl = $('#pdCount');
  if(!bento) return;

  bento.innerHTML = '';
  const cols = window.innerWidth <= 960 ? 2 : 3;
  const gap = window.innerWidth <= 960 ? 8 : 10;
  bento.style.gridTemplateColumns = `repeat(${cols},minmax(0,1fr))`;
  bento.style.columnGap = gap + 'px';

  const colSpans = getPuzzleColSpans(items, cols);

  items.forEach((it, idx) => {
    const c = colSpans[idx] || 1;
    const tile = document.createElement('div');
    tile.className = 'pd-tile';
    tile.style.gridColumn = 'span ' + c;

    const src = it.src || '';
    const isVid = src && VIDEO_RE.test(src);

    if(src && isVid){
      const vid = document.createElement('video');
      vid.src = src;
      vid.loop = true;
      vid.muted = true;
      vid.defaultMuted = true;
      vid.playsInline = true;
      vid.setAttribute('playsinline', '');
      vid.setAttribute('webkit-playsinline', '');
      vid.autoplay = true;
      vid.preload = 'auto';
      tile.style.height = (c === 2 ? 190 : 140) + 'px';
      vid.style.cssText = 'width:100%;height:100%;object-fit:contain;border-radius:inherit;display:block;background:#160F22';
      vid.addEventListener('loadedmetadata', () => {
        applyNativeVideoDimensions(tile, vid, bento, c);
      });
      vid.addEventListener('error', () => {
        if(!tile.querySelector('.pd-vid-err')){
          const note = document.createElement('span');
          note.className = 'pd-vid-err';
          note.style.cssText = 'position:relative;z-index:2;font-size:11px;padding:6px 10px;color:var(--pd-muted);text-align:center';
          note.textContent = it.label || src;
          tile.appendChild(note);
        }
        packPuzzleRows(bento);
      });
      tile.appendChild(vid);
      vid.load();
      if(vid.readyState >= 1) applyNativeVideoDimensions(tile, vid, bento, c);
      const playPromise = vid.play();
      if(playPromise && playPromise.catch) playPromise.catch(() => {});
    } else if(src){
      const im = document.createElement('img');
      im.src = src;
      im.alt = it.label || '';
      im.loading = 'lazy';
      tile.style.height = (c === 2 ? 168 : 132) + 'px';
      im.style.width = '100%';
      im.addEventListener('load', () => packPuzzleRows(bento));
      im.addEventListener('click', ev => {
        ev.preventDefault();
        ev.stopPropagation();
        openLightbox(im.currentSrc || src);
      });
      tile.appendChild(im);
    } else {
      tile.style.height = '132px';
    }

    bento.appendChild(tile);
  });

  requestAnimationFrame(() => packPuzzleRows(bento));

  if(countEl){
    countEl.textContent = `${items.length} ${T.mediaUnit}`;
  }
}

function renderTitleWithAccent(el, text){
  if(!el) return;
  const raw = String(text || '');
  const parts = raw.split('*');
  el.innerHTML = '';
  if(parts.length >= 2){
    el.appendChild(document.createTextNode(parts[0].trim()));
    const star = document.createElement('span');
    star.className = 'pd-t-star';
    star.textContent = '*';
    el.appendChild(star);
    const sub = document.createElement('span');
    sub.className = 'pd-t-sub';
    sub.textContent = parts.slice(1).join('*').trim();
    el.appendChild(sub);
  } else {
    el.textContent = raw;
  }
}

/* Ringkasan project rata tengah (pengganti tabel):
   [logo] TEMPAT
   Peran
   Tanggal
   tools: [tag]
   Tombol link (pink) */
function buildProjectMeta(p, loc, T, links){
  const meta = document.createElement('div');
  meta.className = 'pd-meta';

  if(p.client || p.logo){
    const place = document.createElement('div');
    place.className = 'pd-meta-place';

    if(p.logo){
      const logo = document.createElement('img');
      logo.className = 'pd-meta-logo' + (p.logo_dark ? ' logo-light' : '');
      logo.src = resolveAssetUrl(p.logo);
      logo.alt = '';
      place.appendChild(logo);

      if(p.logo_dark){
        const logoDark = document.createElement('img');
        logoDark.className = 'pd-meta-logo logo-dark';
        logoDark.src = resolveAssetUrl(p.logo_dark);
        logoDark.alt = '';
        place.appendChild(logoDark);
      }
    }

    if(p.client){
      const name = document.createElement('span');
      name.className = 'pd-meta-name';
      name.textContent = p.client;
      place.appendChild(name);
    }
    meta.appendChild(place);
  }

  if(p.role){
    const role = document.createElement('p');
    role.className = 'pd-meta-role';
    role.textContent = p.role;
    meta.appendChild(role);
  }

  const timeText = p.time || p.year || '';
  if(timeText){
    const date = document.createElement('p');
    date.className = 'pd-meta-date';
    date.textContent = timeText;
    meta.appendChild(date);
  }

  if(Array.isArray(p.tools) && p.tools.length){
    const toolsRow = document.createElement('div');
    toolsRow.className = 'pd-meta-tools-row';

    const label = document.createElement('span');
    label.className = 'pd-meta-tools-label';
    label.textContent = getToolsLabel(loc, T);
    toolsRow.appendChild(label);

    const tools = document.createElement('ul');
    tools.className = 'pd-meta-tools';
    p.tools.forEach(name => {
      const li = document.createElement('li');
      li.className = 'pd-meta-tool';
      li.textContent = name;
      tools.appendChild(li);
    });
    toolsRow.appendChild(tools);
    meta.appendChild(toolsRow);
  }

  if(links.length){
    const linkBox = document.createElement('div');
    linkBox.className = 'pd-meta-links';
    links.forEach(lk => {
      const a = document.createElement('a');
      a.className = 'pd-meta-btn';
      a.href = resolveAssetUrl(lk.url);
      a.target = '_blank';
      a.rel = 'noopener';
      a.textContent = lk.label || T.projectLink;
      linkBox.appendChild(a);
    });
    meta.appendChild(linkBox);
  }

  return meta;
}

function renderProjectPopup(idx, animateSwap = false){
  const list = getProjectsList();
  if(!list.length) return;
  const n = list.length;
  const safeIdx = (((Number(idx) || 0) % n) + n) % n;
  activeProjectIdx = safeIdx;

  const p = list[safeIdx];
  const loc = getCurrentLocale();
  const T = PD_TEXT[loc] || PD_TEXT.en;

  renderTitleWithAccent($('#pdTitle'), p.title || '');
  $('#pdBackLabel') && ($('#pdBackLabel').textContent = T.back);

  const links = Array.isArray(p.links) ? p.links.filter(lk => lk && lk.url && lk.url !== '#') : [];
  const figmaRaw = p.figma_url || (p.url && /figma\.com/i.test(p.url) ? p.url : '');
  const primaryUrl = figmaRaw && figmaRaw !== '#' ? resolveAssetUrl(figmaRaw) : '';

  const openBtn = $('#pdOpenLink');
  if(openBtn){
    openBtn.textContent = T.openProject;
    if(primaryUrl){
      openBtn.href = primaryUrl;
      openBtn.removeAttribute('aria-disabled');
      openBtn.style.opacity = '';
      openBtn.style.pointerEvents = '';
    } else {
      openBtn.href = '#';
      openBtn.setAttribute('aria-disabled', 'true');
      openBtn.style.opacity = '.45';
      openBtn.style.pointerEvents = 'none';
    }
  }

  const bottom = $('#pdBottom');
  if(bottom){
    bottom.innerHTML = '';

    if(p.sub){
      const desc = document.createElement('p');
      desc.className = 'pd-desc';
      desc.textContent = p.sub;
      bottom.appendChild(desc);
    }

    const meta = buildProjectMeta(p, loc, T, links);
    if(meta.children.length) bottom.appendChild(meta);
  }

  const prevProj = $('#pdProjPrev');
  const nextProj = $('#pdProjNext');
  if(prevProj) prevProj.disabled = n <= 1;
  if(nextProj) nextProj.disabled = n <= 1;

  const tiles = collectGalleryTiles(p, T);
  renderBentoGrid(tiles, T);

  /* Saat pindah proyek, scroll detail kembali ke atas (navbar tetap fixed) */
  const stage = $('.pd-stage');
  if(stage) stage.scrollTop = 0;
  const gScroll = $('.pd-scroll');
  if(gScroll) gScroll.scrollTop = 0;

  if(animateSwap && $('#projectModal')?.classList.contains('open')){
    triggerPdSwap();
  }
}

function openProjectModal(idx, skipCommit){
  const modal = $('#projectModal');
  if(!modal) return;
  modal.classList.remove('is-swapping');
  renderProjectPopup(Number(idx) || 0, false);
  modal.classList.add('open');
  modal.setAttribute('aria-hidden', 'false');
  requestAnimationFrame(() => packPuzzleRows($('#pdBento')));
  $$('#pdBento video').forEach(v => {
    try{ v.muted = true; v.currentTime = 0; const p = v.play(); if(p && p.catch) p.catch(() => {}); }catch(e){}
  });
  syncHomeLock();
  if(!skipCommit) commitState();
}

function closeProjectModal(skipCommit){
  const modal = $('#projectModal');
  if(!modal) return;
  hideLightboxDom();
  modal.classList.remove('open', 'is-swapping');
  modal.setAttribute('aria-hidden', 'true');
  activeProjectIdx = null;
  $$('#pdBento video').forEach(v => { try{ v.pause(); v.currentTime = 0; }catch(e){} });
  syncHomeLock();
  if(!skipCommit) commitState(true);
}

/* Back dari detail: kembali ke daftar proyek (sama seperti tombol back HP) */
function backFromProject(){
  if(isLightboxOpen()){ closeLightbox(false); return; }
  if(history.state && history.state.pd && location.hash.startsWith('#project-')) history.back();
  else closeProjectModal();
}

$('#pdClose')?.addEventListener('click', e => {
  e.stopPropagation();
  backFromProject();
});
$('#projectModal')?.addEventListener('click', e => {
  if(e.target === $('#projectModal') || e.target === $('.pd-stage')) backFromProject();
});
$('#pdProjPrev')?.addEventListener('click', e => {
  e.stopPropagation();
  if(activeProjectIdx !== null){ renderProjectPopup(activeProjectIdx - 1, true); commitState(true); }
});
$('#pdProjNext')?.addEventListener('click', e => {
  e.stopPropagation();
  if(activeProjectIdx !== null){ renderProjectPopup(activeProjectIdx + 1, true); commitState(true); }
});

addEventListener('resize', () => {
  if($('#toolsStage') && !$('#toolsStage').hidden){
    renderToolsBoard();
  }
  if(activeProjectIdx !== null && $('#projectModal')?.classList.contains('open')){
    renderProjectPopup(activeProjectIdx, false);
  }
});

document.addEventListener('keydown', e => {
  const modalOpen = $('#projectModal')?.classList.contains('open');
  if(e.key === 'Escape'){
    if(isLightboxOpen()){ closeLightbox(false); return; }
    if(modalOpen){ backFromProject(); return; }
    $$('.ov').forEach(o => o.classList.remove('open'));
    toggle(false);
    syncHomeLock();
    commitState();
    return;
  }
  if(modalOpen && !isLightboxOpen() && activeProjectIdx !== null){
    if(e.key === 'ArrowLeft'){ e.preventDefault(); renderProjectPopup(activeProjectIdx - 1, true); commitState(true); }
    if(e.key === 'ArrowRight'){ e.preventDefault(); renderProjectPopup(activeProjectIdx + 1, true); commitState(true); }
  }
});

function openFront(){
  toggle(false);$('#projects')?.classList.add('open');
  setProjectsFilter('all');
  syncHomeLock();
  queueMasonry();
  commitState();
}

document.addEventListener('click',e=>{
  if(isLightboxOpen()) return;
  const el = e.target && e.target.nodeType === 1 ? e.target : (e.target && e.target.parentElement);
  if(!el || !el.closest)return;
  const po=el.closest('[data-open-project]');
  if(po){e.preventDefault();e.stopPropagation();openProjectModal(po.dataset.openProject);return}
  const g=el.closest('[data-go]');
  if(g){toggle(false);$('#'+g.dataset.go)?.classList.add('open');setProjectsFilter('all');syncHomeLock();queueMasonry();commitState();return}
  const c=el.closest('[data-close]');
  if(c){hideLightboxDom();c.closest('.ov')?.classList.remove('open');syncHomeLock();commitState();return}
  const fb=el.closest('#filters button[data-f]');
  if(fb){
    e.preventDefault();
    setProjectsFilter(fb.dataset.f);
    return;
  }
  if(el.closest('.front,.ph')){openFront();return}
},true);

document.addEventListener('keydown',e=>{
  const t=e.target;
  if(t&&t.matches&&t.matches('.front,.pc[data-open-project]')&&(e.key==='Enter'||e.key===' ')){
    e.preventDefault();
    if(t.matches('.front'))openFront();
    else openProjectModal(t.dataset.openProject);
  }
});

document.addEventListener('click',e=>{
  const el = e.target && e.target.nodeType === 1 ? e.target : (e.target && e.target.parentElement);
  if(el && el.closest && el.closest('[data-ph]'))e.preventDefault();
});

(()=>{
  const raw=$('#i18n-data');
  if(!raw)return;
  let dict={};
  try{dict=JSON.parse(raw.textContent)}catch(e){return}

  const resolve=(obj,path)=>path.split('.').reduce((acc,k)=>acc&&acc[k]!==undefined?acc[k]:null,obj);

  function applyLang(loc,syncServer=false){
    const d=dict[loc];
    if(!d)return;

    $$('[data-i18n]').forEach(el=>{
      const val=resolve(d,el.dataset.i18n);
      if(val!==null)el.textContent=val;
    });
    $$('[data-i18n-html]').forEach(el=>{
      const val=resolve(d,el.dataset.i18nHtml);
      if(val!==null)el.innerHTML=val;
    });
    $$('[data-i18n-aria]').forEach(el=>{
      const val=resolve(d,el.dataset.i18nAria);
      if(val!==null)el.setAttribute('aria-label',val);
    });

    document.documentElement.lang=loc;
    if(d.profile&&d.profile.title)document.title=d.profile.title;
    const meta=$('meta[name=description]');
    if(meta&&d.profile&&d.profile.intro)meta.content=d.profile.intro;

    $$('#lang a').forEach(a=>a.classList.toggle('on',a.getAttribute('hreflang')===loc));
    if($('#vContact')&&!$('#vContact').hidden&&$('#mtitle'))$('#mtitle').textContent=$('#toContact')?.textContent.trim()||'';
    if($('#toolsStage') && !$('#toolsStage').hidden)renderToolsBoard();
    if(activeProjectIdx!==null)renderProjectPopup(activeProjectIdx, false);

    try{localStorage.setItem('locale',loc)}catch(e){}

    queueMasonry();

    if(syncServer){
      const link=$(`#lang a[hreflang="${loc}"]`);
      if(link)fetch(link.href,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},credentials:'same-origin'}).catch(()=>{});
    }
  }

  let saved=null;
  try{saved=localStorage.getItem('locale')}catch(e){}
  if(saved&&dict[saved]&&saved!==document.documentElement.lang){
    applyLang(saved,true);
  }

  $$('#lang a').forEach(a=>a.addEventListener('click',e=>{
    if(e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;
    e.preventDefault();
    e.stopPropagation();
    const loc=a.getAttribute('hreflang');
    if(loc&&loc!==document.documentElement.lang){
      applyLang(loc,true);
    }
  }));
})();

/* ===== Ingat posisi terakhir (refresh tetap di halaman yang sama) ===== */
function currentHash(){
  if($('#projectModal')?.classList.contains('open') && activeProjectIdx !== null)
    return '#project-' + activeProjectIdx;
  if($('#about')?.classList.contains('open')) return '#about';
  if($('#projects')?.classList.contains('open')) return '#projects';
  return '';
}

function commitState(replace){
  const h = currentHash();
  if(h === location.hash || (h === '' && !location.hash)) return;
  const st = h.startsWith('#project-') ? { pd: 1 } : null;
  try{
    const url = location.pathname + location.search + h;
    if(replace) history.replaceState(st, '', url);
    else history.pushState(st, '', url);
  }catch(e){}
}

function applyHash(){
  const cleanHash = location.hash.replace(/#lb$/, '');
  const m = cleanHash.match(/^#project-(\d+)$/);
  const want = (m || cleanHash === '#projects') ? 'projects' : (cleanHash === '#about' ? 'about' : '');
  $$('.ov').forEach(o => o.classList.toggle('open', o.id === want));
  if(want === 'projects') setProjectsFilter('all');
  if(m) openProjectModal(Number(m[1]), true);
  else closeProjectModal(true);
  toggle(false);
  syncHomeLock();
}

function scrollEl(){
  const h = currentHash();
  if(h === '#about') return $('#about');
  if(h === '#projects') return $('#projects');
  return null;
}
const scrollKey = () => 'scroll:' + currentHash();

(function restoreState(){
  const root = document.documentElement;
  const hasState = /^#(projects|about|project-\d+)(#lb)?$/.test(location.hash);

  if(hasState){
    applyHash();
    commitState(true);
    layoutMasonry();
    const el = scrollEl();
    let y = 0;
    try{ y = Number(sessionStorage.getItem(scrollKey())) || 0; }catch(e){}
    if(el && y) requestAnimationFrame(() => { el.scrollTop = y; });
  }

  requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('no-anim')));

  addEventListener('popstate', applyHash);
  addEventListener('hashchange', () => {
    if(isLightboxOpen() && location.hash.endsWith('#lb')) return;
    applyHash();
  });

  let timer;
  ['projects','about'].forEach(id => {
    $('#' + id)?.addEventListener('scroll', () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        const el = scrollEl();
        if(el && el.id === id){
          try{ sessionStorage.setItem(scrollKey(), String(el.scrollTop)); }catch(e){}
        }
      }, 150);
    }, { passive: true });
  });
})();

/* ===== Video thumbnail project ===== */
(function(){
  const proj = $('#projects'), modal = $('#projectModal');
  if(!proj) return;
  let last = null;

  function check(){
    const show = proj.classList.contains('open') && !(modal && modal.classList.contains('open'));
    if(show === last) return;
    last = show;
    $$('#masonry video.pc-vid').forEach(v => {
      try{ v.currentTime = 0; }catch(e){}
      if(show){
        const p = v.play();
        if(p && p.catch) p.catch(() => {});
      } else {
        v.pause();
      }
    });
  }

  const mo = new MutationObserver(check);
  mo.observe(proj, { attributes: true, attributeFilter: ['class'] });
  if(modal) mo.observe(modal, { attributes: true, attributeFilter: ['class'] });
  check();
})();