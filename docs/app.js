const nouns = {
  animaux:'un animal', especes:'une espèce', enclos:'un enclos', zones:'une zone',
  soins:'un soin', nourritures:'un repas', reparations:'une réparation', organismes:'un organisme',
  fonctions:'une fonction', occupations:'une affectation', boutiques:'une boutique',
  chiffres:'un chiffre d’affaires', travailleurs:'une affectation', visiteurs:'un visiteur',
  parrainages:'un parrainage', niveaux:'un niveau', prestations:'une prestation', acces:'une association',
  compatibilites:'une compatibilité', particularites:'une particularité', particularitesEnclos:'une association',
  parents:'une relation', animauxExternes:'un animal externe', parentsExternes:'une relation',
  remplacements:'un remplacement', affectations:'une affectation', specialistes:'un spécialiste'
};
const sectionImages = {
  animaux:'dashboard-zoo1.jpeg', soins:'soins-et-nouritures.jpeg',
  habitats:'Nature.jpeg', personnel:'personnels.jpeg',
  boutiques:'dashboard-money.jpeg', reparations:'reparations.png',
  visiteurs:'parrainage2.png', familles:'felins.png'
};
const groups = [
  {id:'accueil', label:'Vue d’ensemble', icon:'V'},
  {id:'animaux', label:'Animaux', icon:'A', lists:['animaux']},
  {id:'soins', label:'Soins et nourriture', icon:'S', lists:['soins','nourritures']},
  {id:'habitats', label:'Espèces et enclos', icon:'E', lists:['especes','enclos','zones','compatibilites','particularites','particularitesEnclos']},
  {id:'personnel', label:'Personnels', icon:'P', lists:['personnels','fonctions','occupations','affectations','specialistes','remplacements']},
  {id:'boutiques', label:'Boutiques et recettes', icon:'B', lists:['boutiques','chiffres','travailleurs']},
  {id:'reparations', label:'Réparations', icon:'R', lists:['reparations','organismes']},
  {id:'visiteurs', label:'Visiteurs et parrainages', icon:'P', lists:['visiteurs','parrainages','niveaux','prestations','acces']},
  {id:'familles', label:'Familles des animaux', icon:'F', lists:['parents','parentsExternes','animauxExternes']},
  {id:'galerie', label:'Galerie visiteurs', icon:'G'}
];
const $ = selector => document.querySelector(selector);
const content = $('#content');
const nav = $('#navigation');
const storageKey = 'zooland-php-demo-v1';
let state, group = 'accueil', list = '', query = '', page = 1, editing = null, confirmAction = null;
let sequence = 0;
const pending = new Map();
const worker = new Worker(new URL('./live/php-worker.js', import.meta.url), {type:'module'});
function send(message) {
  const id = ++sequence;
  return new Promise((resolve,reject) => {
    pending.set(id,{resolve,reject});
    worker.postMessage({...message,id});
  });
}
worker.onmessage = ({data}) => {
  const p = pending.get(data.id);
  if (!p) return;
  pending.delete(data.id);
  if (data.error) p.reject(new Error(data.error)); else p.resolve(data);
};
worker.onerror = () => {
  for (const p of pending.values()) p.reject(new Error('Le moteur PHP n’a pas pu démarrer.'));
  pending.clear();
};
function node(tag, text, cls) {
  const n = document.createElement(tag);
  if (text !== undefined && text !== null) n.textContent = String(text);
  if (cls) n.className = cls;
  return n;
}
function button(text, cls, action) {
  const b = node('button',text,cls);
  b.type = 'button';
  b.addEventListener('click',action);
  return b;
}
function notice(text) {
  const n = $('#notice');
  n.textContent = text;
  n.hidden = !text;
}
function stored() {
  try { return localStorage.getItem(storageKey); } catch { return null; }
}
function persist(value) {
  try { localStorage.setItem(storageKey,value); return true; } catch { return false; }
}
function forget() { try { localStorage.removeItem(storageKey); } catch {} }
function normal(value) {
  return String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
}
function field(resource,name) { return state.catalog[resource].fields.find(f=>f.name===name); }
function labelFor(resource,row) {
  if (!row) return '—';
  const c = state.catalog[resource];
  const cols = c.display || c.key;
  return cols.map(k=>row[k]).filter(v=>v!==null && v!==undefined && v!=='').join(' ') || '—';
}
function display(resource,name,value) {
  if (value === null || value === undefined || value === '') return '—';
  const f = field(resource,name);
  if (f?.ref) {
    const key = state.catalog[f.ref].key[0];
    const row = state.rows[f.ref].find(r=>String(r[key])===String(value));
    return row ? labelFor(f.ref,row) : String(value);
  }
  if (f?.type === 'number' && typeof value === 'number') return value.toLocaleString('fr-FR');
  if (f?.type === 'date' && /^\d{4}-\d{2}-\d{2}/.test(String(value))) {
    const [y,m,d] = String(value).slice(0,10).split('-');
    return d + '/' + m + '/' + y;
  }
  return String(value);
}
function rowKey(resource,row) {
  return Object.fromEntries(state.catalog[resource].key.map(k=>[k,row[k] ?? null]));
}
function navRender() {
  nav.replaceChildren();
  for (const g of groups) {
    const b = button('', 'nav-button', ()=>go(g.id));
    b.append(node('span',g.icon,'nav-icon'),node('span',g.label));
    if (g.id===group) b.setAttribute('aria-current','page');
    nav.append(b);
  }
}
function go(id, chosen) {
  const g = groups.find(x=>x.id===id) || groups[0];
  group = g.id;
  list = chosen || g.lists?.[0] || '';
  query = ''; page = 1;
  if (location.hash.slice(1) !== group) location.hash = group;
  if (state) render();
}
function route() {
  const id = location.hash.slice(1) || 'accueil';
  if (id !== group || (!list && groups.find(g=>g.id===id)?.lists)) go(id);
}
window.addEventListener('hashchange',route);
function section(title, subtitle) {
  const el = node('div',null,'section-head');
  el.append(node('h2',title));
  if (subtitle) el.append(node('p',subtitle,'muted'));
  return el;
}
function home() {
  const hero = node('section',null,'hero');
  hero.append(node('p','Projet universitaire · PHP et SQL','eyebrow'),
    node('h1','Bienvenue à Zooland'),
    node('p','Consulte les animaux, suis les soins et découvre comment les différentes activités du zoo sont organisées.'));
  content.append(hero,section('Vue d’ensemble du zoo'));
  const stats = node('div',null,'stats');
  for (const [resource,title] of [['animaux','Animaux'],['especes','Espèces'],['personnels','Personnels'],['parrainages','Parrainages']]) {
    const card = node('div',null,'stat');
    card.append(node('strong',state.rows[resource].length),node('span',title));
    stats.append(card);
  }
  content.append(stats,section('Explorer le projet','Choisis une partie du zoo pour consulter ou modifier les données de démonstration.'));
  const features = node('div',null,'feature-grid');
  const descriptions = [
    ['animaux','Les fiches des animaux, leur espèce et leur enclos.'],
    ['soins','Les soins et les doses de nourriture par animal.'],
    ['habitats','Les zones, les enclos et les espèces compatibles.'],
    ['personnel','Les fonctions et les affectations du personnel.'],
    ['boutiques','Les boutiques et leur chiffre d’affaires.'],
    ['reparations','Le suivi des réparations des enclos.'],
    ['visiteurs','Les visiteurs et les niveaux de parrainage.'],
    ['familles','Les liens de parenté entre les animaux.']
  ];
  for (const [id,desc] of descriptions) {
    const g = groups.find(x=>x.id===id);
    const card = button('','feature',()=>go(id));
    card.append(node('h3',g.label),node('p',desc),node('span','Ouvrir →','open'));
    features.append(card);
  }
  content.append(features);
}
function listPage(g) {
  const c = state.catalog[list];
  const head = node('div',null,'page-head with-cover');
  const intro = node('div');
  intro.append(node('p',g.label,'eyebrow'),node('h1',c.title));
  if (g.id==='animaux') intro.append(node('p','Consulte les fiches et ouvre un animal pour voir ses soins, son alimentation et sa famille.','muted'));
  const cover = node('img',null,'page-cover'+(list==='parrainages'?' poster':''));
  cover.src='./images/'+(list==='parrainages'?'parrainage.png':sectionImages[g.id]);
  cover.alt=''; cover.decoding='async';
  head.append(intro,cover);
  content.append(head);
  if (g.lists.length > 1) {
    const tabs = node('div',null,'tabs');
    for (const name of g.lists) {
      const t = button(state.catalog[name].title,'tab',()=>go(g.id,name));
      t.setAttribute('aria-selected',String(name===list));
      tabs.append(t);
    }
    content.append(tabs);
  }
  const toolbar = node('div',null,'toolbar');
  const search = node('input',null,'search');
  search.type='search';
  search.placeholder='Rechercher dans cette liste';
  search.setAttribute('aria-label','Rechercher dans cette liste');
  search.value=query;
  search.addEventListener('input',()=>{query=search.value;page=1;renderTable();});
  toolbar.append(search);
  if (!c.readOnly) toolbar.append(button('Ajouter '+(nouns[list] || c.singular),'primary',()=>openEditor(list,null)));
  content.append(toolbar,node('div',null,'table-area'));
  renderTable();
}
function renderTable() {
  const target = $('.table-area');
  if (!target || !state.catalog[list]) return;
  target.replaceChildren();
  const c = state.catalog[list];
  const all = state.rows[list].filter(row=>!query || c.fields.some(f=>normal(display(list,f.name,row[f.name])).includes(normal(query))));
  const pageSize = 12;
  const pages = Math.max(1,Math.ceil(all.length/pageSize));
  page = Math.min(page,pages);
  const wrap = node('div',null,'table-wrap');
  const table = node('table');
  const thead = node('thead'), tr = node('tr');
  for (const name of c.show) tr.append(node('th',field(list,name)?.label || name));
  tr.append(node('th','Actions')); thead.append(tr); table.append(thead);
  const tbody = node('tbody');
  for (const row of all.slice((page-1)*pageSize,page*pageSize)) {
    const line = node('tr');
    for (const name of c.show) line.append(node('td',display(list,name,row[name])));
    const actions = node('div',null,'row-actions');
    const resource = list;
    if (resource==='animaux') actions.append(button('Fiche','small',()=>animalDetail(row)));
    if (!c.readOnly) {
      actions.append(button('Modifier','small',()=>openEditor(resource,row)));
      actions.append(button('Retirer','small',()=>ask('Retirer cette fiche ?','Cette modification concerne uniquement ta démonstration locale.',()=>remove(resource,row))));
    } else actions.append(button('Détails','small',()=>showDetails(resource,row)));
    const td = node('td'); td.append(actions); line.append(td); tbody.append(line);
  }
  table.append(tbody); wrap.append(table); target.append(wrap);
  if (!all.length) target.append(node('p','Aucun résultat pour cette recherche.','empty'));
  const pager = node('div',null,'pager');
  const prev = button('Précédent','small',()=>{page--;renderTable();});
  const next = button('Suivant','small',()=>{page++;renderTable();});
  prev.disabled=page<=1; next.disabled=page>=pages;
  pager.append(prev,node('span',all.length+' résultat'+(all.length>1?'s':'')+' · '+page+' / '+pages),next);
  target.append(pager);
}
function openEditor(resource,row,defaults={}) {
  const c = state.catalog[resource];
  editing = {resource, key:row ? rowKey(resource,row) : null};
  $('#edit-title').textContent = (row?'Modifier ':'Ajouter ')+(nouns[resource] || c.singular);
  $('#edit-error').hidden=true;
  const box = $('#edit-fields'); box.replaceChildren();
  for (const f of c.fields) {
    if (f.auto) continue;
    const label = node('label',f.label);
    let input;
    if (f.ref) {
      input = node('select');
      const empty = node('option',f.optional?'Aucun':'Choisir…'); empty.value=''; input.append(empty);
      const ref = state.catalog[f.ref], key=ref.key[0];
      const choices = [...state.rows[f.ref]].sort((a,b)=>labelFor(f.ref,a).localeCompare(labelFor(f.ref,b),'fr'));
      for (const item of choices) {
        const option=node('option',labelFor(f.ref,item)); option.value=String(item[key]); input.append(option);
      }
    } else {
      input=node('input'); input.type=f.type==='number'?'number':f.type==='date'?'date':'text';
      if (f.type==='number') input.step='any';
    }
    input.name=f.name; input.required=!f.optional;
    const value = row?.[f.name] ?? defaults[f.name] ?? '';
    input.value=String(value);
    label.append(input); box.append(label);
  }
  $('#editor').showModal();
}
async function update(request) {
  const answer = await send({type:'request',request});
  if (!answer.state?.ok) throw new Error(answer.state?.message || 'La modification n’a pas abouti.');
  state=answer.state;
  if (answer.saved && !persist(answer.saved)) notice('Les changements resteront disponibles pendant cette visite.');
  else notice('');
  render();
}
$('#edit-form').addEventListener('submit',async event=>{
  event.preventDefault();
  const values = Object.fromEntries(new FormData(event.currentTarget));
  const submit = event.currentTarget.querySelector('[type=submit]');
  submit.disabled=true;
  try {
    await update({action:'save',resource:editing.resource,key:editing.key,values});
    $('#editor').close();
  } catch (e) {
    $('#edit-error').textContent=e.message; $('#edit-error').hidden=false;
  } finally { submit.disabled=false; }
});
async function remove(resource,row) {
  try { await update({action:'delete',resource,key:rowKey(resource,row)}); }
  catch(e) { notice(e.message); }
}
function ask(title,text,action) {
  $('#confirm-title').textContent=title;
  $('#confirm-text').textContent=text;
  confirmAction=action;
  $('#confirm').showModal();
}
$('#confirm-action').addEventListener('click',()=>{
  const action=confirmAction; confirmAction=null; $('#confirm').close(); if(action) action();
});
for (const b of document.querySelectorAll('[data-close]')) {
  b.addEventListener('click',()=>document.getElementById(b.dataset.close).close());
}
function showDetails(resource,row) {
  $('#detail-title').textContent=labelFor(resource,row);
  const box=$('#detail-content'); box.replaceChildren();
  const dl=node('dl',null,'details-list');
  for (const f of state.catalog[resource].fields) {
    dl.append(node('dt',f.label),node('dd',display(resource,f.name,row[f.name])));
  }
  box.append(dl);
  $('#details').showModal();
}
function animalDetail(row) {
  $('#detail-title').textContent='Fiche de '+row.nom_an;
  const box=$('#detail-content'); box.replaceChildren();
  const dl=node('dl',null,'details-list');
  for (const f of state.catalog.animaux.fields) {
    if (!f.auto) dl.append(node('dt',f.label),node('dd',display('animaux',f.name,row[f.name])));
  }
  box.append(dl);
  for (const [resource,title,idField] of [['soins','Soins','id_animal'],['nourritures','Nourriture','id_animal'],['parrainages','Parrainages','id_animal'],['parents','Parents internes','id_enfant'],['parentsExternes','Parents externes','id_enfant']]) {
    const panel=node('section',null,'panel');
    panel.append(node('h3',title));
    const items=state.rows[resource].filter(r=>r[idField]===row.id_animal);
    if (!items.length) panel.append(node('p','Aucun élément enregistré.','muted'));
    else {
      const ul=node('ul');
      for (const item of items) {
        const text=state.catalog[resource].show.filter(n=>n!==idField).map(n=>display(resource,n,item[n])).join(' · ');
        ul.append(node('li',text));
      }
      panel.append(ul);
    }
    if (resource==='soins' || resource==='nourritures') {
      panel.append(button('Ajouter', 'small',()=>{
        $('#details').close(); openEditor(resource,null,{id_animal:row.id_animal});
      }));
    }
    box.append(panel);
  }
  $('#details').showModal();
}
function imageFor(name) {
  const n=normal(name);
  if (/tigre/.test(n)) return './images/home-hero.png';
  if (/lion|panthere|guepard|leopard|felin/.test(n)) return './images/felins.png';
  if (/ours/.test(n)) return './images/dashboard-zoo1.jpeg';
  if (/singe|chimpanz|gorille|orang|macaque|primate/.test(n)) return './images/primates.png';
  if (/aigle|faucon|vautour|rapace/.test(n)) return './images/rapaces.png';
  if (/otarie|phoque|dauphin|aquat|requin/.test(n)) return './images/aquatiques.png';
  return './images/Nature.jpeg';
}
function gallery() {
  const head=node('div',null,'page-head');
  head.append(node('p','Côté visiteurs','eyebrow'),node('h1','Galerie des animaux'),node('p','Découvre les animaux et leur espèce.','muted'));
  content.append(head);
  const grid=node('div',null,'gallery');
  for (const a of state.rows.animaux) {
    const species=state.rows.especes.find(s=>s.id_esp===a.id_esp);
    const card=node('article',null,'animal-card');
    const img=node('img');img.src=imageFor(species?.nom_usuel);img.alt='Illustration du zoo';img.loading='lazy';
    const body=node('div');
    body.append(node('h3',a.nom_an),node('p',species?.nom_usuel || 'Espèce'),button('Voir la fiche','small',()=>animalDetail(a)));
    card.append(img,body); grid.append(card);
  }
  const illustrations = node('div',null,'gallery');
  for (const [file,title] of [
    ['home-hero.png','Tigre'], ['felins.png','Félins'], ['primates.png','Primates'],
    ['rapaces.png','Rapaces'], ['aquatiques.png','Animaux aquatiques']
  ]) {
    const card=node('article',null,'animal-card');
    const img=node('img'); img.src='./images/'+file; img.alt=''; img.loading='lazy';
    const caption=node('div'); caption.append(node('h3',title));
    card.append(img,caption); illustrations.append(card);
  }
  content.append(section('Illustrations du zoo'),illustrations,section('Fiches des animaux'),grid);
}
function render() {
  if (!state) return;
  navRender(); content.replaceChildren(); content.hidden=false; $('#loading').hidden=true;
  const g=groups.find(x=>x.id===group) || groups[0];
  if (g.id==='accueil') home();
  else if (g.id==='galerie') gallery();
  else listPage(g);
}
$('#reset').addEventListener('click',()=>ask('Repartir des données initiales ?','Les modifications faites dans ce navigateur seront effacées.',async()=>{
  try {
    const r=await send({type:'reset'});
    if (!r.state?.ok) throw new Error(r.state?.message || 'Réinitialisation impossible.');
    forget(); state=r.state; notice('Les données initiales ont été restaurées.'); go('accueil');
  } catch(e) { notice(e.message); }
}));
async function start() {
  try {
    const r=await send({type:'init',saved:stored()});
    if (!r.state?.ok) throw new Error(r.state?.message || 'La base ne répond pas.');
    state=r.state;
    const id=location.hash.slice(1) || 'accueil';
    go(id);
  } catch(e) {
    const box=$('#loading');
    box.replaceChildren(node('h1','Zooland ne s’est pas chargé'),node('p',e.message),button('Réessayer','primary',()=>location.reload()));
  }
}
navRender();
start();
