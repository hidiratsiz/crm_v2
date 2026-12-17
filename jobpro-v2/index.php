<?php // JobPro v2 arayüz (Türkçe, telefon)
// Telefon tarayıcısı eski sayfayı önbellekten göstermesin (deploy sonrası
// listeler/tarihler eski görünüyordu).
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
?>
<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>JobPro Yeni</title><style>
body{font-family:system-ui;margin:0;background:#0f172a;color:#e2e8f0}
header{padding:14px;background:#1e293b;font-weight:700;font-size:20px}
nav{display:flex;gap:6px;padding:8px;flex-wrap:wrap}nav button{flex:1}
button{background:#2563eb;color:#fff;border:0;border-radius:10px;padding:12px;font-size:15px}
button.ghost{background:#334155}button.danger{background:#b91c1c}
.btns{display:flex;gap:6px;margin-top:8px}.btns button{flex:1;padding:9px}
.card{background:#1e293b;margin:10px;padding:14px;border-radius:14px}
input,select{width:100%;box-sizing:border-box;padding:12px;margin:5px 0;border-radius:10px;border:1px solid #475569;background:#0f172a;color:#fff;font-size:16px}
.big{font-size:26px;font-weight:800}.row{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #334155}
.mut{color:#94a3b8}.pos{color:#4ade80}.neg{color:#f87171}
.editbox{display:none;border-top:1px dashed #475569;margin-top:10px;padding-top:6px}
</style></head><body>
<header>JobPro Yeni</header>
<div id="login" class="card"><input id="pw" type="password" placeholder="Şifre">
<button onclick="login()">Giriş</button></div>
<div id="app" style="display:none">
<nav><button onclick="show('home')">Ana</button><button onclick="show('jobs')">İşler</button>
<button onclick="show('people')">Kişiler</button><button onclick="show('tx')">Gelir/Gider</button>
<button onclick="show('rec')">Tekrarlayan</button>
<button onclick="show('debts')">Borçlarım</button></nav>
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
async function api(p,m='GET',b){let r;try{r=await fetch('api.php?r='+p.replace('/api',''),{method:m,cache:'no-store',headers:{'Content-Type':'application/json'},body:b?JSON.stringify(b):undefined})}
 catch(e){return{error:'Sunucuya ulaşılamadı: '+e.message}}
 const t=await r.text();let j;try{j=JSON.parse(t)}catch(e){return{error:'Sunucu hatası ('+r.status+'): '+t.slice(0,200)}}
 if(r.status==401&&p!='/api/login'){$('login').style.display='block';$('app').style.display='none'} return j}
async function act(r,v){if(r&&r.error){alert(r.error);return}show(v)}
function tog(id){const e=$(id);e.style.display=e.style.display=='block'?'none':'block'}
async function del(url,label,v){if(!confirm(label+' silinsin mi? Bu işlem geri alınamaz.'))return;act(await api(url,'DELETE'),v)}
const btns=(box,delCall)=>`<div class="btns"><button class="ghost" onclick="tog('${box}')">Düzenle</button>
<button class="danger" onclick="${delCall}">Sil</button></div>`;
async function login(){try{const r=await api('/api/login','POST',{password:$('pw').value});
 if(r.ok){$('login').style.display='none';$('app').style.display='block';show('home')}
 else alert(r.error||'Şifre yanlış')}catch(e){alert('Giriş hatası: '+e.message)}}
async function show(v){const el=$('view');
 if(v=='home'){const s=await api('/api/summary');if(s.error){el.innerHTML=`<div class="card"><b>Hata</b><p>${esc(s.error)}</p></div>`;return}
  const dues=s.upcoming_dues||(s.upcoming_recurring||[]).map(r=>({kind:'tekrarlayan',name:r.name,date:r.next_due,amount:r.amount,overdue:false}));
  const period=(label,p)=>`<div style="margin-top:12px"><b>${label}</b>
   <span class="mut">${fmtDate(p.from)}${p.from!=p.to?' – '+fmtDate(p.to):''}</span>
   <div class="row"><span>Gelir</span><b class="pos">${fmt(p.income)}</b></div>
   <div class="row"><span>İş gideri</span><b class="neg">${fmt(p.business_expense??p.expense)}</b></div>
   <div class="row"><span>Net</span><b class="${p.net>=0?'pos':'neg'}">${fmt(p.net)}</b></div></div>`;
  el.innerHTML=`
  <div class="card"><b>Gelir / iş gideri</b> <span class="mut">(kişisel giderler hariç)</span>
  ${period('Bugün',s.today)}${period('Son 1 hafta',s.week)}${period('Son 1 ay',s.month)}</div>
  <div class="card">
  <div class="row"><span>Bekleyen tahsilat</span><b>${fmt(s.pending_receivable)}</b></div>
  <div class="row"><span>Kişilere ödenecek</span><b>${fmt(s.payable_people)}</b></div>
  <div class="row"><span>Toplam kalan borç</span><b class="neg">${fmt(s.total_debt_remaining)}</b></div></div>
  <div class="card"><b>Hızlı kayıt</b><input id="q" placeholder="350 gelir Mariam">
  <button onclick="quick()">Kaydet</button></div>
  <div class="card"><b>Yaklaşan vadeler</b>${dues.map(r=>`<div class="row"><span>${esc(r.name)} <span class="mut">${r.kind=='borc'?'borç':'tekrarlayan'}</span>${r.overdue?' <b class="neg">GECİKMİŞ</b>':''}</span><span class="${r.overdue?'neg':''}">${fmtDate(r.date)} ${fmt(r.amount)}</span></div>`).join('')||'<p class=mut>yok</p>'}</div>`}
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
 if(v=='tx'){let ts=await api('/api/transactions');if(ts.error){el.innerHTML=`<div class="card">${esc(ts.error)}</div>`;return}ts=byDateDesc(ts);el.innerHTML=`
  <div class="card"><b>Gelir/Gider kayıtları (${ts.length})</b> <span class="mut">tarihe göre, en yeni üstte</span>
  <div class="btns"><button onclick="tog('txform')">Yeni kayıt ekle</button></div></div>
  <div class="card" id="txform" style="display:none"><b>Yeni kayıt</b><label class="mut">Tarih</label><input id="tdate" type="date" value="${todayStr()}">
  <select id="tt"><option value="income">Gelir</option><option value="expense">Gider</option></select>
  <select id="tscope"><option value="is">İş</option><option value="kisisel">Kişisel</option><option value="belirsiz">Belirsiz</option></select>
  <input id="td" placeholder="Açıklama"><input id="ta" type="number" step="0.01" placeholder="Tutar $">
  <input id="tjob" type="number" placeholder="İş no (boş olabilir)">
  <label><input id="trec" type="checkbox" style="width:auto"> Müşteriden alınacak</label>
  <button onclick="addTx()">Kaydet</button></div>`+
  ts.map(t=>`<div class="card">
   <div class="row"><span class="mut">Tarih</span><b>${fmtDate(t.date)}</b></div>
   <div class="row"><span>${esc(t.description)||'(açıklama yok)'}
   <span class="mut">· ${t.type=='income'?'gelir':'gider'} · ${t.scope=='is'?'iş':t.scope=='kisisel'?'kişisel':'belirsiz'}${t.category?' · '+esc(t.category):''}${t.job_id?' · iş#'+t.job_id:''}${t.receivable==1?' · alınacak':''}</span></span>
   <b class="${t.type=='income'?'pos':'neg'}">${t.type=='income'?'+':'-'}${fmt(t.amount)}</b></div>
   ${btns('et'+t.id,`del('/api/transactions/${t.id}','Bu kayıt','tx')`)}
   <div class="editbox" id="et${t.id}"><b>Kaydı düzenle</b>
   <label class="mut">Tarih</label><input id="etd${t.id}" type="date" value="${t.date||''}">
   <select id="ett${t.id}"><option value="income" ${t.type=='income'?'selected':''}>Gelir</option>
   <option value="expense" ${t.type=='expense'?'selected':''}>Gider</option></select>
   <select id="ets${t.id}"><option value="is" ${t.scope=='is'?'selected':''}>İş</option>
   <option value="kisisel" ${t.scope=='kisisel'?'selected':''}>Kişisel</option>
   <option value="belirsiz" ${t.scope=='belirsiz'?'selected':''}>Belirsiz</option></select>
   <input id="etc${t.id}" value="${esc(t.category)}" placeholder="Kategori">
   <input id="etdesc${t.id}" value="${esc(t.description)}" placeholder="Açıklama">
   <input id="eta${t.id}" type="number" step="0.01" value="${t.amount}" placeholder="Tutar $">
   <input id="etjob${t.id}" type="number" value="${t.job_id||''}" placeholder="İş no (boş olabilir)">
   <label><input id="etrec${t.id}" type="checkbox" style="width:auto" ${t.receivable==1?'checked':''}> Müşteriden alınacak</label>
   <button onclick="saveTx(${t.id})">Kaydet</button></div></div>`).join('')}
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
async function quick(){act(await api('/api/quick','POST',{text:$('q').value}),'home')}
async function addJob(){act(await api('/api/jobs','POST',{title:$('jt').value,customer:$('jc').value,total:$('jtot').value,date:$('jd').value||null}),'jobs')}
async function saveJob(id){act(await api('/api/jobs/'+id,'PUT',{title:$('ejt'+id).value,customer:$('ejc'+id).value,total:$('ejtot'+id).value,date:$('ejd'+id).value||null,status:$('ejs'+id).value}),'jobs')}
async function addTime(id){act(await api('/api/jobs/'+id+'/time','POST',{person_id:1,start:$('st'+id).value,end:$('en'+id).value}),'jobs')}
async function addPerson(){act(await api('/api/people','POST',{name:$('pn').value,role:$('pr').value,rate_type:$('prt').value,rate:$('prate').value}),'people')}
async function savePerson(id){const b={name:$('epn'+id).value,rate_type:$('eprt'+id).value,rate:$('eprate'+id).value};
 if($('epr'+id))b.role=$('epr'+id).value;act(await api('/api/people/'+id,'PUT',b),'people')}
async function addTx(){act(await api('/api/transactions','POST',{date:$('tdate').value||null,type:$('tt').value,scope:$('tscope').value,description:$('td').value,amount:$('ta').value,job_id:$('tjob').value||null,receivable:$('trec').checked}),'tx')}
async function saveTx(id){act(await api('/api/transactions/'+id,'PUT',{date:$('etd'+id).value||null,type:$('ett'+id).value,scope:$('ets'+id).value,category:$('etc'+id).value,description:$('etdesc'+id).value,amount:$('eta'+id).value,job_id:$('etjob'+id).value||null,receivable:$('etrec'+id).checked}),'tx')}
async function addRec(){act(await api('/api/recurring','POST',{name:$('rn').value,amount:$('ra').value,next_due:$('rd').value,interval_days:$('ri').value,scope:$('rscope').value}),'rec')}
async function saveRec(id){act(await api('/api/recurring/'+id,'PUT',{name:$('ern'+id).value,amount:$('era'+id).value,next_due:$('erd'+id).value||null,interval_days:$('eri'+id).value,scope:$('ers'+id).value,category:$('erc'+id).value,active:$('eract'+id).checked}),'rec')}
async function payRec(id){act(await api('/api/recurring/'+id+'/paid','POST',{}),'rec')}
async function addDebt(){act(await api('/api/debts','POST',{creditor:$('dc').value,total:$('dt').value,description:$('dd').value,date:$('ddate').value||null,due_date:$('ddue').value||null,scope:$('dscope').value}),'debts')}
async function saveDebt(id){act(await api('/api/debts/'+id,'PUT',{creditor:$('edc'+id).value,total:$('edt'+id).value,description:$('edd'+id).value,date:$('eddate'+id).value||null,due_date:$('eddue'+id).value||null,scope:$('eds'+id).value,category:$('edcat'+id).value}),'debts')}
async function payDebt(id){act(await api('/api/debts/'+id+'/pay','POST',{amount:$('pay'+id).value}),'debts')}
api('/api/summary').then(s=>{if(!s.error){$('login').style.display='none';$('app').style.display='block';show('home')}})
</script></body></html>
