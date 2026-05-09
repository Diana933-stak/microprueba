import { apiFetch } from './api.js';

const statsEl = document.getElementById('stats');
const sprintsTable = document.getElementById('sprintsTable');
const retroList = document.getElementById('retroList');

async function loadStats(){const s=await apiFetch('/retrospectives/statistics');statsEl.innerHTML=Object.entries(s).map(([k,v])=>`<div class='col-md-3'><div class='card stat-card'><div class='card-body'><small>${k}</small><h3>${v}</h3></div></div></div>`).join('');}
async function loadSprints(){const rows=await apiFetch('/sprints');sprintsTable.innerHTML=rows.map(r=>`<tr><td>${r.id}</td><td>${r.nombre}</td><td>${r.fecha_inicio}</td><td>${r.fecha_fin}</td><td><button class='btn btn-sm btn-danger' data-del='${r.id}'>Eliminar</button></td></tr>`).join('');}

sprintsTable.addEventListener('click', async (e)=>{if(e.target.dataset.del){await apiFetch(`/sprints/${e.target.dataset.del}`,{method:'DELETE'});await loadSprints();await loadStats();}});

document.getElementById('sprintForm').addEventListener('submit', async (e)=>{e.preventDefault();const payload={nombre:nombre.value,fecha_inicio:fecha_inicio.value,fecha_fin:fecha_fin.value};await apiFetch('/sprints',{method:'POST',body:JSON.stringify(payload)});e.target.reset();Swal.fire('Guardado','Sprint creado','success');await loadSprints();await loadStats();});

document.getElementById('retroForm').addEventListener('submit', async (e)=>{e.preventDefault();const payload={sprint_id:retro_sprint_id.value,categoria:categoria.value,descripcion:descripcion.value};await apiFetch('/retrospectives',{method:'POST',body:JSON.stringify(payload)});e.target.reset();Swal.fire('Guardado','Retrospectiva registrada','success');await loadStats();});

document.getElementById('loadPending').addEventListener('click', async ()=>{const p=await apiFetch('/retrospectives/pending-actions');retroList.innerHTML=p.map(i=>`<li class='list-group-item d-flex justify-content-between'>${i.descripcion}<button class='btn btn-sm btn-outline-success' data-complete='${i.id}'>Cumplida</button></li>`).join('');});

retroList.addEventListener('click', async (e)=>{if(e.target.dataset.complete){await apiFetch(`/retrospectives/${e.target.dataset.complete}/complete`,{method:'PATCH'});e.target.closest('li').remove();await loadStats();}});

await loadStats();
await loadSprints();
