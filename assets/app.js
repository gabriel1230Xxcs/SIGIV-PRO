(() => {
 const select=document.getElementById('productSelect');
 const add=document.getElementById('addProduct');
 if(!select||!add)return;
 const cart=new Map(); const rows=document.getElementById('cartRows');
 const fmt=n=>'RD$ '+Number(n).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
 function render(){
  rows.innerHTML='';let subtotal=0;
  if(!cart.size){rows.innerHTML='<tr><td colspan="5" class="empty">El carrito está vacío.</td></tr>';}
  cart.forEach((item,id)=>{const line=item.price*item.qty;subtotal+=line;const tr=document.createElement('tr');tr.innerHTML=`<td>${item.name}<small style="display:block;color:#95a0b1">${item.stock} disponibles</small></td><td><input aria-label="Cantidad" type="number" min="1" max="${item.stock}" value="${item.qty}" data-qty="${id}" style="width:65px;padding:6px"></td><td>${fmt(item.price)}</td><td>${fmt(line)}</td><td><button type="button" data-remove="${id}" class="action-link danger-text">×</button></td>`;rows.appendChild(tr);});
  const discount=Math.max(0,Number(document.getElementById('discount').value||0));
  document.getElementById('subtotalText').textContent=fmt(subtotal);document.getElementById('discountText').textContent=fmt(discount);document.getElementById('totalText').textContent=fmt(Math.max(0,subtotal-discount));
  document.getElementById('itemsJson').value=JSON.stringify([...cart].map(([id,v])=>({id:Number(id),qty:v.qty})));
 }
 add.addEventListener('click',()=>{const opt=select.selectedOptions[0];if(!opt||!opt.value)return;const id=opt.value;const existing=cart.get(id);if(existing){if(existing.qty>=existing.stock){alert('No hay más unidades disponibles.');return;}existing.qty++;}else cart.set(id,{name:opt.dataset.name,price:Number(opt.dataset.price),stock:Number(opt.dataset.stock),qty:1});render();select.value='';});
 rows.addEventListener('change',e=>{const id=e.target.dataset.qty;if(!id)return;const item=cart.get(id);const qty=Math.max(1,Math.min(item.stock,Number(e.target.value)||1));item.qty=qty;render();});
 rows.addEventListener('click',e=>{const id=e.target.dataset.remove;if(id){cart.delete(id);render();}});
 document.getElementById('discount').addEventListener('input',render);
 document.getElementById('saleForm').addEventListener('submit',e=>{if(!cart.size){e.preventDefault();alert('Agrega al menos un producto al carrito.');}});
 render();
})();
