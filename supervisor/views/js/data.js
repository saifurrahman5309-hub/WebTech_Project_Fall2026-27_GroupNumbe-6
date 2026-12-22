const url='../../controller/api.php';
export async function save(action, fields){const r=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':document.querySelector('meta[name=csrf-token]').content},body:JSON.stringify({action,...fields})});const d=await r.json();if(!r.ok)throw Error(d.error||'Request failed');return d;}
export function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
let data;try{const r=await fetch(url);data=await r.json();if(!r.ok)throw Error(data.error);}catch(e){document.getElementById('pageContent').textContent='Unable to load database. Import database.sql and start MySQL. '+e.message;throw e;}
export const {trips,buses,ticketCheckers,complaints,maintenanceRequests,profile}=data;
