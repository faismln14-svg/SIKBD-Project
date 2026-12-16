
(()=>{
const calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
// jaringan node data: titik bergerak dan tersambung, mengikuti kursor
document.querySelectorAll('canvas.net').forEach(c=>{
 const x=c.getContext('2d'); let w,h,pts=[],m={x:-999,y:-999};
 const size=()=>{w=c.width=c.offsetWidth;h=c.height=c.offsetHeight;pts=Array.from({length:Math.min(90,w*h/9000|0)},()=>({x:Math.random()*w,y:Math.random()*h,a:Math.random()-.5,b:Math.random()-.5}))};
 const draw=()=>{x.clearRect(0,0,w,h);pts.forEach((p,i)=>{if(!calm){p.x=(p.x+p.a*.6+w)%w;p.y=(p.y+p.b*.6+h)%h}
  x.fillStyle='#ff8a98';x.beginPath();x.arc(p.x,p.y,2,0,7);x.fill();
  [...pts.slice(i+1),m].forEach(q=>{const d=Math.hypot(p.x-q.x,p.y-q.y);if(d<110){x.strokeStyle=`rgba(150,185,255,${1-d/110})`;x.beginPath();x.moveTo(p.x,p.y);x.lineTo(q.x,q.y);x.stroke()}})});
  if(!calm)requestAnimationFrame(draw)};
 c.parentElement.addEventListener('mousemove',e=>{const r=c.getBoundingClientRect();m={x:e.clientX-r.left,y:e.clientY-r.top}});
 addEventListener('resize',size);size();draw();
});
// angka menghitung naik
if(!calm)document.querySelectorAll('.stat-number').forEach(el=>{const t=el.textContent.trim();if(!/^\d+$/.test(t))return;let s;const step=now=>{s??=now;const k=Math.min(1,(now-s)/900);el.textContent=Math.round(t*k);if(k<1)requestAnimationFrame(step)};requestAnimationFrame(step)});
const el=(t,c,h='')=>{const n=document.createElement(t);n.className=c;n.innerHTML=h;return n};
// Tabel: pencarian dan pengurutan disimpan agar tetap sama setelah tambah/edit/hapus.
document.querySelectorAll('.data-table').forEach((t,tableIndex)=>{
 const head=t.rows[0];if(!head)return;
 const rows=()=>[...t.tBodies].flatMap(tb=>[...tb.rows]);
 const key='msi-table-sort:'+location.pathname+':'+(t.id||tableIndex);
 const read=()=>{try{return JSON.parse(localStorage.getItem(key)||'null')}catch(_){return null}};
 const sortRows=(col,dir)=>{
  const body=t.tBodies[0];if(!body)return;
  rows().sort((a,b)=>dir*(a.cells[col]?.innerText||'').trim().localeCompare((b.cells[col]?.innerText||'').trim(),'id',{numeric:true,sensitivity:'base'})).forEach(r=>body.append(r));
  [...head.cells].forEach((th,i)=>{th.dataset.d=i===col?String(dir):'';th.removeAttribute('aria-sort');if(i===col){th.setAttribute('aria-sort',dir===1?'ascending':'descending');th.title=dir===1?'Urut naik':'Urut turun';}else th.title='Klik untuk mengurutkan';});
 };
 [...head.cells].forEach((th,c)=>{
  if(/aksi|proses/i.test(th.textContent))return;
  th.classList.add('urut');th.style.cursor='pointer';
  th.onclick=()=>{const old=read();const dir=old&&old.col===c?-old.dir:1;localStorage.setItem(key,JSON.stringify({col:c,dir}));sortRows(c,dir)};
 });
 const saved=read();if(saved&&Number.isInteger(saved.col)&&saved.col>=0&&saved.col<head.cells.length&&saved.dir!==0)sortRows(saved.col,saved.dir);
});
document.querySelectorAll('.status-pill').forEach(s=>s.dataset.s=s.textContent.trim());
// efek riak tombol
addEventListener('pointerdown',e=>{const b=e.target.closest('.btn,.nav-link');if(!b)return;const r=b.getBoundingClientRect(),s=el('span','riak');s.style.left=e.clientX-r.left+'px';s.style.top=e.clientY-r.top+'px';b.append(s);setTimeout(()=>s.remove(),600)});
// konfirmasi hapus
document.querySelectorAll('[data-confirm]').forEach(b=>b.addEventListener('click',e=>{if(b.dataset.ok)return;e.preventDefault();
 const o=el('div','tanya','<div><i class="bi bi-exclamation-triangle"></i><p></p><button class="btn btn-light">Batal</button> <button class="btn btn-danger">Ya, hapus</button></div>');o.querySelector('p').textContent=b.dataset.confirm;document.body.append(o);
 const [no,yes]=o.querySelectorAll('button');no.focus();no.onclick=()=>o.remove();yes.onclick=()=>{b.dataset.ok=1;o.remove();b.form.requestSubmit(b)}}));
// tanda memuat saat menyimpan
document.querySelectorAll('form[method=post]').forEach(f=>f.addEventListener('submit',e=>e.submitter?.classList.add('memuat')));
addEventListener('pageshow',()=>document.querySelectorAll('.memuat').forEach(b=>b.classList.remove('memuat')));
// notifikasi melayang
document.querySelectorAll('.alert-success').forEach(a=>{if(a.closest('.content-card'))return;a.classList.add('toast-ok');setTimeout(()=>a.remove(),4000)});
// lihat password
document.querySelectorAll('input[type=password]').forEach(i=>{const w=el('div','mata');i.before(w);w.append(i);const b=el('button','','<i class="bi bi-eye"></i>');b.type='button';b.title='Lihat password';w.append(b);b.onclick=()=>{i.type=i.type==='password'?'text':'password';b.firstChild.className='bi bi-eye'+(i.type==='text'?'-slash':'')}});
// tema, menu, jam, pintasan, ke atas
document.getElementById('menu')?.addEventListener('click',()=>document.body.classList.toggle('tutup'));
const jam=document.getElementById('jam');if(jam){const tik=()=>jam.textContent=new Date().toLocaleTimeString('id-ID');tik();setInterval(tik,1000)}
addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelector('.tanya')?.remove()});
const up=el('button','keatas','<i class="bi bi-arrow-up"></i>');up.title='Ke atas';document.body.append(up);up.onclick=()=>scrollTo({top:0,behavior:'smooth'});addEventListener('scroll',()=>up.classList.toggle('ada',scrollY>300));
const search=document.getElementById('tableSearch');
if(search){const searchKey='msi-bank-table-search:'+location.pathname;search.value=localStorage.getItem(searchKey)||'';
 const applySearch=()=>{const q=search.value.toLowerCase();document.querySelectorAll('#dataTable tbody tr').forEach(r=>r.style.display=r.innerText.toLowerCase().includes(q)?'':'none')};
 search.addEventListener('input',()=>{localStorage.setItem(searchKey,search.value);applySearch()});applySearch();}
// dialog cetak
const all=document.getElementById('semua'),boxes=[...document.querySelectorAll('[name="bagian[]"]')],go=document.getElementById('unduh');
const sync=()=>{const n=boxes.filter(b=>b.checked).length;go.disabled=!n;go.textContent=n?`Cetak ${n} bagian`:'Pilih minimal satu bagian';all.checked=n===boxes.length};
if(all){all.onchange=()=>{boxes.forEach(b=>b.checked=all.checked);sync()};boxes.forEach(b=>b.onchange=sync);sync()}
})();

// gerak mikro
(()=>{
if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;
const add=(c,p=document.body)=>{const d=document.createElement('div');d.className=c;p.append(d);return d};
add('aurora');add('progres');const glow=add('kursor');
addEventListener('pointermove',e=>{glow.style.transform=`translate(${e.clientX}px,${e.clientY}px)`;
 const c=e.target.closest?.('.content-card,.stat-card');if(!c)return;const r=c.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;
 c.style.setProperty('--x',x+'px');c.style.setProperty('--y',y+'px');
 if(c.classList.contains('kpi'))c.style.transform=`perspective(600px) rotateX(${(.5-y/r.height)*12}deg) rotateY(${(x/r.width-.5)*12}deg) translateY(-4px)`});
document.querySelectorAll('.kpi').forEach(c=>c.addEventListener('pointerleave',()=>c.style.transform=''));
document.querySelectorAll('.content-card,.stat-card,tbody tr,.linimasa li').forEach((n,i)=>n.style.setProperty('--i',Math.min(i,20)));
const h=document.querySelector('.ketik');if(h){const t=h.textContent;let i=0;h.textContent='';const go=()=>{h.textContent=t.slice(0,++i);if(i<t.length)setTimeout(go,35)};go()}
})();
