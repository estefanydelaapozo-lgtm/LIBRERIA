<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Librería Marcapáginas</title>
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font:15px Figtree,system-ui,sans-serif;background:#f3f4f6;color:#111827}
h1{font-size:20px;font-weight:600;color:#1f2937;margin:0}h2{font-size:28px;margin:6px 0;color:#1f2937}h3{font-size:16px;margin:0 0 10px}
.w{max-width:1280px;margin:auto;padding:0 24px}nav{background:#fff;border-bottom:1px solid #f3f4f6}nav .w{display:flex;gap:28px;align-items:stretch;min-height:64px;flex-wrap:wrap}
.marca{align-self:center;font-weight:600;font-size:18px}nav a{display:flex;align-items:center;color:#6b7280;text-decoration:none;border-bottom:2px solid transparent;font-weight:500}
nav a.on{color:#111827;border-color:#6366f1}.quien{margin-left:auto;align-self:center;color:#6b7280}
header{background:#fff;box-shadow:0 1px 3px #0000001a}header .w{padding-top:22px;padding-bottom:22px}main.w{padding-top:40px;padding-bottom:40px}
.grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));margin-bottom:24px}
.card{background:#fff;border-radius:8px;padding:24px;box-shadow:0 1px 2px #0000000d;margin-bottom:16px}.stat{text-align:center;color:#6b7280;margin:0}
.tablero{display:flex;gap:14px;overflow-x:auto;align-items:flex-start}.col{min-width:220px;flex:1}.tablero .card{padding:16px}
.tapa{height:170px;border-radius:6px;background:#1f2937;color:#fff;padding:16px;display:flex;flex-direction:column;justify-content:space-between;font-weight:600;font-size:18px;margin-bottom:12px}
button,.btn{display:inline-block;font:600 12px Figtree,system-ui;text-transform:uppercase;letter-spacing:.1em;background:#1f2937;color:#fff;border:1px solid #1f2937;border-radius:6px;padding:9px 16px;cursor:pointer;margin:4px 4px 0 0}
button:hover{background:#374151}button.sec{background:#fff;color:#374151;border-color:#d1d5db}button:disabled{opacity:.4}
input,select{font:inherit;padding:9px 12px;border:1px solid #d1d5db;border-radius:6px;margin:4px 0;max-width:100%;background:#fff}:focus-visible{outline:2px solid #6366f1}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px}td,th{text-align:left;padding:14px;border-bottom:1px solid #f3f4f6}.scroll{overflow-x:auto}
.estado{background:#eef2ff;color:#4338ca;border-radius:20px;padding:3px 10px}.poco{color:#dc2626;font-weight:600}
.centro{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.centro .card{width:100%;max-width:420px;text-align:center}.centro input,.centro select,.centro button{width:100%}
#msg{position:fixed;bottom:18px;right:18px;background:#1f2937;color:#fff;padding:12px 18px;border-radius:8px}#msg:empty{display:none}
</style><link href="https://fonts.bunny.net/css?family=fraunces:600,700" rel="stylesheet">
<style>
body{background:#FBF6EC url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20width%3D%2790%27%20height%3D%2790%27%3E%3Cg%20fill%3D%27%23D9A441%27%20opacity%3D%27.18%27%3E%3Cpath%20d%3D%27M14%2010h10v22l-5-5-5%205z%27/%3E%3Ccircle%20cx%3D%2766%27%20cy%3D%2730%27%20r%3D%273%27/%3E%3Cpath%20d%3D%27M50%2062q9-6%2018%200%209-6%2018%200v14q-9-6-18%200-9-6-18%200z%27/%3E%3C/g%3E%3C/svg%3E");color:#2b2b2b}
h1,h2,h3,.marca,.tapa{font-family:Fraunces,Georgia,serif}
nav{background:#1F2A44;border-bottom:4px solid #D9A441}nav a{color:#d9d6e0}nav a.on{color:#D9A441;border-color:#D9A441}
.marca{color:#fff;display:flex;gap:10px;align-items:center}.marca:before,.hero:after,.centro .card:before{content:"";background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%20120%2090%27%3E%3Cpath%20d%3D%27M60%2020C45%208%2025%208%208%2014v62c17-6%2037-6%2052%206%2015-12%2035-12%2052-6V14C95%208%2075%208%2060%2020z%27%20fill%3D%27%23FBF6EC%27%20stroke%3D%27%23D9A441%27%20stroke-width%3D%274%27/%3E%3Cpath%20d%3D%27M18%2028q17-4%2032%203M18%2042q17-4%2032%203M18%2056q17-4%2032%203M102%2028q-17-4-32%203M102%2042q-17-4-32%203M102%2056q-17-4-32%203%27%20stroke%3D%27%231F2A44%27%20stroke-width%3D%272%27%20fill%3D%27none%27/%3E%3Cpath%20d%3D%27M55%2018h10v70l-5-8-5%208z%27%20fill%3D%27%238C2F39%27/%3E%3C/svg%3E") center/contain no-repeat}
.marca:before{width:34px;height:28px}.quien{color:#fff}
header{background:#8C2F39;box-shadow:none;position:relative}header h1{color:#fff;font-size:34px}header p{color:#f6dfb0;margin:4px 0 0}
.hero{display:flex;justify-content:space-between;align-items:center;gap:16px}.hero:after{width:150px;height:110px;flex:none}
header:after,footer:before{content:"";display:block;height:66px;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20width%3D%27125%27%20height%3D%2766%27%3E%3Crect%20x%3D%274%27%20y%3D%2710%27%20width%3D%2714%27%20height%3D%2750%27%20rx%3D%272%27%20fill%3D%27%238C2F39%27/%3E%3Cpath%20d%3D%27M4%2018h14M4%2052h14%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%2722%27%20y%3D%2720%27%20width%3D%2710%27%20height%3D%2740%27%20rx%3D%272%27%20fill%3D%27%23D9A441%27/%3E%3Cpath%20d%3D%27M22%2028h10M22%2052h10%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%2736%27%20y%3D%274%27%20width%3D%2718%27%20height%3D%2756%27%20rx%3D%272%27%20fill%3D%27%232F6F6A%27/%3E%3Cpath%20d%3D%27M36%2012h18M36%2052h18%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%2758%27%20y%3D%2724%27%20width%3D%2711%27%20height%3D%2736%27%20rx%3D%272%27%20fill%3D%27%23C8643C%27/%3E%3Cpath%20d%3D%27M58%2032h11M58%2052h11%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%2773%27%20y%3D%2714%27%20width%3D%2715%27%20height%3D%2746%27%20rx%3D%272%27%20fill%3D%27%231F2A44%27/%3E%3Cpath%20d%3D%27M73%2022h15M73%2052h15%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%2792%27%20y%3D%278%27%20width%3D%279%27%20height%3D%2752%27%20rx%3D%272%27%20fill%3D%27%238C2F39%27/%3E%3Cpath%20d%3D%27M92%2016h9M92%2052h9%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20x%3D%27105%27%20y%3D%2718%27%20width%3D%2716%27%20height%3D%2742%27%20rx%3D%272%27%20fill%3D%27%23D9A441%27/%3E%3Cpath%20d%3D%27M105%2026h16M105%2052h16%27%20stroke%3D%27%23FBF6EC%27/%3E%3Crect%20y%3D%2760%27%20width%3D%27125%27%20height%3D%276%27%20fill%3D%27%23D9A441%27/%3E%3C/svg%3E") repeat-x}
header:after{margin-bottom:-6px}
.card{border:1px solid #ecd9ae;border-top:5px solid #2F6F6A;border-radius:14px;box-shadow:0 8px 20px #1f2a4418}
.grid .card:nth-child(3n+2){border-top-color:#8C2F39}.grid .card:nth-child(3n){border-top-color:#D9A441}
.stat h2{font-size:48px;color:#8C2F39}
.tapa{height:220px;position:relative;border-radius:4px 12px 12px 4px;border-left:10px solid #0004;text-align:center;align-items:center;padding:26px 18px;box-shadow:5px 6px 0 #e8dcc0}
.tapa:before{content:"";position:absolute;inset:10px;border:2px double #f6dfb0}.tapa:after{content:"";width:60px;height:44px;order:1;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%20120%2090%27%3E%3Cpath%20d%3D%27M60%2020C45%208%2025%208%208%2014v62c17-6%2037-6%2052%206%2015-12%2035-12%2052-6V14C95%208%2075%208%2060%2020z%27%20fill%3D%27%23FBF6EC%27%20stroke%3D%27%23D9A441%27%20stroke-width%3D%274%27/%3E%3Cpath%20d%3D%27M18%2028q17-4%2032%203M18%2042q17-4%2032%203M18%2056q17-4%2032%203M102%2028q-17-4-32%203M102%2042q-17-4-32%203M102%2056q-17-4-32%203%27%20stroke%3D%27%231F2A44%27%20stroke-width%3D%272%27%20fill%3D%27none%27/%3E%3Cpath%20d%3D%27M55%2018h10v70l-5-8-5%208z%27%20fill%3D%27%238C2F39%27/%3E%3C/svg%3E") center/contain no-repeat}.tapa small{order:2}
.c0{background:#1F2A44}.c1{background:#8C2F39}.c2{background:#2F6F6A}.c3{background:#A64F2D}
button,.btn{background:#8C2F39;border-color:#8C2F39;border-radius:30px}button:hover{background:#6f222c}button.sec:hover{background:#f6ecd5}
button.sec{border-color:#D9A441;color:#1F2A44}
th{background:#1F2A44;color:#f6dfb0}table{overflow:hidden;box-shadow:0 8px 20px #1f2a4418}tr:nth-child(even) td{background:#fdf9f0}
.col{background:#ffffffaa;border-radius:14px;padding:10px;border-top:6px solid #D9A441}.estado{background:#f6ecd5;color:#8C2F39}
.centro{background:#1F2A44 url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20width%3D%2790%27%20height%3D%2790%27%3E%3Cg%20fill%3D%27%23D9A441%27%20opacity%3D%27.18%27%3E%3Cpath%20d%3D%27M14%2010h10v22l-5-5-5%205z%27/%3E%3Ccircle%20cx%3D%2766%27%20cy%3D%2730%27%20r%3D%273%27/%3E%3Cpath%20d%3D%27M50%2062q9-6%2018%200%209-6%2018%200v14q-9-6-18%200-9-6-18%200z%27/%3E%3C/g%3E%3C/svg%3E");flex-direction:column}.centro .card{border:3px solid #D9A441;padding:32px}.centro .card:before{display:block;height:110px}.centro h1{font-size:30px}
footer{text-align:center;margin-top:30px}footer p{background:#1F2A44;color:#f6dfb0;margin:0;padding:20px}
@media(max-width:600px){.hero:after{display:none}}
</style></head><body><div id="root"></div><div id="msg" role="status"></div>
<script>
let token, user, tienda = '', carrito = {}, libros = [], pedidos = [], claveCompra = null;
const uuid = () => Date.now().toString(36) + Math.random().toString(36).slice(2);
const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
const plata = n => '$' + Number(n).toFixed(2);
const flujo = {pendiente:['pagado','cancelado'],pagado:['preparando','cancelado'],preparando:['enviado'],enviado:['entregado']};
const verbo = {pagado:'Registrar pago',preparando:'Empezar a preparar',enviado:'Marcar enviado',entregado:'Marcar entregado',cancelado:'Cancelar'};
const columnas = {pendiente:'Por pagar',pagado:'Pagados',preparando:'Empacando',enviado:'En camino',entregado:'Entregados'};
const menus = {cliente:['inicio','catalogo','carrito','tablero','pedidos'],bodega:['inicio','tablero','pedidos','inventario'],admin:['inicio','tablero','pedidos','inventario','ventas','auditoria','metricas']};
const nombres = {inicio:'Dashboard',catalogo:'Catálogo',carrito:'Carrito',tablero:'Tablero',pedidos:'Pedidos',inventario:'Inventario',ventas:'Ventas',auditoria:'Auditoría',metricas:'Latencia'};
const frases = {inicio:'Tu librería de un vistazo.',catalogo:'Elige tu próxima historia.',carrito:'Los libros que te llevas.',tablero:'Sigue cada pedido hasta la puerta.',pedidos:'El historial de compras.',inventario:'Lo que hay en los estantes.',ventas:'Los libros que más salen.',auditoria:'Quién hizo qué y cuándo.',metricas:'Qué tan rápido responde la tienda.'};
const avisar = t => { $('msg').textContent = t; clearTimeout(window.t); window.t = setTimeout(()=>$('msg').textContent='', 3500); };

async function api(url, method='GET', body, clave) {
  const r = await fetch('/api/'+url, {method, headers:{'Content-Type':'application/json',Accept:'application/json',...(token&&{Authorization:'Bearer '+token}), ...(clave&&{'Idempotency-Key':clave})}, body:body&&JSON.stringify(body)});
  const d = await r.json().catch(()=>({}));
  if (!r.ok) { avisar(d.message || 'No se pudo completar'); throw d; }
  return d;
}
const centro = h => $('root').innerHTML = `<div class="centro"><div class="card">${h}</div></div>`;
function bienvenida() {
  centro(`<h1>Librerías en línea</h1><p>Pide tus libros y sigue tu envío.</p><button onclick="pantallaLogin()">Iniciar sesión</button><button class="sec" onclick="pantallaRegistro()">Crear cuenta</button>`);
}
function pantallaLogin() {
  centro(`<h1>Iniciar sesión</h1><input id="email" type="email" value="cliente@demo.com" aria-label="Correo"><input id="pass" type="password" value="password" aria-label="Contraseña"><button onclick="entrar()">Entrar</button><button class="sec" onclick="bienvenida()">Volver</button>`);
}
async function pantallaRegistro() {
  const l = await api('librerias');
  centro(`<h1>Crear cuenta</h1><select id="lib" aria-label="Librería">${l.map(t=>`<option value="${t.slug}">${esc(t.nombre)}</option>`).join('')}</select><input id="nom" placeholder="Nombre"><input id="email" type="email" placeholder="Correo"><input id="pass" type="password" placeholder="Contraseña (mínimo 8)"><button onclick="registrar()">Registrarme</button><button class="sec" onclick="bienvenida()">Volver</button>`);
}
async function registrar() {
  await api('registro','POST',{libreria:$('lib').value,name:$('nom').value,email:$('email').value,password:$('pass').value});
  entrar();
}
async function entrar() {
  ({token, user, libreria: tienda} = await api('login','POST',{email:$('email').value,password:$('pass').value}));
  carrito = {}; claveCompra = null; location.hash = menus[user.role][0]; pintar();
}
async function salir() { await api('logout','POST').catch(()=>{}); token = user = null; location.hash=''; bienvenida(); }

const boton = o => (flujo[o.status]||[]).filter(e=>user.role!=='cliente'||['pagado','cancelado'].includes(e))
  .map(e=>e==='pagado' ? `<select id="m${o.id}" aria-label="Método de pago"><option>tarjeta</option><option>transferencia</option><option>efectivo</option></select> <button onclick="pagar(${o.id})">${verbo[e]}</button>` : `<button class="${e==='cancelado'?'sec':''}" onclick="mover(${o.id},'${e}')">${verbo[e]}</button>`).join('')
  + (o.payment ? `<button class="sec" onclick="factura(${o.id})">Factura PDF</button>` : '');
const detalle = o => o.items.map(i=>`${i.cantidad} × ${esc(i.product.nombre)}`).join('<br>');
const tabla = (cab, filas) => `<div class="scroll"><table><tr>${cab.map(c=>`<th>${c}</th>`).join('')}</tr>${filas.join('')}</table></div>`;
const tapa = (p, i) => `<div class="tapa c${i%4}"><span>${esc(p.nombre)}</span><small>${esc(p.autor)}</small></div>`;

const vistas = {
  inicio: () => `<div class="card">Has iniciado sesión como ${esc(user.role)}.</div><div class="grid">${[[libros.length,'Libros'],[pedidos.length,'Pedidos'],[pedidos.filter(o=>o.status==='entregado').length,'Entregados']].map(([n,t])=>`<div class="card stat"><h2>${n}</h2>${t}</div>`).join('')}</div><div class="card"><button onclick="location.hash='${user.role==='cliente'?'catalogo':'tablero'}'">${user.role==='cliente'?'Ir al catálogo':'Ir al tablero'}</button></div>`,
  catalogo: () => `<div class="grid">${libros.map((p,i)=>`<div class="card">${tapa(p,i)}<b>${plata(p.precio)}</b> <span class="${p.stock<5?'poco':''}">${p.stock} disponibles</span><br><button ${p.stock?'':'disabled'} onclick="agregar(${p.id})">Agregar al carrito</button></div>`).join('')}</div>`,
  carrito: () => { const l = libros.filter(p=>carrito[p.id]);
    return l.length ? tabla(['Libro','Cantidad','Subtotal',''], l.map(p=>`<tr><td>${esc(p.nombre)}</td><td><input type="number" min="1" value="${carrito[p.id]}" onchange="carrito[${p.id}]=Math.max(1,parseInt(this.value)||1);pintar()" style="width:80px"></td><td>${plata(p.precio*carrito[p.id])}</td><td><button class="sec" onclick="delete carrito[${p.id}];pintar()">Quitar</button></td></tr>`))
      + `<h2>Total ${plata(l.reduce((s,p)=>s+p.precio*carrito[p.id],0))}</h2><button onclick="comprar()">Confirmar pedido</button>` : '<p>Tu carrito está vacío. <a href="#catalogo">Ver el catálogo</a></p>'; },
  tablero: () => `<div class="tablero">${Object.entries(columnas).map(([e,t])=>{const l=pedidos.filter(o=>o.status===e);
    return `<section class="col"><h3>${t} (${l.length})</h3>${l.map(o=>`<div class="card"><b>Pedido #${o.id}</b><br><small>${esc(o.user.name)}, ${new Date(o.created_at).toLocaleTimeString('es',{hour:'2-digit',minute:'2-digit'})}</small><p>${detalle(o)}</p><b>${plata(o.total)}</b><br>${boton(o)}</div>`).join('')}</section>`}).join('')}</div>`,
  pedidos: () => pedidos.length ? tabla(['N.º','Cliente','Libros','Total','Estado','Acciones'], pedidos.map(o=>`<tr><td>${o.id}</td><td>${esc(o.user.name)}</td><td>${detalle(o)}</td><td>${plata(o.total)}</td><td><span class="estado">${o.status}</span></td><td>${boton(o)}</td></tr>`)) : '<p>Aún no hay pedidos.</p>',
  inventario: async () => (user.role==='admin' ? `<div class="card"><h3>Nuevo libro</h3><input id="n" placeholder="Título"> <input id="a" placeholder="Autor"> <input id="p" type="number" step="0.01" placeholder="Precio"> <input id="s" type="number" placeholder="Stock"> <button onclick="nuevoLibro()">Guardar libro</button></div>` : '')
    + tabla(['Título','Autor','Precio','Stock',''], libros.map(p=>`<tr><td>${esc(p.nombre)}</td><td>${esc(p.autor)}</td><td>${plata(p.precio)}</td><td class="${p.stock<5?'poco':''}">${p.stock}</td><td><button onclick="reponer(${p.id})">Reponer 5</button></td></tr>`))
    + '<h3>Movimientos recientes</h3>' + tabla(['Fecha','Libro','Tipo','Cantidad','Stock'], (await api('inventario/movimientos')).map(m=>`<tr><td>${new Date(m.created_at).toLocaleString('es')}</td><td>${esc(m.product.nombre)}</td><td>${m.tipo}</td><td>${m.cantidad}</td><td>${m.stock_resultante}</td></tr>`)),
  metricas: async () => tabla(['Ruta','Peticiones','Promedio ms','Máximo ms'], (await api('metricas')).map(m=>`<tr><td>${esc(m.ruta)}</td><td>${m.peticiones}</td><td>${m.promedio_ms}</td><td>${m.max_ms}</td></tr>`)),
  ventas: () => { const v = pedidos.filter(o=>!['pendiente','cancelado'].includes(o.status)), u = {};
    v.forEach(o=>o.items.forEach(i=>u[i.product.nombre]=(u[i.product.nombre]||0)+i.cantidad));
    return `<div class="grid"><div class="card">Ingresos<h2>${plata(v.reduce((s,o)=>s+Number(o.total),0))}</h2></div><div class="card">Pedidos pagados<h2>${v.length}</h2></div></div><h3>Libros vendidos</h3>` + tabla(['Libro','Unidades'], Object.entries(u).sort((a,b)=>b[1]-a[1]).map(([n,c])=>`<tr><td>${esc(n)}</td><td>${c}</td></tr>`)); },
  auditoria: async () => tabla(['Fecha','Pedido','Acción','Detalle'], (await api('auditoria')).map(a=>`<tr><td>${new Date(a.created_at).toLocaleString('es')}</td><td>${a.order_id??''}</td><td>${esc(a.accion.replaceAll('_',' '))}</td><td>${esc(Object.entries(a.detalle).map(x=>x.join(': ')).join(', '))}</td></tr>`))
};
async function pintar() {
  if (!user) return bienvenida();
  let v = location.hash.slice(1); if (!menus[user.role].includes(v)) v = menus[user.role][0];
  [libros, pedidos] = await Promise.all([api('productos'), api('pedidos')]);
  const html = await vistas[v]();
  const n = Object.values(carrito).reduce((a,b)=>a+b,0);
  $('root').innerHTML = `<nav><div class="w"><span class="marca">${esc(tienda)}</span>
    ${menus[user.role].map(m=>`<a href="#${m}" class="${m===v?'on':''}">${nombres[m]}${m==='carrito'&&n?` (${n})`:''}</a>`).join('')}
    <span class="quien">${esc(user.name)} <button class="sec" onclick="salir()">Salir</button></span></div></nav>
    <header><div class="w hero"><div><h1>${nombres[v]}</h1><p>${frases[v]}</p></div></div></header><main class="w">${html}</main><footer><p>${esc(tienda)}. Historias que se quedan contigo.</p></footer>`;
}
const agregar = id => { carrito[id]=(carrito[id]||0)+1; avisar('Agregado al carrito'); pintar(); };
async function comprar() {
  const items = Object.entries(carrito).map(([id,c])=>({product_id:+id,cantidad:c}));
  const firma = JSON.stringify(items);
  if (claveCompra?.firma !== firma) claveCompra = {firma, k: uuid()}; // un reintento reutiliza la clave
  await api('pedidos','POST',{items}, claveCompra.k);
  carrito = {}; claveCompra = null; avisar('Pedido creado'); location.hash = 'tablero';
}
async function mover(id,estado) { await api(`pedidos/${id}/estado`,'PATCH',{estado}).finally(pintar); avisar('Pedido actualizado'); }
async function pagar(id) { await api(`pedidos/${id}/pago`,'POST',{metodo:$('m'+id).value}, `pago-${id}-${$('m'+id).value}`).finally(pintar); avisar('Pago registrado'); }
async function factura(id) {
  const r = await fetch(`/api/pedidos/${id}/factura`, {headers:{Authorization:'Bearer '+token}});
  if (!r.ok) return avisar('No se pudo descargar');
  const a = document.createElement('a'); a.href = URL.createObjectURL(await r.blob()); a.download = `comprobante-${id}.pdf`; a.click(); URL.revokeObjectURL(a.href);
}
async function reponer(id) { await api(`productos/${id}/stock`,'PATCH',{cantidad:5}); avisar('Stock repuesto'); pintar(); }
async function nuevoLibro() { await api('productos','POST',{nombre:$('n').value,autor:$('a').value,precio:$('p').value,stock:$('s').value}); avisar('Libro guardado'); pintar(); }
onhashchange = () => user && pintar();
bienvenida();
</script></body></html>
