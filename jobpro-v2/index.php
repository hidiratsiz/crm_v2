<?php // JobPro v2 arayüz (Türkçe, telefon) ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>JobPro Yeni</title><style>
body{font-family:system-ui;margin:0;background:#0f172a;color:#e2e8f0}
header{padding:14px;background:#1e293b;font-weight:700;font-size:20px}
nav{display:flex;gap:6px;padding:8px;flex-wrap:wrap}nav button{flex:1}
button{background:#2563eb;color:#fff;border:0;border-radius:10px;padding:12px;font-size:15px}
.card{background:#1e293b;margin:10px;padding:14px;border-radius:14px}
input,select{width:100%;box-sizing:border-box;padding:12px;margin:5px 0;border-radius:10px;border:1px solid #475569;background:#0f172a;color:#fff;font-size:16px}
.big{font-size:26px;font-weight:800}.row{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #334155}
.mut{color:#94a3b8}.pos{color:#4ade80}.neg{color:#f87171}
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
async function api(p,m='GET',b){let r;try{r=await fetch('api.php?r='+p.replace('/api',''),{method:m,headers:{'Content-Type':'application/json'},body:b?JSON.stringify(b):undefined})}
 catch(e){return{error:'Sunucuya ulaşılamadı: '+e.message}}
 const t=await r.text();let j;try{j=JSON.parse(t)}catch(e){return{error:'Sunucu hatası ('+r.status+'): '+t.slice(0,200)}}
 if(r.status==401&&p!='/api/login'){$('login').style.display='block';$('app').style.display='none'} return j}
async function login(){try{const r=await api('/api/login','POST',{password:$('pw').value});
 if(r.ok){$('login').style.display='none';$('app').style.display='block';show('home')}
 else alert(r.error||'Şifre yanlış')}catch(e){alert('Giriş hatası: '+e.message)}}
async function show(v){const el=$('view');
 if(v=='home'){const s=await api('/api/summary');if(s.error){el.innerHTML=`<div class="card"><b>Hata</b><p>${s.error}</p></div>`;return}el.innerHTML=`
  <div class="card"><div class="mut">Bugün net</div><div class="big ${s.today.net>=0?'pos':'neg'}">${fmt(s.today.net)}</div>
  <div class="row"><span>Hafta net</span><b>${fmt(s.week.net)}</b></div>
  <div class="row"><span>30 gün net</span><b>${fmt(s.month.net)}</b></div>
  <div class="row"><span>Bekleyen tahsilat</span><b>${fmt(s.pending_receivable)}</b></div>
  <div class="row"><span>Kişilere ödenecek</span><b>${fmt(s.payable_people)}</b></div>
  <div class="row"><span>Toplam kalan borç</span><b class="neg">${fmt(s.total_debt_remaining)}</b></div></div>
  <div class="card"><b>Hızlı kayıt</b><input id="q" placeholder="350 gelir Mariam">
  <button onclick="quick()">Kaydet</button></div>
  <div class="card"><b>Yaklaşan vadeler</b>${s.upcoming_recurring.map(r=>`<div class="row"><span>${r.name}</span><span>${r.next_due} ${fmt(r.amount)}</span></div>`).join('')||'<p class=mut>yok</p>'}</div>`}
 if(v=='jobs'){const js=await api('/api/jobs');el.innerHTML=`
  <div class="card"><b>Yeni iş</b><input id="jt" placeholder="İş adı"><input id="jc" placeholder="Müşteri">
  <input id="jtot" type="number" placeholder="Toplam $"><button onclick="addJob()">Ekle</button></div>`+
  js.map(j=>`<div class="card"><b>${j.title}</b> <span class=mut>${j.customer} ${j.status}</span>
   <div class="row"><span>Toplam / alınan / kalan</span><b>${fmt(j.total)} / ${fmt(j.received)} / ${fmt(j.remaining)}</b></div>
   <div class="row"><span>Masraf / kâr</span><b>${fmt(j.expenses)} / ${fmt(j.profit)}</b></div>
   ${j.partners.map(p=>`<div class="row"><span>${p.name} %${p.share_pct}</span><b>${fmt(p.share_amount)}</b></div>`).join('')}
   <div class="row"><span>Alex saat / saatlik</span><b>${j.alex_hours} sa / ${j.alex_hourly?fmt(j.alex_hourly):'-'}</b></div>
   <input id="st${j.id}" type="time"><input id="en${j.id}" type="time">
   <button onclick="addTime(${j.id})">Alex saati ekle (bugün)</button></div>`).join('')}
 if(v=='people'){const ps=await api('/api/people');el.innerHTML=`
  <div class="card"><b>Yeni kişi</b><input id="pn" placeholder="Ad">
  <select id="pr"><option value="worker">Çalışan</option><option value="partner">Ortak</option></select>
  <select id="prt"><option value="daily">Günlük yevmiye</option><option value="hourly">Saatlik</option></select>
  <input id="prate" type="number" placeholder="Ücret $"><button onclick="addPerson()">Ekle</button></div>`+
  ps.map(p=>`<div class="card"><b>${p.name}</b> <span class=mut>${p.role} ${p.rate_type} ${fmt(p.rate)}</span>
   <div class="row"><span>Hak edilen / ödenen / kalan</span><b>${fmt(p.owed)} / ${fmt(p.paid)} / ${fmt(p.balance)}</b></div></div>`).join('')}
 if(v=='tx'){const ts=await api('/api/transactions');el.innerHTML=`
  <div class="card"><b>Yeni kayıt</b><select id="tt"><option value="income">Gelir</option><option value="expense">Gider</option></select>
  <select id="ts"><option value="is">İş</option><option value="kisisel">Kişisel</option></select>
  <input id="td" placeholder="Açıklama"><input id="ta" type="number" placeholder="Tutar $">
  <input id="tjob" type="number" placeholder="İş no (boş olabilir)">
  <label><input id="trec" type="checkbox" style="width:auto"> Müşteriden alınacak</label>
  <button onclick="addTx()">Kaydet</button></div>`+
  ts.slice(0,50).map(t=>`<div class="card"><div class="row"><span>${t.date} ${t.description}</span>
   <b class="${t.type=='income'?'pos':'neg'}">${t.type=='income'?'+':'-'}${fmt(t.amount)}</b></div></div>`).join('')}
 if(v=='rec'){const rs=await api('/api/recurring');el.innerHTML=`
  <div class="card"><b>Yeni tekrarlayan</b><input id="rn" placeholder="Ad (Windmill)">
  <input id="ra" type="number" placeholder="Tutar $"><input id="rd" type="date">
  <input id="ri" type="number" value="30" placeholder="Kaç günde bir">
  <button onclick="addRec()">Ekle</button></div>`+
  rs.map(r=>`<div class="card"><div class="row"><span>${r.name}</span><b>${r.next_due} ${fmt(r.amount)}</b></div>
   <button onclick="payRec(${r.id})">Ödendi işaretle</button></div>`).join('')}
 if(v=='debts'){const ds=await api('/api/debts');
  const tot=ds.reduce((a,d)=>a+Math.max(d.remaining,0),0);
  el.innerHTML=`
  <div class="card"><div class="mut">Toplam kalan borç</div><div class="big neg">${fmt(tot)}</div></div>
  <div class="card"><b>Yeni borç</b><input id="dc" placeholder="Kime (Fazlı, Canadian Tire)">
  <input id="dt" type="number" step="0.01" placeholder="Toplam borç $">
  <input id="dd" placeholder="Açıklama (opsiyonel)">
  <label class="mut">Vade (opsiyonel)</label><input id="ddue" type="date">
  <select id="dscope"><option value="kisisel">Kişisel</option><option value="is">İş</option></select>
  <button onclick="addDebt()">Borç ekle</button></div>`+
  ds.map(d=>`<div class="card"><b>${d.creditor}</b> <span class=mut>${d.status=='kapandi'?'kapandı':'açık'}${d.due_date?' · vade '+d.due_date:''}${d.overdue?' · GECİKMİŞ':''}</span>
   ${d.description?`<div class="mut">${d.description}</div>`:''}
   <div class="row"><span>Toplam / ödenen / kalan</span><b>${fmt(d.total)} / ${fmt(d.paid)} / ${fmt(d.remaining)}</b></div>
   ${d.remaining>0?`<input id="pay${d.id}" type="number" step="0.01" placeholder="Ödeme tutarı $">
   <button onclick="payDebt(${d.id})">Ödeme yap</button>`:''}
   ${d.payments.map(x=>`<div class="row"><span>${x.date} ödeme</span><span>${fmt(x.amount)}</span></div>`).join('')}
   </div>`).join('')}
}
async function quick(){await api('/api/quick','POST',{text:$('q').value});show('home')}
async function addJob(){await api('/api/jobs','POST',{title:$('jt').value,customer:$('jc').value,total:$('jtot').value});show('jobs')}
async function addTime(id){await api('/api/jobs/'+id+'/time','POST',{person_id:1,start:$('st'+id).value,end:$('en'+id).value});show('jobs')}
async function addPerson(){await api('/api/people','POST',{name:$('pn').value,role:$('pr').value,rate_type:$('prt').value,rate:$('prate').value});show('people')}
async function addTx(){await api('/api/transactions','POST',{type:$('tt').value,scope:$('ts').value,description:$('td').value,amount:$('ta').value,job_id:$('tjob').value||null,receivable:$('trec').checked});show('tx')}
async function addRec(){await api('/api/recurring','POST',{name:$('rn').value,amount:$('ra').value,next_due:$('rd').value,interval_days:$('ri').value});show('rec')}
async function payRec(id){await api('/api/recurring/'+id+'/paid','POST',{});show('rec')}
async function addDebt(){const r=await api('/api/debts','POST',{creditor:$('dc').value,total:$('dt').value,description:$('dd').value,due_date:$('ddue').value||null,scope:$('dscope').value});if(r.error)alert(r.error);show('debts')}
async function payDebt(id){const r=await api('/api/debts/'+id+'/pay','POST',{amount:$('pay'+id).value});if(r.error)alert(r.error);show('debts')}
api('/api/summary').then(s=>{if(!s.error){$('login').style.display='none';$('app').style.display='block';show('home')}})
</script></body></html>