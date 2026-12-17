<?php // JobPro v2 arayüz (Türkçe, telefon)
// Telefon tarayıcısı eski sayfayı önbellekten göstermesin (deploy sonrası
// listeler/tarihler eski görünüyordu).
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
?>
<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>JobPro Yeni</title><style>
:root{--bg:#0b1220;--card:#16213a;--card2:#1d2c4d;--line:#2b3d63;--txt:#f1f5f9;--mut:#a8bdd8;
--green:#34d399;--red:#fb7185;--amber:#fbbf24;--blue:#3b82f6}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
body{font-family:system-ui,-apple-system,sans-serif;margin:0;background:var(--bg);color:var(--txt);
padding-bottom:104px;font-size:17px;line-height:1.45}
header{padding:16px 18px 10px;font-weight:800;font-size:24px;position:sticky;top:0;z-index:6;
background:rgba(11,18,32,.96);backdrop-filter:blur(8px)}
header small{display:block;font-size:14px;font-weight:500;color:var(--mut)}
nav{position:fixed;left:0;right:0;bottom:0;display:flex;background:#101b31;border-top:1px solid var(--line);z-index:20;
padding:6px 4px calc(6px + env(safe-area-inset-bottom))}
nav button{flex:1;background:transparent;color:var(--mut);border-radius:14px;padding:7px 2px;
font-size:13px;font-weight:600;min-height:60px;line-height:1.3}
nav button .ic{display:block;font-size:22px;line-height:1.15}
nav button.on{background:var(--blue);color:#fff}
button{background:var(--blue);color:#fff;border:0;border-radius:14px;padding:15px;font-size:17px;
font-weight:700;min-height:54px;cursor:pointer;width:100%}
button:active{opacity:.85}
button.ghost{background:#24365c}button.danger{background:#7f1d2d;color:#fecdd3}
.btns{display:flex;gap:8px;margin-top:10px}.btns button{flex:1;min-height:48px;font-size:15px}
.card{background:var(--card);margin:12px;padding:18px;border-radius:20px;border:1px solid var(--line)}
.card h2{margin:0 0 6px;font-size:19px}
input,select{width:100%;padding:15px;margin:6px 0;border-radius:14px;border:1px solid #3d5480;
background:#0d1730;color:#fff;font-size:18px;min-height:56px}
.big{font-size:34px;font-weight:800}.row{display:flex;justify-content:space-between;align-items:center;
gap:12px;padding:11px 0;border-bottom:1px solid var(--line);font-size:17px}
.row:last-child{border-bottom:0}
.mut{color:var(--mut);font-size:15px}.pos{color:var(--green)}.neg{color:var(--red)}.warn{color:var(--amber)}
.editbox{display:none;border-top:1px dashed #3d5480;margin-top:12px;padding-top:10px}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin:8px 0}
.chips button{width:auto;flex:1;min-height:50px;background:#24365c;font-size:16px;padding:10px 6px}
.chips button.on{background:var(--blue)}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:8px}
details{margin:0}
summary{cursor:pointer;list-style:none;padding:14px 2px;font-size:18px;font-weight:700;
display:flex;justify-content:space-between;gap:10px;min-height:54px;align-items:center}
summary::-webkit-details-marker{display:none}
summary .arr{color:var(--mut);font-weight:400}
details.sub{border-top:1px solid var(--line)}
details.sub>summary{font-size:17px;padding-left:8px;position:sticky;top:64px;background:var(--card);z-index:2}
details.main>summary{position:sticky;top:64px;background:var(--card);z-index:3}
.txrow{padding:12px 2px 12px 8px;border-top:1px solid #22345a}
.txrow .top{display:flex;justify-content:space-between;gap:12px;font-size:17px;align-items:flex-start}
.txrow .amt{font-size:19px;font-weight:800;white-space:nowrap}
.txrow .btns button{min-height:44px;padding:8px;font-size:14px}
.tag{display:inline-block;background:#24365c;border-radius:999px;padding:2px 10px;font-size:13px;color:#cbd5e1}
label.flabel{color:var(--mut);font-size:14px}
.row.tap{cursor:pointer;min-height:56px;border-radius:12px;padding-left:8px;padding-right:8px;margin:0 -8px}
.row.tap:active{background:#24365c}
.row.tap .arr{color:#7db3ff;font-weight:800;margin-left:8px}
.taphead{cursor:pointer}.taphead:active{opacity:.75}
.hint{color:#7db3ff;font-size:14px;font-weight:600}
.hero{background:linear-gradient(145deg,#173a6e,#12294f);border-color:#2f5aa3}
.hero .net{font-size:46px;font-weight:900;line-height:1.1;margin:4px 0}
.stats{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:14px}
.stat{background:rgba(11,18,32,.55);border:1px solid var(--line);border-radius:16px;padding:12px 8px;
text-align:center;cursor:pointer;min-height:84px}
.stat:active{background:#24365c}
.stat .lb{font-size:13px;color:var(--mut);font-weight:700}
.stat .vl{font-size:19px;font-weight:800;margin-top:4px;word-break:break-all}
.actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px}
.actions button{min-height:62px;font-size:18px}
.actions .debtb{background:#92600a}
.debtcard{border-color:#92600a;background:#2a2110}
.fab{position:fixed;right:18px;bottom:calc(96px + env(safe-area-inset-bottom));width:66px;height:66px;
border-radius:50%;font-size:36px;line-height:1;z-index:25;box-shadow:0 8px 24px rgba(0,0,0,.55);padding:0}
.sheetwrap{display:none;position:fixed;inset:0;background:rgba(2,6,17,.72);z-index:30}
.sheet{position:absolute;left:0;right:0;bottom:0;background:#16213a;border-radius:24px 24px 0 0;
padding:20px 18px calc(20px + env(safe-area-inset-bottom));border-top:1px solid var(--line)}
.sheet h2{margin:0 0 4px;font-size:22px}
.ex{display:flex;gap:8px;flex-wrap:wrap;margin:8px 0}
.ex button{width:auto;min-height:44px;padding:8px 14px;background:#24365c;font-size:15px;border-radius:999px}
.spin{width:42px;height:42px;border:5px solid #24365c;border-top-color:var(--blue);border-radius:50%;
margin:26px auto;animation:sp .8s linear infinite}
@keyframes sp{to{transform:rotate(360deg)}}
.empty{text-align:center;padding:30px 18px;color:var(--mut)}
.empty .ic{font-size:44px;display:block;margin-bottom:8px}
.itemhead{display:flex;justify-content:space-between;gap:12px;align-items:flex-start}
.itemhead .amt{font-size:22px;font-weight:800;white-space:nowrap;text-align:right}
.itemhead .amt small{display:block;font-size:13px;color:var(--mut);font-weight:600}
.seg{display:flex;gap:8px;margin:12px}
.seg button{flex:1;background:#24365c;min-height:56px}
.seg button.on{background:var(--blue)}
.addbtn{margin:12px;width:calc(100% - 24px)}
.listcard{cursor:pointer}.listcard:active{background:var(--card2)}
.txrow{cursor:pointer}.txrow:active{background:#1d2c4d}
.detailform{border-top:1px dashed #3d5480;margin-top:14px;padding-top:12px}
.backbtn{margin:12px;width:calc(100% - 24px);text-align:left}
</style></head><body>
<header>JobPro<small>Gelir ve gider durumun</small></header>
<div id="login" class="card"><h2>Giriş yap</h2><input id="pw" type="password" placeholder="Şifre">
<button onclick="login()">Giriş</button></div>
<div id="app" style="display:none">
<nav id="mainnav">
<button data-v="home" onclick="show('home')"><span class="ic">🏠</span>Ana</button>
<button data-v="tx" onclick="show('tx')"><span class="ic">🧾</span>Kayıtlar</button>
<button data-v="debts" onclick="show('debts')"><span class="ic">⚠️</span>Borçlar</button>
<button data-v="jobs" onclick="show('jobs')"><span class="ic">🧰</span>İşler</button>
<button data-v="more" onclick="show('people')"><span class="ic">☰</span>Diğer</button></nav>
<button class="fab" onclick="openQuick()" aria-label="Kayıt ekle">+</button>
<div class="sheetwrap" id="sheetwrap" onclick="if(event.target==this)closeQuick()">
<div class="sheet"><h2>Kayıt ekle</h2>
<div class="mut">Tutar ve ne olduğunu yaz. Örneğin:</div>
<div class="ex"><button onclick="setQuick('50 benzin')">50 benzin</button>
<button onclick="setQuick('700 borç Fazlı')">700 borç Fazlı</button>
<button onclick="setQuick('250 TD Visa kart')">250 TD Visa kart</button></div>
<div class="mut">Borç yazarsan Borçlar bölümüne gider. Kart, araba, mortgage ve sigorta kişisel gider olur.</div>
<input id="qs" placeholder="50 benzin veya 700 borç Fazlı" enterkeyhint="done" onkeydown="if(event.key=='Enter')quickSheet()">
<button onclick="quickSheet()">Kaydet</button>
<div class="btns"><button class="ghost" onclick="closeQuick();show('tx');setTimeout(()=>tog('txform'),50)">Ayrıntılı kayıt</button>
<button class="ghost" onclick="closeQuick()">Vazgeç</button></div>
</div></div>
<div id="view"></div></div>
<script>
const $=id=>document.getElementById(id), fmt=n=>'$'+Number(n||0).toLocaleString('en-CA',{minimumFractionDigits:2});
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const roleLabel=r=>({owner:'sahip',customer:'müşteri',musteri:'müşteri',partner:'ortak',worker:'çalışan'}[r]||r);
const rateLabel=p=>(['partner','worker'].includes(p.role)&&Number(p.rate)>0)
 ? ' · '+(p.rate_type=='hourly'?'saatlik ':'günlük ')+fmt(p.rate):'';
const fmtDate=d=>{if(!d)return 'tarih yok';const p=String(d).slice(0,10).split('-');
 return p.length==3?`${p[2]}.${p[1]}.${p[0]}`:String(d)};
const todayStr=()=>new Intl.DateTimeFormat('en-CA',{timeZone:'America/Toronto',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());
const byDateDesc=(rows,key='date')=>[...rows].sort((a,b)=>
 String(b[key]||'').localeCompare(String(a[key]||''))||Number(b.id||0)-Number(a.id||0));
const CATS=[['benzin','Benzin'],['yemek','Yemek'],['malzeme','Malzeme'],['kart','Kart ödemesi'],
 ['borc','Borç'],['araba','Araba'],['ev','Ev'],['telefon','Telefon'],['sigorta','Sigorta'],
 ['banka','Banka ücretleri'],['reklam','Reklam'],['ortak payi','Ortak payı'],['yevmiye','Yevmiye'],
 ['platform','Platform'],['musteri','Müşteri / iş ödemesi'],['diger','Diğer']];
const catLabel=c=>(CATS.find(x=>x[0]==c)||[c,c||'Diğer'])[1];
const catOptions=(sel,auto)=> (auto?`<option value="otomatik" ${!sel||sel=='otomatik'?'selected':''}>Grup: otomatik (açıklamadan)</option>`:'')
 +CATS.map(([k,l])=>`<option value="${k}" ${sel==k?'selected':''}>${l}</option>`).join('');
const MONTHS=['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
const scopeLabel=s=>s=='is'?'İş':s=='kisisel'?'Özel':'Ayrılmamış';
async function api(p,m='GET',b){const [path,qs]=p.replace('/api','').split('?');
 let r;try{r=await fetch('api.php?r='+path+(qs?'&'+qs:''),{method:m,cache:'no-store',headers:{'Content-Type':'application/json'},body:b?JSON.stringify(b):undefined})}
 catch(e){return{error:'Sunucuya ulaşılamadı: '+e.message}}
 const t=await r.text();let j;try{j=JSON.parse(t)}catch(e){return{error:'Sunucu hatası ('+r.status+'): '+t.slice(0,200)}}
 if(r.status==401&&p!='/api/login'){$('login').style.display='block';$('app').style.display='none'} return j}
async function act(r,v){if(r&&r.error){alert(r.error);return}show(v)}
const loading=()=>'<div class="card"><div class="spin"></div><p class="mut" style="text-align:center">Yükleniyor...</p></div>';
const empty=(ic,txt)=>`<div class="card empty"><span class="ic">${ic}</span>${txt}</div>`;
function openQuick(){$('sheetwrap').style.display='block';setTimeout(()=>$('qs').focus(),60)}
function closeQuick(){$('sheetwrap').style.display='none'}
function setQuick(v){$('qs').value=v;$('qs').focus()}
async function quickSheet(){const v=$('qs').value.trim();if(!v)return;
 const r=await api('/api/quick','POST',{text:v});if(r&&r.error){alert(r.error);return}
 $('qs').value='';closeQuick();
 if(curView=='detail'&&curDetail)showDetail(curDetail.type,curDetail.id);else show(curView)}
function tog(id){const e=$(id);e.style.display=e.style.display=='block'?'none':'block'}
async function del(url,label,v){if(!confirm(label+' silinsin mi? Bu işlem geri alınamaz.'))return;act(await api(url,'DELETE'),v)}
let curDetail=null;
const detailData={tx:[],jobs:[],people:[],rec:[],debts:[]};
const detailMeta={
 tx:['Kayıt detayı','tx','Kayıtlara dön','/api/transactions'],
 jobs:['İş detayı','jobs','İşlere dön','/api/jobs'],
 people:['Kişi detayı','people','Kişilere dön','/api/people'],
 rec:['Düzenli ödeme detayı','rec','Düzenli ödemelere dön','/api/recurring'],
 debts:['Borç detayı','debts','Borçlara dön','/api/debts']};
const deleteBtn=call=>`<div class="btns"><button class="danger" onclick="${call}">Sil</button></div>`;
async function actDetail(r,type,id){
 if(r&&r.error){alert(r.error);return}
 detailData[type]=[];
 showDetail(type,id)}
async function showDetail(type,id){
 curView='detail';curDetail={type,id};
 const el=$('view'),meta=detailMeta[type];
 const navV=(type=='people'||type=='rec')?'more':type;
 document.querySelectorAll('#mainnav button').forEach(b=>b.classList.toggle('on',b.dataset.v==navV));
 window.scrollTo(0,0);el.innerHTML=loading();
 let item=(detailData[type]||[]).find(x=>x.id==id);
 if(!item){
  const rows=await api(meta[3]);
  if(rows.error){el.innerHTML=`<div class="card">${esc(rows.error)}</div>`;return}
  detailData[type]=rows;
  item=rows.find(x=>x.id==id)}
 if(!item){el.innerHTML=`<button class="backbtn ghost" onclick="show('${meta[1]}')">← ${meta[2]}</button><div class="card">Kayıt bulunamadı.</div>`;return}
 const render={tx:detailTx,jobs:detailJob,people:detailPerson,rec:detailRec,debts:detailDebt}[type];
 el.innerHTML=`<button class="backbtn ghost" onclick="show('${meta[1]}')">← ${meta[2]}</button>`+render(item)}
function detailTx(t){return `<div class="card"><h2>${esc(t.description)||'(açıklama yok)'}</h2>
 <div class="row"><span>Tarih</span><b>${fmtDate(t.date)}</b></div>
 <div class="row"><span>Tutar</span><b class="${t.type=='income'?'pos':t.type=='borc_giris'?'warn':'neg'}">${t.type=='expense'?'-':'+'}${fmt(t.amount)}</b></div>
 <div class="row"><span>Tür</span><b>${t.type=='income'?'Gelir':t.type=='borc_giris'?'Borç girişi':'Gider'}</b></div>
 <div class="row"><span>Kapsam</span><b>${scopeLabel(t.scope)}</b></div>
 <div class="row"><span>Grup</span><b>${esc(catLabel(t.category))}</b></div>
 ${t.person_name?`<div class="row"><span>Kişi</span><b>${esc(t.person_name)}</b></div>`:''}
 ${t.job_title||t.job_id?`<div class="row"><span>İş</span><b>${esc(t.job_title||('iş#'+t.job_id))}</b></div>`:''}
 ${t.receivable==1?'<div class="row"><span>Durum</span><b>Müşteriden alınacak</b></div>':''}
 <div class="detailform"><b>Kaydı düzenle</b>
 <label class="flabel">Tarih</label><input id="etd${t.id}" type="date" value="${t.date||''}">
 <div class="grid2">
 <select id="ett${t.id}"><option value="income" ${t.type=='income'?'selected':''}>Gelir</option>
 <option value="expense" ${t.type=='expense'?'selected':''}>Gider</option>
 <option value="borc_giris" ${t.type=='borc_giris'?'selected':''}>Borç girişi</option></select>
 <select id="ets${t.id}"><option value="is" ${t.scope=='is'?'selected':''}>İş</option>
 <option value="kisisel" ${t.scope=='kisisel'?'selected':''}>Özel</option>
 <option value="belirsiz" ${t.scope=='belirsiz'?'selected':''}>Ayrılmamış</option></select></div>
 <select id="etc${t.id}">${catOptions(t.category,false)}</select>
 <input id="etdesc${t.id}" value="${esc(t.description)}" placeholder="Açıklama">
 <input id="eta${t.id}" type="number" step="0.01" inputmode="decimal" value="${t.amount}" placeholder="Tutar $">
 <input id="etjob${t.id}" type="number" value="${t.job_id||''}" placeholder="İş no (boş olabilir)">
 <label><input id="etrec${t.id}" type="checkbox" style="width:auto;min-height:0" ${t.receivable==1?'checked':''}> Müşteriden alınacak</label>
 <button onclick="saveTx(${t.id})">Kaydet</button></div>
 ${deleteBtn(`del('/api/transactions/${t.id}','Bu kayıt','tx')`)}</div>`}
function detailJob(j){return `<div class="card"><h2>${esc(j.title)}</h2>
 <div class="mut">${esc(j.customer)} · ${j.status=='kapali'?'kapalı':'açık'}</div>
 <div class="row"><span>Tarih</span><b>${fmtDate(j.date)}</b></div>
 <div class="row"><span>Toplam / alınan / kalan</span><b>${fmt(j.total)} / ${fmt(j.received)} / ${fmt(j.remaining)}</b></div>
 ${j.overpaid>0?`<div class="row"><span>Fazla ödeme</span><b>${fmt(j.overpaid)}</b></div>`:''}
 <div class="row"><span>Masraf / kâr</span><b>${fmt(j.expenses)} / ${fmt(j.profit)}</b></div>
 ${j.partners.map(p=>`<div class="row"><span>${esc(p.name)} %${p.share_pct}</span><b>${fmt(p.share_amount)}</b></div>`).join('')}
 <div class="row"><span>Alex saat / saatlik</span><b>${j.alex_hours} sa / ${j.alex_hourly?fmt(j.alex_hourly):'-'}</b></div>
 <div class="detailform"><b>Alex saati ekle (bugün)</b>
 <input id="st${j.id}" type="time"><input id="en${j.id}" type="time">
 <button onclick="addTime(${j.id})">Saati ekle</button></div>
 <div class="detailform"><b>İşi düzenle</b>
 <input id="ejt${j.id}" value="${esc(j.title)}" placeholder="İş adı">
 <input id="ejc${j.id}" value="${esc(j.customer)}" placeholder="Müşteri">
 <input id="ejtot${j.id}" type="number" step="0.01" value="${j.total}" placeholder="Toplam $">
 <label class="mut">Tarih</label><input id="ejd${j.id}" type="date" value="${j.date||''}">
 <select id="ejs${j.id}"><option value="acik" ${j.status!='kapali'?'selected':''}>Açık</option>
 <option value="kapali" ${j.status=='kapali'?'selected':''}>Kapalı</option></select>
 <button onclick="saveJob(${j.id})">Kaydet</button></div>
 ${deleteBtn(`del('/api/jobs/${j.id}','Bu iş ve bağlı kayıtları','jobs')`)}</div>`}
function detailPerson(p){return `<div class="card"><h2>${esc(p.name)}</h2>
 <div class="mut">${roleLabel(p.role)}${rateLabel(p)}</div>
 <div class="row"><span>Son işlem tarihi</span><b>${fmtDate(p.date)}</b></div>
 ${p.role=='customer'||p.role=='musteri'
  ?`<div class="row"><span>Toplam iş / alınan / kalan</span><b>${fmt(p.job_total)} / ${fmt(p.received)} / ${fmt(p.remaining)}</b></div>
    ${p.overpaid>0?`<div class="row"><span>Fazla ödeme</span><b>${fmt(p.overpaid)}</b></div>`:''}`
  :`<div class="row"><span>Hak edilen / ödenen / kalan</span><b>${fmt(p.owed)} / ${fmt(p.paid)} / ${fmt(p.balance)}</b></div>`}
 <div class="detailform"><b>Kişiyi düzenle</b>
 <input id="epn${p.id}" value="${esc(p.name)}" placeholder="Ad">
 ${p.id!=1?`<select id="epr${p.id}"><option value="customer" ${p.role=='customer'||p.role=='musteri'?'selected':''}>Müşteri</option>
 <option value="worker" ${p.role=='worker'?'selected':''}>Çalışan</option>
 <option value="partner" ${p.role=='partner'?'selected':''}>Ortak</option></select>`:''}
 <select id="eprt${p.id}"><option value="daily" ${p.rate_type=='daily'?'selected':''}>Günlük yevmiye</option>
 <option value="hourly" ${p.rate_type=='hourly'?'selected':''}>Saatlik</option></select>
 <input id="eprate${p.id}" type="number" step="0.01" value="${p.rate}" placeholder="Ücret $">
 <button onclick="savePerson(${p.id})">Kaydet</button></div>
 ${p.id!=1?deleteBtn(`del('/api/people/${p.id}','${esc(p.name)}','people')`):''}</div>`}
function detailRec(r){return `<div class="card"><h2>${esc(r.name)}</h2>
 <div class="mut">${r.active==1?'aktif':'pasif'} · ${r.interval_days} günde bir</div>
 <div class="row"><span>Sonraki vade</span><b>${fmtDate(r.next_due)}</b></div>
 <div class="row"><span>Tutar</span><b>${fmt(r.amount)}</b></div>
 <div class="row"><span>Kapsam / grup</span><b>${scopeLabel(r.scope)} · ${esc(catLabel(r.category))}</b></div>
 <button onclick="payRec(${r.id})">Ödendi işaretle</button>
 <div class="detailform"><b>Düzenli ödemeyi düzenle</b>
 <input id="ern${r.id}" value="${esc(r.name)}" placeholder="Ad">
 <input id="era${r.id}" type="number" step="0.01" value="${r.amount}" placeholder="Tutar $">
 <label class="mut">Sonraki vade</label><input id="erd${r.id}" type="date" value="${r.next_due||''}">
 <input id="eri${r.id}" type="number" value="${r.interval_days}" placeholder="Kaç günde bir">
 <select id="ers${r.id}"><option value="kisisel" ${r.scope=='kisisel'?'selected':''}>Kişisel</option>
 <option value="is" ${r.scope=='is'?'selected':''}>İş</option></select>
 <select id="erc${r.id}">${catOptions(r.category,false)}</select>
 <div class="mut">Kart, araba, mortgage ve sigorta kişisel gider sayılır.</div>
 <label><input id="eract${r.id}" type="checkbox" style="width:auto" ${r.active==1?'checked':''}> Aktif</label>
 <button onclick="saveRec(${r.id})">Kaydet</button></div>
 ${deleteBtn(`del('/api/recurring/${r.id}','${esc(r.name)}','rec')`)}</div>`}
function detailDebt(d){return `<div class="card"><h2>${esc(d.creditor)}</h2>
 <div class="mut">${d.status=='kapandi'?'kapandı':'açık'}${d.overdue?' · <b class="neg">GECİKMİŞ</b>':''}</div>
 <div class="row"><span>Borç tarihi</span><b>${fmtDate(d.date)}</b></div>
 <div class="row"><span>Vade</span><b class="${d.overdue?'neg':''}">${fmtDate(d.due_date)}</b></div>
 ${d.description?`<div class="mut">${esc(d.description)}</div>`:''}
 <div class="row"><span>Toplam / ödenen / kalan</span><b>${fmt(d.total)} / ${fmt(d.paid)} / ${fmt(d.remaining)}</b></div>
 ${d.remaining>0?`<div class="detailform"><b>Ödeme yap</b>
 <input id="pay${d.id}" type="number" step="0.01" placeholder="Ödeme tutarı $">
 <button onclick="payDebt(${d.id})">Ödeme yap</button></div>`:''}
 ${d.payments.length?`<div class="detailform"><b>Ödeme geçmişi</b>
 ${byDateDesc(d.payments).map(x=>`<div class="row"><span>${fmtDate(x.date)} ödeme</span><span>${fmt(x.amount)}</span></div>`).join('')}</div>`:''}
 <div class="detailform"><b>Borcu düzenle</b>
 <input id="edc${d.id}" value="${esc(d.creditor)}" placeholder="Kime">
 <input id="edt${d.id}" type="number" step="0.01" value="${d.total}" placeholder="Toplam borç $">
 <input id="edd${d.id}" value="${esc(d.description)}" placeholder="Açıklama">
 <label class="mut">Borç tarihi</label><input id="eddate${d.id}" type="date" value="${d.date||''}">
 <label class="mut">Vade</label><input id="eddue${d.id}" type="date" value="${d.due_date||''}">
 <select id="eds${d.id}"><option value="kisisel" ${d.scope=='kisisel'?'selected':''}>Kişisel</option>
 <option value="is" ${d.scope=='is'?'selected':''}>İş</option></select>
 <select id="edcat${d.id}"><option value="borc" selected>Borç</option></select>
 <div class="mut">Sadece kişi veya kurumdan alınan borçlar burada olur.</div>
 <button onclick="saveDebt(${d.id})">Kaydet</button></div>
 ${deleteBtn(`del('/api/debts/${d.id}','${esc(d.creditor)} borcu','debts')`)}</div>`}
// Gelir/gider filtresi (varsayılan: bu ay)
const txF={preset:'month',from:todayStr().slice(0,8)+'01',to:todayStr(),scope:'',type:'',category:'',q:'',mode:'',title:''};
const dstr=d=>/^\d{4}-\d{2}-\d{2}$/.test(String(d||''))?String(d):'';
// Ana sayfadaki bir toplama tıklayınca: filtreyi o toplamın dönem+tür+grup
// değerleriyle kurup Gelir/Gider listesini açar (kimden ne kadar görünür).
function goTx(o){Object.assign(txF,{preset:'',from:'',to:'',scope:'',type:'',category:'',q:'',mode:'',title:''},o);show('tx')}
function goHome(){txF.title='';show('home')}
function clearTxFilter(){Object.assign(txF,{scope:'',type:'',category:'',q:'',mode:'',title:''});txPreset('month')}
function txPreset(p){txF.preset=p;txF.mode='';txF.title='';const t=todayStr();
 if(p=='month'){txF.from=t.slice(0,8)+'01';txF.to=t}
 if(p=='30'){const d=new Date(t+'T12:00:00');d.setDate(d.getDate()-29);
  txF.from=d.toISOString().slice(0,10);txF.to=t}
 if(p=='all'){txF.from='';txF.to=''}
 show('tx')}
async function renderTxList(){const box=$('txlist');if(!box)return;
 const q=new URLSearchParams();
 if(txF.from)q.set('from',txF.from);if(txF.to)q.set('to',txF.to);
 // mode=net_is: ana sayfa dönem neti (gelir - yalnızca iş gideri);
 // tür/kapsam sunucuya gönderilmez, liste aşağıda aynı tanımla süzülür.
 if(txF.mode!='net_is'){if(txF.scope)q.set('scope',txF.scope);if(txF.type)q.set('type',txF.type)}
 if(txF.category)q.set('category',txF.category);if(txF.q)q.set('q',txF.q);
 box.innerHTML=loading();
 let ts=await api('/api/transactions'+(q.toString()?'?'+q.toString():''));
 if(ts.error){box.innerHTML=`<div class="card">${esc(ts.error)}</div>`;return}
 if(txF.mode=='net_is')ts=ts.filter(t=>t.type=='income'||(t.type=='expense'&&t.scope=='is'));
 detailData.tx=ts;
 const sum=f=>ts.filter(f).reduce((a,t)=>a+Number(t.amount),0);
 const inc=sum(t=>t.type=='income'), loanIn=sum(t=>t.type=='borc_giris'),
  be=sum(t=>t.type=='expense'&&t.scope=='is'),
  pe=sum(t=>t.type=='expense'&&t.scope=='kisisel'),
  ue=sum(t=>t.type=='expense'&&t.scope!='is'&&t.scope!='kisisel');
 const net=inc-be-pe-ue;
 const sections=[['Gelirler',ts.filter(t=>t.type=='income')],
  ['Borç girişleri (gelir değil)',ts.filter(t=>t.type=='borc_giris')],
  ['İş giderleri',ts.filter(t=>t.type=='expense'&&t.scope=='is')],
  ['Özel giderler',ts.filter(t=>t.type=='expense'&&t.scope=='kisisel')],
  ['Ayrılmamış giderler',ts.filter(t=>t.type=='expense'&&t.scope!='is'&&t.scope!='kisisel')]];
 const txCard=t=>`<div class="txrow" onclick="showDetail('tx',${t.id})">
   <div class="top"><span>${esc(t.description)||'(açıklama yok)'}</span>
   <b class="amt ${t.type=='income'?'pos':t.type=='borc_giris'?'warn':'neg'}">${t.type=='expense'?'-':'+'}${fmt(t.amount)} <span class="arr">›</span></b></div>
   <div class="mut">${fmtDate(t.date)}</div></div>`;
 const keep={from:txF.from,to:txF.to};
 const trow=(label,val,cls,call)=>`<div class="row tap" onclick="${call}"><span>${label}</span><span><b class="${cls}">${fmt(val)}</b><span class="arr">›</span></span></div>`;
 box.innerHTML=`
  <div class="card"><b>Toplamlar</b> <span class="mut">(${ts.length} kayıt) · toplama tıkla, listesini gör</span>
  ${trow('Gelir',inc,'pos',`goTx({from:'${keep.from}',to:'${keep.to}',type:'income',title:'Gelirler'})`)}
  ${loanIn>0?trow('Borç girişi (gelire katılmaz)',loanIn,'',`goTx({from:'${keep.from}',to:'${keep.to}',type:'borc_giris',title:'Borç girişleri'})`):''}
  ${trow('İş gideri',be,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'is',title:'İş giderleri'})`)}
  ${trow('Özel gider',pe,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'kisisel',title:'Özel giderler'})`)}
  ${ue>0?trow('Belirsiz gider',ue,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'belirsiz',title:'Ayrılmamış giderler'})`):''}
  ${trow('<b>Net</b>',net,net>=0?'pos':'neg',`goTx({from:'${keep.from}',to:'${keep.to}',title:'Gelir ve giderler (net)'})`)}</div>`
 +sections.filter(([,rows])=>rows.length).map(([title,rows])=>{
   const total=rows.reduce((a,t)=>a+Number(t.amount),0);
   const byCat={};rows.forEach(t=>{(byCat[t.category]=byCat[t.category]||[]).push(t)});
   const subs=Object.entries(byCat)
     .map(([cat,rs])=>({cat,rs,total:rs.reduce((a,t)=>a+Number(t.amount),0)}))
     .sort((a,b)=>b.total-a.total);
   return `<div class="card"><details class="main" open>
    <summary><span>${title} <span class="mut">(${rows.length})</span></span>
    <span>${fmt(total)} <span class="arr">▾</span></span></summary>
    ${subs.map(g=>`<details class="sub" open>
      <summary><span>${esc(catLabel(g.cat))} <span class="mut">(${g.rs.length})</span></span>
      <span>${fmt(g.total)} <span class="arr">▾</span></span></summary>
      ${byDateDesc(g.rs).map(txCard).join('')}</details>`).join('')}
    </details></div>`}).join('')
 +(ts.length?'':empty('🧾','Bu seçimde kayıt yok.'))}
async function login(){try{const r=await api('/api/login','POST',{password:$('pw').value});
 if(r.ok){$('login').style.display='none';$('app').style.display='block';show('home')}
 else alert(r.error||'Şifre yanlış')}catch(e){alert('Giriş hatası: '+e.message)}}
let curView='home';
async function show(v){curView=v;const el=$('view');
 const navV=(v=='people'||v=='rec')?'more':v;
 document.querySelectorAll('#mainnav button').forEach(b=>b.classList.toggle('on',b.dataset.v==navV));
 window.scrollTo(0,0);el.innerHTML=loading();
 if(v=='home'){const s=await api('/api/summary');if(s.error){el.innerHTML=`<div class="card"><b>Hata</b><p>${esc(s.error)}</p></div>`;return}
  const dues=(s.upcoming_dues||(s.upcoming_recurring||[]).map(r=>({kind:'tekrarlayan',name:r.name,date:r.next_due,amount:r.amount,overdue:false}))).filter(r=>r.kind!='borc');
  const hrow=(label,val,cls,call)=>`<div class="row tap" onclick="${call}"><span>${label}</span><span><b class="${cls}">${fmt(val)}</b><span class="arr">›</span></span></div>`;
  const period=(label,p)=>`<div style="margin-top:12px"><b>${label}</b>
   <span class="mut">${fmtDate(p.from)}${p.from!=p.to?' – '+fmtDate(p.to):''}</span>
   ${hrow('Gelir',p.income,'pos',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',type:'income',title:'${label} gelirleri'})`)}
   ${hrow('İş gideri',p.business_expense??p.expense,'neg',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',type:'expense',scope:'is',title:'${label} iş giderleri'})`)}
   ${hrow('Net (gelir - iş gideri)',p.net,p.net>=0?'pos':'neg',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',mode:'net_is',title:'${label} net: gelir ve iş giderleri'})`)}</div>`;
  const cm=s.current_month||{income:0,business_expense:0,personal_expense:0,uncertain_expense:0,net:0,groups:[],from:todayStr()};
  const mName=MONTHS[Number(String(cm.from).slice(5,7))-1]+' '+String(cm.from).slice(0,4);
  const groupRows=(scope)=> (cm.groups||[]).filter(g=>g.scope==scope&&g.category!='borc')
    .map(g=>`<div class="row tap" onclick="goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'${scope}',category:'${esc(g.category)}',title:'${mName} ${scopeLabel(scope)} gider · ${esc(g.label)}'})"><span style="padding-left:14px">${esc(g.label)} <span class="mut">(${g.count})</span></span><span><b>${fmt(g.total)}</b><span class="arr">›</span></span></div>`).join('');
  const stat=(lb,val,cls,call)=>`<div class="stat" onclick="${call}"><div class="lb">${lb}</div><div class="vl ${cls}">${fmt(val)}</div></div>`;
  el.innerHTML=`
  <div class="card hero"><div class="mut">Bu ay (${mName}) · net durum</div>
  <div class="net ${cm.net>=0?'pos':'neg'} taphead" onclick="goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',title:'${mName} gelir ve giderleri'})">${fmt(cm.net)}</div>
  <div class="mut">Toplamın üzerine dokun, ayrıntısını gör.</div>
  <div class="stats">
  ${stat('GELİR',cm.income,'pos',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'income',title:'${mName} gelirleri'})`)}
  ${stat('İŞ GİDERİ',cm.business_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'is',title:'${mName} iş giderleri'})`)}
  ${stat('ÖZEL GİDER',cm.personal_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'kisisel',title:'${mName} özel giderleri'})`)}
  </div>
  ${cm.uncertain_expense>0?hrow('Ayrılmamış giderler',cm.uncertain_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'belirsiz',title:'${mName} ayrılmamış giderleri'})`)+groupRows('belirsiz'):''}
  <details><summary><span>Gider ayrıntısı</span><span class="arr">▾</span></summary>
  ${groupRows('is')}${groupRows('kisisel')}</details></div>
  <div class="actions"><button onclick="openQuick()">＋ Kayıt ekle</button></div>
  <div class="card"><h2>Yaklaşan ödemeler</h2>${dues.map(r=>`<div class="row tap" onclick="show('rec')"><span>${esc(r.name)} <span class="mut">düzenli ödeme</span>${r.overdue?' <b class="neg">GECİKMİŞ</b>':''}</span><span class="${r.overdue?'neg':'warn'}"><b>${fmt(r.amount)}</b><br><span class="mut">${fmtDate(r.date)}</span><span class="arr">›</span></span></div>`).join('')||'<p class="mut">Yaklaşan ödeme yok. 🎉</p>'}</div>
  <div class="card"><h2>Bugün / son hafta / son 30 gün</h2><div class="mut">Giderde sadece iş giderleri sayılır.</div>
  ${period('Bugün',s.today)}${period('Son 1 hafta',s.week)}${period('Son 30 gün',s.month)}</div>`}
 if(v=='jobs'){let js=await api('/api/jobs');if(js.error){el.innerHTML=`<div class="card">${esc(js.error)}</div>`;return}js=byDateDesc(js);detailData.jobs=js;el.innerHTML=`
  <button class="addbtn" onclick="tog('jobform')">＋ Yeni iş</button>
  <div class="card" id="jobform" style="display:none"><b>Yeni iş</b><input id="jt" placeholder="İş adı"><input id="jc" placeholder="Müşteri">
  <input id="jtot" type="number" step="0.01" placeholder="Toplam $">
  <label class="mut">Tarih</label><input id="jd" type="date" value="${todayStr()}">
  <button onclick="addJob()">Ekle</button></div>
  <div class="card"><h2>İşler (${js.length})</h2><div class="mut">En yeni üstte</div></div>`+(js.length?'':empty('🧰','Henüz iş yok.'))+
  js.map(j=>`<div class="card listcard" onclick="showDetail('jobs',${j.id})"><div class="itemhead"><div><b>${esc(j.title)}</b><div class="mut">${fmtDate(j.date)}</div></div><div class="amt ${j.remaining>0?'warn':'pos'}">${fmt(j.remaining)}<small>kalan ›</small></div></div></div>`).join('')}
 if(v=='people'){let ps=await api('/api/people');if(ps.error){el.innerHTML=`<div class="card">${esc(ps.error)}</div>`;return}ps=byDateDesc(ps);detailData.people=ps;el.innerHTML=`
  <div class="seg"><button class="on" onclick="show('people')">Kişiler</button>
  <button onclick="show('rec')">Düzenli ödemeler</button></div>
  <button class="addbtn" onclick="tog('pform')">＋ Yeni kişi</button>
  <div class="card" id="pform" style="display:none"><b>Yeni kişi</b><input id="pn" placeholder="Ad">
  <select id="pr"><option value="customer">Müşteri</option><option value="worker">Çalışan</option><option value="partner">Ortak</option></select>
  <select id="prt"><option value="daily">Günlük yevmiye</option><option value="hourly">Saatlik</option></select>
  <input id="prate" type="number" step="0.01" placeholder="Ücret $"><button onclick="addPerson()">Ekle</button></div>
  <div class="card"><h2>Kişiler (${ps.length})</h2><div class="mut">Son işleme göre, en yeni üstte</div></div>`+(ps.length?'':empty('👥','Henüz kişi yok.'))+
  ps.map(p=>`<div class="card listcard" onclick="showDetail('people',${p.id})"><div class="itemhead"><div><b>${esc(p.name)}</b><div class="mut">${fmtDate(p.date)}</div></div><div class="amt">${fmt(p.role=='customer'||p.role=='musteri'?p.remaining:p.balance)}<small>kalan ›</small></div></div></div>`).join('')}
 if(v=='tx'){el.innerHTML=`
  ${txF.title?`<div class="card"><button class="ghost" onclick="goHome()">← Ana sayfaya dön</button>
  <div style="margin-top:10px"><b>${esc(txF.title)}</b>
  <div class="mut">${txF.from?fmtDate(txF.from):''}${txF.from&&txF.to&&txF.from!=txF.to?' – '+fmtDate(txF.to):''}${txF.mode=='net_is'?' · net = gelir - iş gideri':''}</div></div>
  <div class="btns"><button class="ghost" onclick="clearTxFilter()">Filtreyi temizle (bu ay)</button></div></div>`:''}
  <button class="addbtn" onclick="openQuick()">＋ Kayıt ekle</button>
  <div style="margin:0 12px"><button class="ghost" onclick="tog('txform')">Ayrıntılı kayıt</button></div>
  <div class="card" id="txform" style="display:none"><b>Yeni kayıt</b><label class="flabel">Tarih</label><input id="tdate" type="date" value="${todayStr()}">
  <div class="grid2">
  <select id="tt"><option value="expense">Gider</option><option value="income">Gelir</option><option value="borc_giris">Borç girişi</option></select>
  <select id="tscope"><option value="is">İş</option><option value="kisisel">Özel</option><option value="belirsiz">Ayrılmamış</option></select></div>
  <input id="td" placeholder="Açıklama (benzin, yemek, Home Depot...)">
  <select id="tcat">${catOptions('otomatik',true)}</select>
  <input id="ta" type="number" step="0.01" inputmode="decimal" placeholder="Tutar $">
  <input id="tjob" type="number" placeholder="İş no (boş olabilir)">
  <label><input id="trec" type="checkbox" style="width:auto;min-height:0"> Müşteriden alınacak</label>
  <button onclick="addTx()">Kaydet</button></div>
  <div class="card"><h2>Kayıtlar</h2>
  <input id="fq" type="search" placeholder="Ara: benzin, Mariam, kart..." value="${esc(txF.q)}"
   oninput="txF.q=this.value;clearTimeout(window._fqt);window._fqt=setTimeout(renderTxList,350)">
  <div class="chips">
   <button class="${txF.preset=='month'?'on':''}" onclick="txPreset('month')">Bu ay</button>
   <button class="${txF.preset=='30'?'on':''}" onclick="txPreset('30')">Son 30 gün</button>
   <button class="${txF.preset=='all'?'on':''}" onclick="txPreset('all')">Tümü</button></div>
  <details><summary><span>Daha fazla seçim</span><span class="arr">▾</span></summary>
  <div class="grid2">
   <div><label class="flabel">Başlangıç</label><input id="ffrom" type="date" value="${txF.from}" onchange="txF.from=this.value;txF.preset='';txF.title='';renderTxList()"></div>
   <div><label class="flabel">Bitiş</label><input id="fto" type="date" value="${txF.to}" onchange="txF.to=this.value;txF.preset='';txF.title='';renderTxList()"></div></div>
  <div class="grid2">
   <select id="fscope" onchange="txF.scope=this.value;txF.mode='';txF.title='';renderTxList()">
    <option value="" ${!txF.scope?'selected':''}>İş + Özel (hepsi)</option>
    <option value="is" ${txF.scope=='is'?'selected':''}>Sadece iş</option>
    <option value="kisisel" ${txF.scope=='kisisel'?'selected':''}>Sadece özel</option>
    <option value="belirsiz" ${txF.scope=='belirsiz'?'selected':''}>Ayrılmamış</option></select>
   <select id="ftype" onchange="txF.type=this.value;txF.mode='';txF.title='';renderTxList()">
    <option value="" ${!txF.type?'selected':''}>Gelir + gider</option>
    <option value="income" ${txF.type=='income'?'selected':''}>Sadece gelir</option>
    <option value="expense" ${txF.type=='expense'?'selected':''}>Sadece gider</option>
    <option value="borc_giris" ${txF.type=='borc_giris'?'selected':''}>Sadece borç girişleri</option></select></div>
  <select id="fcat" onchange="txF.category=this.value;txF.title='';renderTxList()">
   <option value="" ${!txF.category?'selected':''}>Tüm gruplar</option>
   ${CATS.map(([k,l])=>`<option value="${k}" ${txF.category==k?'selected':''}>${l}</option>`).join('')}</select>
  </details></div>
  <div id="txlist"></div>`;
  renderTxList()}
 if(v=='rec'){let rs=await api('/api/recurring');if(rs.error){el.innerHTML=`<div class="card">${esc(rs.error)}</div>`;return}rs=byDateDesc(rs,'next_due');detailData.rec=rs;el.innerHTML=`
  <div class="seg"><button onclick="show('people')">Kişiler</button>
  <button class="on" onclick="show('rec')">Düzenli ödemeler</button></div>
  <button class="addbtn" onclick="tog('rform')">＋ Yeni düzenli ödeme</button>
  <div class="card" id="rform" style="display:none"><b>Yeni düzenli ödeme</b><input id="rn" placeholder="Ad (TD Visa kart ödemesi)">
  <input id="ra" type="number" step="0.01" placeholder="Tutar $">
  <label class="mut">Sonraki vade</label><input id="rd" type="date">
  <input id="ri" type="number" value="30" placeholder="Kaç günde bir">
  <select id="rcat">${catOptions('otomatik',true)}</select>
  <select id="rscope"><option value="kisisel">Kişisel</option><option value="is">İş</option></select>
  <div class="mut">Kart, araba, mortgage ve sigorta kişisel gider sayılır.</div>
  <button onclick="addRec()">Ekle</button></div>
  <div class="card"><h2>Düzenli ödemeler (${rs.length})</h2><div class="mut">Ödeme tarihine göre</div></div>`+(rs.length?'':empty('🔁','Düzenli ödeme yok.'))+
  rs.map(r=>`<div class="card listcard" onclick="showDetail('rec',${r.id})"><div class="itemhead"><div><b>${esc(r.name)}</b><div class="mut">${fmtDate(r.next_due)}</div></div><div class="amt warn">${fmt(r.amount)}<small>›</small></div></div></div>`).join('')}
 if(v=='debts'){let ds=await api('/api/debts');if(ds.error){el.innerHTML=`<div class="card">${esc(ds.error)}</div>`;return}ds=byDateDesc(ds);detailData.debts=ds;
  const tot=ds.reduce((a,d)=>a+Math.max(d.remaining,0),0);
  el.innerHTML=`
  <div class="card debtcard"><div class="mut">Toplam kalan borç</div><div class="big warn">${fmt(tot)}</div></div>
  <button class="addbtn" onclick="tog('dform')">＋ Yeni borç</button>
  <div class="card" id="dform" style="display:none"><b>Yeni borç</b>
  <div class="mut">Sadece kişi veya kurumdan alınan borçlar. Kart, araba, mortgage ve sigorta kişisel giderdir.</div>
  <input id="dc" placeholder="Kime borçlusun (Fazlı gibi)">
  <input id="dt" type="number" step="0.01" placeholder="Toplam borç $">
  <input id="dd" placeholder="Açıklama (opsiyonel)">
  <label class="mut">Borç tarihi</label><input id="ddate" type="date" value="${todayStr()}">
  <label class="mut">Vade (opsiyonel)</label><input id="ddue" type="date">
  <select id="dscope"><option value="kisisel">Kişisel</option><option value="is">İş</option></select>
  <button onclick="addDebt()">Borç ekle</button></div>
  <div class="card"><h2>Borçlar (${ds.length})</h2><div class="mut">En yeni üstte</div></div>`+(ds.length?'':empty('🎉','Borç yok.'))+
  ds.map(d=>`<div class="card listcard" onclick="showDetail('debts',${d.id})"><div class="itemhead"><div><b>${esc(d.creditor)}</b><div class="mut">${fmtDate(d.date)}</div></div><div class="amt ${d.remaining>0?'warn':'pos'}">${fmt(d.remaining)}<small>kalan ›</small></div></div></div>`).join('')}
}
async function quick(){const v=$('q').value.trim();if(!v)return;
 act(await api('/api/quick','POST',{text:v}),curView=='tx'?'tx':'home')}
async function addJob(){act(await api('/api/jobs','POST',{title:$('jt').value,customer:$('jc').value,total:$('jtot').value,date:$('jd').value||null}),'jobs')}
async function saveJob(id){actDetail(await api('/api/jobs/'+id,'PUT',{title:$('ejt'+id).value,customer:$('ejc'+id).value,total:$('ejtot'+id).value,date:$('ejd'+id).value||null,status:$('ejs'+id).value}),'jobs',id)}
async function addTime(id){actDetail(await api('/api/jobs/'+id+'/time','POST',{person_id:1,start:$('st'+id).value,end:$('en'+id).value}),'jobs',id)}
async function addPerson(){act(await api('/api/people','POST',{name:$('pn').value,role:$('pr').value,rate_type:$('prt').value,rate:$('prate').value}),'people')}
async function savePerson(id){const b={name:$('epn'+id).value,rate_type:$('eprt'+id).value,rate:$('eprate'+id).value};
 if($('epr'+id))b.role=$('epr'+id).value;actDetail(await api('/api/people/'+id,'PUT',b),'people',id)}
async function addTx(){act(await api('/api/transactions','POST',{date:$('tdate').value||null,type:$('tt').value,scope:$('tscope').value,category:$('tcat').value,description:$('td').value,amount:$('ta').value,job_id:$('tjob').value||null,receivable:$('trec').checked}),'tx')}
async function saveTx(id){actDetail(await api('/api/transactions/'+id,'PUT',{date:$('etd'+id).value||null,type:$('ett'+id).value,scope:$('ets'+id).value,category:$('etc'+id).value,description:$('etdesc'+id).value,amount:$('eta'+id).value,job_id:$('etjob'+id).value||null,receivable:$('etrec'+id).checked}),'tx',id)}
async function addRec(){act(await api('/api/recurring','POST',{name:$('rn').value,amount:$('ra').value,next_due:$('rd').value,interval_days:$('ri').value,scope:$('rscope').value,category:$('rcat').value}),'rec')}
async function saveRec(id){actDetail(await api('/api/recurring/'+id,'PUT',{name:$('ern'+id).value,amount:$('era'+id).value,next_due:$('erd'+id).value||null,interval_days:$('eri'+id).value,scope:$('ers'+id).value,category:$('erc'+id).value,active:$('eract'+id).checked}),'rec',id)}
async function payRec(id){actDetail(await api('/api/recurring/'+id+'/paid','POST',{}),'rec',id)}
async function addDebt(){act(await api('/api/debts','POST',{creditor:$('dc').value,total:$('dt').value,description:$('dd').value,date:$('ddate').value||null,due_date:$('ddue').value||null,scope:$('dscope').value}),'debts')}
async function saveDebt(id){actDetail(await api('/api/debts/'+id,'PUT',{creditor:$('edc'+id).value,total:$('edt'+id).value,description:$('edd'+id).value,date:$('eddate'+id).value||null,due_date:$('eddue'+id).value||null,scope:$('eds'+id).value,category:$('edcat'+id).value}),'debts',id)}
async function payDebt(id){actDetail(await api('/api/debts/'+id+'/pay','POST',{amount:$('pay'+id).value}),'debts',id)}
api('/api/summary').then(s=>{if(!s.error){$('login').style.display='none';$('app').style.display='block';show('home')}})
</script></body></html>
