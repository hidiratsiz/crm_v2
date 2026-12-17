<?php // JobPro v2 arayüz (Türkçe, telefon)
// Telefon tarayıcısı eski sayfayı önbellekten göstermesin (deploy sonrası
// listeler/tarihler eski görünüyordu).
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
?>
<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>JobPro Yeni</title><style>
*{box-sizing:border-box}
body{font-family:system-ui;margin:0;background:#0f172a;color:#e2e8f0;padding-bottom:84px}
header{padding:14px 16px;background:#1e293b;font-weight:800;font-size:21px;position:sticky;top:0;z-index:5}
nav{position:fixed;left:0;right:0;bottom:0;display:flex;background:#1e293b;border-top:1px solid #334155;z-index:10;
 padding:6px 4px calc(6px + env(safe-area-inset-bottom))}
nav button{flex:1;background:transparent;color:#94a3b8;border-radius:12px;padding:10px 2px;font-size:13px;min-height:56px;line-height:1.25}
nav button.on{background:#2563eb;color:#fff;font-weight:700}
button{background:#2563eb;color:#fff;border:0;border-radius:12px;padding:14px;font-size:16px;min-height:52px;cursor:pointer;width:100%}
button.ghost{background:#334155}button.danger{background:#b91c1c}
.btns{display:flex;gap:8px;margin-top:10px}.btns button{flex:1;min-height:48px}
.card{background:#1e293b;margin:12px;padding:16px;border-radius:16px}
input,select{width:100%;padding:14px;margin:6px 0;border-radius:12px;border:1px solid #475569;background:#0f172a;color:#fff;font-size:17px;min-height:52px}
.big{font-size:30px;font-weight:800}.row{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid #334155;font-size:16px}
.row:last-child{border-bottom:0}
.mut{color:#94a3b8}.pos{color:#4ade80}.neg{color:#f87171}
.editbox{display:none;border-top:1px dashed #475569;margin-top:12px;padding-top:8px}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin:8px 0}
.chips button{width:auto;flex:1;min-height:48px;background:#334155;font-size:15px;padding:10px 6px}
.chips button.on{background:#2563eb;font-weight:700}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:8px}
details{margin:0}summary{cursor:pointer;list-style:none;padding:14px 2px;font-size:17px;font-weight:700;
 display:flex;justify-content:space-between;gap:10px;min-height:52px;align-items:center}
summary::-webkit-details-marker{display:none}
summary .arr{color:#94a3b8;font-weight:400}
details.sub{border-top:1px solid #334155}
details.sub>summary{font-size:16px;padding-left:10px}
.txrow{padding:10px 2px 10px 10px;border-top:1px solid #263449}
.txrow .top{display:flex;justify-content:space-between;gap:10px;font-size:16px}
.txrow .btns button{min-height:44px;padding:8px;font-size:14px}
.tag{display:inline-block;background:#334155;border-radius:999px;padding:2px 10px;font-size:13px;color:#cbd5e1}
label.flabel{color:#94a3b8;font-size:14px}
.row.tap{cursor:pointer;min-height:52px;align-items:center;border-radius:10px;padding-left:8px;padding-right:8px;margin:0 -8px}
.row.tap:active{background:#334155}
.row.tap .arr{color:#60a5fa;font-weight:800;margin-left:8px}
.taphead{cursor:pointer}.taphead:active{opacity:.75}
.hint{color:#60a5fa;font-size:14px;font-weight:600}
</style></head><body>
<header>JobPro Yeni</header>
<div id="login" class="card"><input id="pw" type="password" placeholder="Şifre">
<button onclick="login()">Giriş</button></div>
<div id="app" style="display:none">
<nav id="mainnav"><button data-v="home" onclick="show('home')">Ana</button><button data-v="jobs" onclick="show('jobs')">İşler</button>
<button data-v="people" onclick="show('people')">Kişiler</button><button data-v="tx" onclick="show('tx')">Gelir<br>Gider</button>
<button data-v="rec" onclick="show('rec')">Tekrar<br>layan</button>
<button data-v="debts" onclick="show('debts')">Borçlarım</button></nav>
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
const scopeLabel=s=>s=='is'?'İş':s=='kisisel'?'Özel':'Belirsiz';
async function api(p,m='GET',b){const [path,qs]=p.replace('/api','').split('?');
 let r;try{r=await fetch('api.php?r='+path+(qs?'&'+qs:''),{method:m,cache:'no-store',headers:{'Content-Type':'application/json'},body:b?JSON.stringify(b):undefined})}
 catch(e){return{error:'Sunucuya ulaşılamadı: '+e.message}}
 const t=await r.text();let j;try{j=JSON.parse(t)}catch(e){return{error:'Sunucu hatası ('+r.status+'): '+t.slice(0,200)}}
 if(r.status==401&&p!='/api/login'){$('login').style.display='block';$('app').style.display='none'} return j}
async function act(r,v){if(r&&r.error){alert(r.error);return}show(v)}
function tog(id){const e=$(id);e.style.display=e.style.display=='block'?'none':'block'}
async function del(url,label,v){if(!confirm(label+' silinsin mi? Bu işlem geri alınamaz.'))return;act(await api(url,'DELETE'),v)}
const btns=(box,delCall)=>`<div class="btns"><button class="ghost" onclick="tog('${box}')">Düzenle</button>
<button class="danger" onclick="${delCall}">Sil</button></div>`;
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
 let ts=await api('/api/transactions'+(q.toString()?'?'+q.toString():''));
 if(ts.error){box.innerHTML=`<div class="card">${esc(ts.error)}</div>`;return}
 if(txF.mode=='net_is')ts=ts.filter(t=>t.type=='income'||(t.type=='expense'&&t.scope=='is'));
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
  ['Belirsiz giderler',ts.filter(t=>t.type=='expense'&&t.scope!='is'&&t.scope!='kisisel')]];
 const txCard=t=>`<div class="txrow">
   <div class="top"><span>${esc(t.description)||'(açıklama yok)'}</span>
   <b class="${t.type=='income'?'pos':t.type=='borc_giris'?'':'neg'}">${t.type=='expense'?'-':'+'}${fmt(t.amount)}</b></div>
   <div class="mut">${fmtDate(t.date)} · ${t.type=='borc_giris'?'Borç girişi (gelir değil) · ':''}${scopeLabel(t.scope)}${t.person_name?' · '+esc(t.person_name):''}${t.job_title?' · '+esc(t.job_title):(t.job_id?' · iş#'+t.job_id:'')}${t.receivable==1?' · alınacak':''}</div>
   ${btns('et'+t.id,`del('/api/transactions/${t.id}','Bu kayıt','tx')`)}
   <div class="editbox" id="et${t.id}"><b>Kaydı düzenle</b>
   <label class="flabel">Tarih</label><input id="etd${t.id}" type="date" value="${t.date||''}">
   <div class="grid2">
   <select id="ett${t.id}"><option value="income" ${t.type=='income'?'selected':''}>Gelir</option>
   <option value="expense" ${t.type=='expense'?'selected':''}>Gider</option>
   <option value="borc_giris" ${t.type=='borc_giris'?'selected':''}>Borç girişi</option></select>
   <select id="ets${t.id}"><option value="is" ${t.scope=='is'?'selected':''}>İş</option>
   <option value="kisisel" ${t.scope=='kisisel'?'selected':''}>Özel</option>
   <option value="belirsiz" ${t.scope=='belirsiz'?'selected':''}>Belirsiz</option></select></div>
   <select id="etc${t.id}">${catOptions(t.category,false)}</select>
   <input id="etdesc${t.id}" value="${esc(t.description)}" placeholder="Açıklama">
   <input id="eta${t.id}" type="number" step="0.01" inputmode="decimal" value="${t.amount}" placeholder="Tutar $">
   <input id="etjob${t.id}" type="number" value="${t.job_id||''}" placeholder="İş no (boş olabilir)">
   <label><input id="etrec${t.id}" type="checkbox" style="width:auto;min-height:0" ${t.receivable==1?'checked':''}> Müşteriden alınacak</label>
   <button onclick="saveTx(${t.id})">Kaydet</button></div></div>`;
 const keep={from:txF.from,to:txF.to};
 const trow=(label,val,cls,call)=>`<div class="row tap" onclick="${call}"><span>${label}</span><span><b class="${cls}">${fmt(val)}</b><span class="arr">›</span></span></div>`;
 box.innerHTML=`
  <div class="card"><b>Toplamlar</b> <span class="mut">(${ts.length} kayıt) · toplama tıkla, listesini gör</span>
  ${trow('Gelir',inc,'pos',`goTx({from:'${keep.from}',to:'${keep.to}',type:'income',title:'Gelirler'})`)}
  ${loanIn>0?trow('Borç girişi (gelire katılmaz)',loanIn,'',`goTx({from:'${keep.from}',to:'${keep.to}',type:'borc_giris',title:'Borç girişleri'})`):''}
  ${trow('İş gideri',be,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'is',title:'İş giderleri'})`)}
  ${trow('Özel gider',pe,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'kisisel',title:'Özel giderler'})`)}
  ${ue>0?trow('Belirsiz gider',ue,'neg',`goTx({from:'${keep.from}',to:'${keep.to}',type:'expense',scope:'belirsiz',title:'Belirsiz giderler'})`):''}
  ${trow('<b>Net</b>',net,net>=0?'pos':'neg',`goTx({from:'${keep.from}',to:'${keep.to}',title:'Gelir ve giderler (net)'})`)}</div>`
 +sections.filter(([,rows])=>rows.length).map(([title,rows])=>{
   const total=rows.reduce((a,t)=>a+Number(t.amount),0);
   const byCat={};rows.forEach(t=>{(byCat[t.category]=byCat[t.category]||[]).push(t)});
   const subs=Object.entries(byCat)
     .map(([cat,rs])=>({cat,rs,total:rs.reduce((a,t)=>a+Number(t.amount),0)}))
     .sort((a,b)=>b.total-a.total);
   return `<div class="card"><details open>
    <summary><span>${title} <span class="mut">(${rows.length})</span></span>
    <span>${fmt(total)} <span class="arr">▾</span></span></summary>
    ${subs.map(g=>`<details class="sub" open>
      <summary><span>${esc(catLabel(g.cat))} <span class="mut">(${g.rs.length})</span></span>
      <span>${fmt(g.total)} <span class="arr">▾</span></span></summary>
      ${byDateDesc(g.rs).map(txCard).join('')}</details>`).join('')}
    </details></div>`}).join('')
 +(ts.length?'':'<div class="card mut">Bu filtreyle kayıt yok.</div>')}
async function login(){try{const r=await api('/api/login','POST',{password:$('pw').value});
 if(r.ok){$('login').style.display='none';$('app').style.display='block';show('home')}
 else alert(r.error||'Şifre yanlış')}catch(e){alert('Giriş hatası: '+e.message)}}
let curView='home';
async function show(v){curView=v;const el=$('view');
 document.querySelectorAll('#mainnav button').forEach(b=>b.classList.toggle('on',b.dataset.v==v));
 window.scrollTo(0,0);
 if(v=='home'){const s=await api('/api/summary');if(s.error){el.innerHTML=`<div class="card"><b>Hata</b><p>${esc(s.error)}</p></div>`;return}
  const dues=s.upcoming_dues||(s.upcoming_recurring||[]).map(r=>({kind:'tekrarlayan',name:r.name,date:r.next_due,amount:r.amount,overdue:false}));
  const hrow=(label,val,cls,call)=>`<div class="row tap" onclick="${call}"><span>${label}</span><span><b class="${cls}">${fmt(val)}</b><span class="arr">›</span></span></div>`;
  const period=(label,p)=>`<div style="margin-top:12px"><b>${label}</b>
   <span class="mut">${fmtDate(p.from)}${p.from!=p.to?' – '+fmtDate(p.to):''}</span>
   ${hrow('Gelir',p.income,'pos',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',type:'income',title:'${label} gelirleri'})`)}
   ${p.loan_in>0?hrow('Borç girişi (gelire katılmaz)',p.loan_in,'',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',type:'borc_giris',title:'${label} borç girişleri'})`):''}
   ${hrow('İş gideri',p.business_expense??p.expense,'neg',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',type:'expense',scope:'is',title:'${label} iş giderleri'})`)}
   ${hrow('Net (gelir - iş gideri)',p.net,p.net>=0?'pos':'neg',`goTx({from:'${dstr(p.from)}',to:'${dstr(p.to)}',mode:'net_is',title:'${label} net: gelir ve iş giderleri'})`)}</div>`;
  const cm=s.current_month||{income:0,business_expense:0,personal_expense:0,uncertain_expense:0,net:0,groups:[],from:todayStr()};
  const mName=MONTHS[Number(String(cm.from).slice(5,7))-1]+' '+String(cm.from).slice(0,4);
  const groupRows=(scope)=> (cm.groups||[]).filter(g=>g.scope==scope)
    .map(g=>`<div class="row tap" onclick="goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'${scope}',category:'${esc(g.category)}',title:'${mName} ${scopeLabel(scope)} gider · ${esc(g.label)}'})"><span style="padding-left:14px">${esc(g.label)} <span class="mut">(${g.count})</span></span><span><b>${fmt(g.total)}</b><span class="arr">›</span></span></div>`).join('');
  el.innerHTML=`
  <div class="card"><div class="mut">Bu ay · <span class="hint">toplama tıkla, listesini gör</span></div>
  <div class="big taphead" onclick="goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',title:'${mName} gelir ve giderleri'})">${mName} <span class="arr" style="color:#60a5fa">›</span></div>
  ${hrow('Gelir',cm.income,'pos',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'income',title:'${mName} gelirleri'})`)}
  ${cm.loan_in>0?hrow('Borç girişi (gelire katılmaz)',cm.loan_in,'',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'borc_giris',title:'${mName} borç girişleri'})`):''}
  ${hrow('İş giderleri',cm.business_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'is',title:'${mName} iş giderleri'})`)}
  ${groupRows('is')}
  ${hrow('Özel giderler',cm.personal_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'kisisel',title:'${mName} özel giderleri'})`)}
  ${groupRows('kisisel')}
  ${cm.uncertain_expense>0?hrow('Belirsiz giderler',cm.uncertain_expense,'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',type:'expense',scope:'belirsiz',title:'${mName} belirsiz giderleri'})`)+groupRows('belirsiz'):''}
  ${hrow('<b>Net</b>',cm.net,cm.net>=0?'pos':'neg',`goTx({from:'${dstr(cm.from)}',to:'${dstr(cm.to)}',title:'${mName} net: gelir ve giderler'})`)}</div>
  <div class="card"><b>Hızlı kayıt</b>
  <input id="q" placeholder="50 benzin  veya  350 Mariam" enterkeyhint="done"
   onkeydown="if(event.key=='Enter')quick()">
  <div class="mut" style="margin:4px 0 8px">Tutar + açıklama yaz, grup otomatik bulunur. Özel harcama için başına "özel" ekle: 20 özel kahve</div>
  <button onclick="quick()">Kaydet</button></div>
  <div class="card"><b>Bugün / son hafta / son 30 gün</b> <span class="mut">(gider: sadece iş)</span>
  ${period('Bugün',s.today)}${period('Son 1 hafta',s.week)}${period('Son 30 gün',s.month)}</div>
  <div class="card">
  ${hrow('Bekleyen tahsilat',s.pending_receivable,'',`show('jobs')`)}
  ${hrow('Kişilere ödenecek',s.payable_people,'',`show('people')`)}
  ${hrow('Toplam kalan borç',s.total_debt_remaining,'neg',`show('debts')`)}</div>
  <div class="card"><b>Yaklaşan vadeler</b> <span class="hint">tıkla, aç</span>${dues.map(r=>`<div class="row tap" onclick="show('${r.kind=='borc'?'debts':'rec'}')"><span>${esc(r.name)} <span class="mut">${r.kind=='borc'?'borç':'tekrarlayan'}</span>${r.overdue?' <b class="neg">GECİKMİŞ</b>':''}</span><span class="${r.overdue?'neg':''}">${fmtDate(r.date)} ${fmt(r.amount)}<span class="arr">›</span></span></div>`).join('')||'<p class=mut>yok</p>'}</div>`}
 if(v=='jobs'){let js=await api('/api/jobs');if(js.error){el.innerHTML=`<div class="card">${esc(js.error)}</div>`;return}js=byDateDesc(js);el.innerHTML=`
  <div class="card"><b>Yeni iş</b><input id="jt" placeholder="İş adı"><input id="jc" placeholder="Müşteri">
  <input id="jtot" type="number" step="0.01" placeholder="Toplam $">
  <label class="mut">Tarih</label><input id="jd" type="date" value="${todayStr()}">
  <button onclick="addJob()">Ekle</button></div>
  <div class="card"><b>İşler (${js.length})</b> <span class="mut">en yeni üstte</span></div>`+
  js.map(j=>`<div class="card"><b>${esc(j.title)}</b> <span class=mut>${esc(j.customer)} · ${j.status=='kapali'?'kapalı':'açık'}</span>
   <div class="row"><span>Tarih</span><b>${fmtDate(j.date)}</b></div>
   <div class="row"><span>Toplam / alınan / kalan</span><b>${fmt(j.total)} / ${fmt(j.received)} / ${fmt(j.remaining)}</b></div>
   ${j.overpaid>0?`<div class="row"><span>Fazla ödeme</span><b>${fmt(j.overpaid)}</b></div>`:''}
   <div class="row"><span>Masraf / kâr</span><b>${fmt(j.expenses)} / ${fmt(j.profit)}</b></div>
   ${j.partners.map(p=>`<div class="row"><span>${esc(p.name)} %${p.share_pct}</span><b>${fmt(p.share_amount)}</b></div>`).join('')}
   <div class="row"><span>Alex saat / saatlik</span><b>${j.alex_hours} sa / ${j.alex_hourly?fmt(j.alex_hourly):'-'}</b></div>
   <input id="st${j.id}" type="time"><input id="en${j.id}" type="time">
   <button onclick="addTime(${j.id})">Alex saati ekle (bugün)</button>
   ${btns('ej'+j.id,`del('/api/jobs/${j.id}','Bu iş ve bağlı kayıtları','jobs')`)}
   <div class="editbox" id="ej${j.id}"><b>İşi düzenle</b>
   <input id="ejt${j.id}" value="${esc(j.title)}" placeholder="İş adı">
   <input id="ejc${j.id}" value="${esc(j.customer)}" placeholder="Müşteri">
   <input id="ejtot${j.id}" type="number" step="0.01" value="${j.total}" placeholder="Toplam $">
   <label class="mut">Tarih</label><input id="ejd${j.id}" type="date" value="${j.date||''}">
   <select id="ejs${j.id}"><option value="acik" ${j.status!='kapali'?'selected':''}>Açık</option>
   <option value="kapali" ${j.status=='kapali'?'selected':''}>Kapalı</option></select>
   <button onclick="saveJob(${j.id})">Kaydet</button></div></div>`).join('')}
 if(v=='people'){let ps=await api('/api/people');if(ps.error){el.innerHTML=`<div class="card">${esc(ps.error)}</div>`;return}ps=byDateDesc(ps);el.innerHTML=`
  <div class="card"><b>Yeni kişi</b><input id="pn" placeholder="Ad">
  <select id="pr"><option value="customer">Müşteri</option><option value="worker">Çalışan</option><option value="partner">Ortak</option></select>
  <select id="prt"><option value="daily">Günlük yevmiye</option><option value="hourly">Saatlik</option></select>
  <input id="prate" type="number" step="0.01" placeholder="Ücret $"><button onclick="addPerson()">Ekle</button></div>
  <div class="card"><b>Kişiler (${ps.length})</b> <span class="mut">son işleme göre, en yeni üstte</span></div>`+
  ps.map(p=>`<div class="card"><b>${esc(p.name)}</b> <span class=mut>${roleLabel(p.role)}${rateLabel(p)}</span>
   <div class="row"><span>Son işlem tarihi</span><b>${fmtDate(p.date)}</b></div>
   ${p.role=='customer'||p.role=='musteri'
     ?`<div class="row"><span>Toplam iş / alınan / kalan</span><b>${fmt(p.job_total)} / ${fmt(p.received)} / ${fmt(p.remaining)}</b></div>
       ${p.overpaid>0?`<div class="row"><span>Fazla ödeme</span><b>${fmt(p.overpaid)}</b></div>`:''}`
     :`<div class="row"><span>Hak edilen / ödenen / kalan</span><b>${fmt(p.owed)} / ${fmt(p.paid)} / ${fmt(p.balance)}</b></div>`}
   <div class="btns"><button class="ghost" onclick="tog('ep${p.id}')">Düzenle</button>
   ${p.id!=1?`<button class="danger" onclick="del('/api/people/${p.id}','${esc(p.name)}','people')">Sil</button>`:''}</div>
   <div class="editbox" id="ep${p.id}"><b>Kişiyi düzenle</b>
   <input id="epn${p.id}" value="${esc(p.name)}" placeholder="Ad">
   ${p.id!=1?`<select id="epr${p.id}"><option value="customer" ${p.role=='customer'||p.role=='musteri'?'selected':''}>Müşteri</option>
   <option value="worker" ${p.role=='worker'?'selected':''}>Çalışan</option>
   <option value="partner" ${p.role=='partner'?'selected':''}>Ortak</option></select>`:''}
   <select id="eprt${p.id}"><option value="daily" ${p.rate_type=='daily'?'selected':''}>Günlük yevmiye</option>
   <option value="hourly" ${p.rate_type=='hourly'?'selected':''}>Saatlik</option></select>
   <input id="eprate${p.id}" type="number" step="0.01" value="${p.rate}" placeholder="Ücret $">
   <button onclick="savePerson(${p.id})">Kaydet</button></div></div>`).join('')}
 if(v=='tx'){el.innerHTML=`
  ${txF.title?`<div class="card"><button class="ghost" onclick="goHome()">← Ana sayfaya dön</button>
  <div style="margin-top:10px"><b>${esc(txF.title)}</b>
  <div class="mut">${txF.from?fmtDate(txF.from):''}${txF.from&&txF.to&&txF.from!=txF.to?' – '+fmtDate(txF.to):''}${txF.mode=='net_is'?' · net = gelir - iş gideri':''}</div></div>
  <div class="btns"><button class="ghost" onclick="clearTxFilter()">Filtreyi temizle (bu ay)</button></div></div>`:''}
  <div class="card"><b>Hızlı kayıt</b>
  <input id="q" placeholder="50 benzin  veya  350 Mariam" enterkeyhint="done"
   onkeydown="if(event.key=='Enter')quick()">
  <button onclick="quick()">Kaydet</button>
  <div class="btns"><button class="ghost" onclick="tog('txform')">Ayrıntılı yeni kayıt</button></div></div>
  <div class="card" id="txform" style="display:none"><b>Yeni kayıt</b><label class="flabel">Tarih</label><input id="tdate" type="date" value="${todayStr()}">
  <div class="grid2">
  <select id="tt"><option value="expense">Gider</option><option value="income">Gelir</option><option value="borc_giris">Borç girişi</option></select>
  <select id="tscope"><option value="is">İş</option><option value="kisisel">Özel</option><option value="belirsiz">Belirsiz</option></select></div>
  <input id="td" placeholder="Açıklama (benzin, yemek, Home Depot...)">
  <select id="tcat">${catOptions('otomatik',true)}</select>
  <input id="ta" type="number" step="0.01" inputmode="decimal" placeholder="Tutar $">
  <input id="tjob" type="number" placeholder="İş no (boş olabilir)">
  <label><input id="trec" type="checkbox" style="width:auto;min-height:0"> Müşteriden alınacak</label>
  <button onclick="addTx()">Kaydet</button></div>
  <div class="card"><b>Filtre</b>
  <input id="fq" type="search" placeholder="Ara: benzin, Mariam, kart..." value="${esc(txF.q)}"
   oninput="txF.q=this.value;clearTimeout(window._fqt);window._fqt=setTimeout(renderTxList,350)">
  <div class="chips">
   <button class="${txF.preset=='month'?'on':''}" onclick="txPreset('month')">Bu ay</button>
   <button class="${txF.preset=='30'?'on':''}" onclick="txPreset('30')">Son 30 gün</button>
   <button class="${txF.preset=='all'?'on':''}" onclick="txPreset('all')">Tümü</button></div>
  <div class="grid2">
   <div><label class="flabel">Başlangıç</label><input id="ffrom" type="date" value="${txF.from}" onchange="txF.from=this.value;txF.preset='';txF.title='';renderTxList()"></div>
   <div><label class="flabel">Bitiş</label><input id="fto" type="date" value="${txF.to}" onchange="txF.to=this.value;txF.preset='';txF.title='';renderTxList()"></div></div>
  <div class="grid2">
   <select id="fscope" onchange="txF.scope=this.value;txF.mode='';txF.title='';renderTxList()">
    <option value="" ${!txF.scope?'selected':''}>İş + Özel (hepsi)</option>
    <option value="is" ${txF.scope=='is'?'selected':''}>Sadece iş</option>
    <option value="kisisel" ${txF.scope=='kisisel'?'selected':''}>Sadece özel</option>
    <option value="belirsiz" ${txF.scope=='belirsiz'?'selected':''}>Belirsiz</option></select>
   <select id="ftype" onchange="txF.type=this.value;txF.mode='';txF.title='';renderTxList()">
    <option value="" ${!txF.type?'selected':''}>Gelir + gider</option>
    <option value="income" ${txF.type=='income'?'selected':''}>Sadece gelir</option>
    <option value="expense" ${txF.type=='expense'?'selected':''}>Sadece gider</option>
    <option value="borc_giris" ${txF.type=='borc_giris'?'selected':''}>Sadece borç girişleri</option></select></div>
  <select id="fcat" onchange="txF.category=this.value;txF.title='';renderTxList()">
   <option value="" ${!txF.category?'selected':''}>Tüm gruplar</option>
   ${CATS.map(([k,l])=>`<option value="${k}" ${txF.category==k?'selected':''}>${l}</option>`).join('')}</select>
  </div>
  <div id="txlist"><div class="card mut">Yükleniyor...</div></div>`;
  renderTxList()}
 if(v=='rec'){let rs=await api('/api/recurring');if(rs.error){el.innerHTML=`<div class="card">${esc(rs.error)}</div>`;return}rs=byDateDesc(rs,'next_due');el.innerHTML=`
  <div class="card"><b>Yeni tekrarlayan</b><input id="rn" placeholder="Ad (Windmill)">
  <input id="ra" type="number" step="0.01" placeholder="Tutar $">
  <label class="mut">Sonraki vade</label><input id="rd" type="date">
  <input id="ri" type="number" value="30" placeholder="Kaç günde bir">
  <select id="rscope"><option value="kisisel">Kişisel</option><option value="is">İş</option></select>
  <button onclick="addRec()">Ekle</button></div>
  <div class="card"><b>Tekrarlayanlar (${rs.length})</b> <span class="mut">vade tarihine göre, en yeni üstte</span></div>`+
  rs.map(r=>`<div class="card"><b>${esc(r.name)}</b> <span class="mut">${r.active==1?'aktif':'pasif'} · ${r.interval_days} günde bir</span>
   <div class="row"><span>Sonraki vade</span><b>${fmtDate(r.next_due)}</b></div>
   <div class="row"><span>Tutar</span><b>${fmt(r.amount)}</b></div>
   <button onclick="payRec(${r.id})">Ödendi işaretle</button>
   ${btns('er'+r.id,`del('/api/recurring/${r.id}','${esc(r.name)}','rec')`)}
   <div class="editbox" id="er${r.id}"><b>Tekrarlayanı düzenle</b>
   <input id="ern${r.id}" value="${esc(r.name)}" placeholder="Ad">
   <input id="era${r.id}" type="number" step="0.01" value="${r.amount}" placeholder="Tutar $">
   <label class="mut">Sonraki vade</label><input id="erd${r.id}" type="date" value="${r.next_due||''}">
   <input id="eri${r.id}" type="number" value="${r.interval_days}" placeholder="Kaç günde bir">
   <select id="ers${r.id}"><option value="kisisel" ${r.scope=='kisisel'?'selected':''}>Kişisel</option>
   <option value="is" ${r.scope=='is'?'selected':''}>İş</option></select>
   <input id="erc${r.id}" value="${esc(r.category)}" placeholder="Kategori">
   <label><input id="eract${r.id}" type="checkbox" style="width:auto" ${r.active==1?'checked':''}> Aktif</label>
   <button onclick="saveRec(${r.id})">Kaydet</button></div></div>`).join('')}
 if(v=='debts'){let ds=await api('/api/debts');if(ds.error){el.innerHTML=`<div class="card">${esc(ds.error)}</div>`;return}ds=byDateDesc(ds);
  const tot=ds.reduce((a,d)=>a+Math.max(d.remaining,0),0);
  el.innerHTML=`
  <div class="card"><div class="mut">Toplam kalan borç</div><div class="big neg">${fmt(tot)}</div></div>
  <div class="card"><b>Yeni borç</b><input id="dc" placeholder="Kime (Fazlı, Canadian Tire)">
  <input id="dt" type="number" step="0.01" placeholder="Toplam borç $">
  <input id="dd" placeholder="Açıklama (opsiyonel)">
  <label class="mut">Borç tarihi</label><input id="ddate" type="date" value="${todayStr()}">
  <label class="mut">Vade (opsiyonel)</label><input id="ddue" type="date">
  <select id="dscope"><option value="kisisel">Kişisel</option><option value="is">İş</option></select>
  <button onclick="addDebt()">Borç ekle</button></div>
  <div class="card"><b>Borçlar (${ds.length})</b> <span class="mut">en yeni üstte</span></div>`+
  ds.map(d=>`<div class="card"><b>${esc(d.creditor)}</b> <span class=mut>${d.status=='kapandi'?'kapandı':'açık'}${d.overdue?' · GECİKMİŞ':''}</span>
   <div class="row"><span>Borç tarihi</span><b>${fmtDate(d.date)}</b></div>
   <div class="row"><span>Vade</span><b class="${d.overdue?'neg':''}">${fmtDate(d.due_date)}</b></div>
   ${d.description?`<div class="mut">${esc(d.description)}</div>`:''}
   <div class="row"><span>Toplam / ödenen / kalan</span><b>${fmt(d.total)} / ${fmt(d.paid)} / ${fmt(d.remaining)}</b></div>
   ${d.remaining>0?`<input id="pay${d.id}" type="number" step="0.01" placeholder="Ödeme tutarı $">
   <button onclick="payDebt(${d.id})">Ödeme yap</button>`:''}
   ${byDateDesc(d.payments).map(x=>`<div class="row"><span>${fmtDate(x.date)} ödeme</span><span>${fmt(x.amount)}</span></div>`).join('')}
   ${btns('ed'+d.id,`del('/api/debts/${d.id}','${esc(d.creditor)} borcu','debts')`)}
   <div class="editbox" id="ed${d.id}"><b>Borcu düzenle</b>
   <input id="edc${d.id}" value="${esc(d.creditor)}" placeholder="Kime">
   <input id="edt${d.id}" type="number" step="0.01" value="${d.total}" placeholder="Toplam borç $">
   <input id="edd${d.id}" value="${esc(d.description)}" placeholder="Açıklama">
   <label class="mut">Borç tarihi</label><input id="eddate${d.id}" type="date" value="${d.date||''}">
   <label class="mut">Vade</label><input id="eddue${d.id}" type="date" value="${d.due_date||''}">
   <select id="eds${d.id}"><option value="kisisel" ${d.scope=='kisisel'?'selected':''}>Kişisel</option>
   <option value="is" ${d.scope=='is'?'selected':''}>İş</option></select>
   <select id="edcat${d.id}"><option value="borc" ${d.category=='borc'?'selected':''}>Borç</option>
   <option value="kart" ${d.category=='kart'?'selected':''}>Kart</option>
   <option value="diger" ${d.category=='diger'?'selected':''}>Diğer</option></select>
   <button onclick="saveDebt(${d.id})">Kaydet</button></div></div>`).join('')}
}
async function quick(){const v=$('q').value.trim();if(!v)return;
 act(await api('/api/quick','POST',{text:v}),curView=='tx'?'tx':'home')}
async function addJob(){act(await api('/api/jobs','POST',{title:$('jt').value,customer:$('jc').value,total:$('jtot').value,date:$('jd').value||null}),'jobs')}
async function saveJob(id){act(await api('/api/jobs/'+id,'PUT',{title:$('ejt'+id).value,customer:$('ejc'+id).value,total:$('ejtot'+id).value,date:$('ejd'+id).value||null,status:$('ejs'+id).value}),'jobs')}
async function addTime(id){act(await api('/api/jobs/'+id+'/time','POST',{person_id:1,start:$('st'+id).value,end:$('en'+id).value}),'jobs')}
async function addPerson(){act(await api('/api/people','POST',{name:$('pn').value,role:$('pr').value,rate_type:$('prt').value,rate:$('prate').value}),'people')}
async function savePerson(id){const b={name:$('epn'+id).value,rate_type:$('eprt'+id).value,rate:$('eprate'+id).value};
 if($('epr'+id))b.role=$('epr'+id).value;act(await api('/api/people/'+id,'PUT',b),'people')}
async function addTx(){act(await api('/api/transactions','POST',{date:$('tdate').value||null,type:$('tt').value,scope:$('tscope').value,category:$('tcat').value,description:$('td').value,amount:$('ta').value,job_id:$('tjob').value||null,receivable:$('trec').checked}),'tx')}
async function saveTx(id){act(await api('/api/transactions/'+id,'PUT',{date:$('etd'+id).value||null,type:$('ett'+id).value,scope:$('ets'+id).value,category:$('etc'+id).value,description:$('etdesc'+id).value,amount:$('eta'+id).value,job_id:$('etjob'+id).value||null,receivable:$('etrec'+id).checked}),'tx')}
async function addRec(){act(await api('/api/recurring','POST',{name:$('rn').value,amount:$('ra').value,next_due:$('rd').value,interval_days:$('ri').value,scope:$('rscope').value}),'rec')}
async function saveRec(id){act(await api('/api/recurring/'+id,'PUT',{name:$('ern'+id).value,amount:$('era'+id).value,next_due:$('erd'+id).value||null,interval_days:$('eri'+id).value,scope:$('ers'+id).value,category:$('erc'+id).value,active:$('eract'+id).checked}),'rec')}
async function payRec(id){act(await api('/api/recurring/'+id+'/paid','POST',{}),'rec')}
async function addDebt(){act(await api('/api/debts','POST',{creditor:$('dc').value,total:$('dt').value,description:$('dd').value,date:$('ddate').value||null,due_date:$('ddue').value||null,scope:$('dscope').value}),'debts')}
async function saveDebt(id){act(await api('/api/debts/'+id,'PUT',{creditor:$('edc'+id).value,total:$('edt'+id).value,description:$('edd'+id).value,date:$('eddate'+id).value||null,due_date:$('eddue'+id).value||null,scope:$('eds'+id).value,category:$('edcat'+id).value}),'debts')}
async function payDebt(id){act(await api('/api/debts/'+id+'/pay','POST',{amount:$('pay'+id).value}),'debts')}
api('/api/summary').then(s=>{if(!s.error){$('login').style.display='none';$('app').style.display='block';show('home')}})
</script></body></html>
