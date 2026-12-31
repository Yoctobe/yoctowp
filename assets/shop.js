(function(d){
var S=ywpShop,$=window.jQuery,all=function(s,r){return[].slice.call((r||d).querySelectorAll(s))},one=function(s,r){return(r||d).querySelector(s)};
function count(n){all('.ys-n').forEach(function(e){e.dataset.n=n;e.textContent=n||''})}
if(/woocommerce_items_in_cart=[1-9]/.test(d.cookie)&&!+(one('.ys-n')||{dataset:{n:1}}).dataset.n)fetch(S.api,{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(c){count(c.items_count||0)}).catch(function(){});
var box,timer;
function toast(name){
if(!box){box=d.createElement('div');box.className='ys-toast';box.setAttribute('role','status');d.body.appendChild(box)}
box.innerHTML='<p><strong></strong><span></span></p><div><a class="ys-btn ys-btn--line" href="'+S.cart+'">'+S.t[1]+'</a><a class="ys-btn" href="'+S.pay+'">'+S.t[2]+'</a></div><button type="button" class="ys-x" aria-label="'+S.t[3]+'">×</button>';
one('strong',box).textContent=S.t[0];one('span',box).textContent=name;
one('.ys-x',box).onclick=function(){box.classList.remove('yw-on')};
requestAnimationFrame(function(){box.classList.add('yw-on')});clearTimeout(timer);timer=setTimeout(function(){box.classList.remove('yw-on')},7000)}
d.addEventListener('click',function(e){
var b=e.target.closest&&e.target.closest('a.ajax_add_to_cart');
if(!b||e.metaKey||e.ctrlKey||!window.fetch)return;
e.preventDefault();if(b.classList.contains('ys-wait'))return;b.classList.add('ys-wait');
var f=new FormData();f.append('product_id',b.dataset.product_id);f.append('quantity',b.dataset.quantity||1);
var c=b.closest('li'),name=c&&one('.ys-name',c)?one('.ys-name',c).textContent.trim():'';
fetch(S.add,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){
b.classList.remove('ys-wait');
if(!j||j.error){location.href=j&&j.product_url||b.href;return}
count(+(one('.ys-n').dataset.n||0)+1);toast(name);
if($)$(d.body).trigger('added_to_cart',[j.fragments,j.cart_hash,$(b)]);
else{d.body.dispatchEvent(new CustomEvent('wc-blocks_added_to_cart',{bubbles:true}));
var G=window._googlesitekit,W=G&&G.wcdata,P=W&&(W.products||[]).filter(function(x){return x.id==b.dataset.product_id})[0];
if(P&&G.gtagEvent&&(W.eventsToTrack||[]).indexOf('add_to_cart')>-1)G.gtagEvent('add_to_cart',{currency:W.currency,value:P.price/100,items:[{item_id:P.id,item_name:P.name,price:P.price/100}]})}
fetch(S.api,{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(k){count(k.items_count||0)}).catch(function(){})
}).catch(function(){location.href=b.href})});
var g=one('.ys-gal');
if(g){
var strip=one('.ys-strip',g),th=all('.ys-thumbs button',g),go=function(i){strip.scrollTo({left:i*strip.clientWidth,behavior:'smooth'})};
th.forEach(function(b,i){b.onclick=function(){go(i)}});
strip.addEventListener('scroll',function(){var i=Math.round(strip.scrollLeft/strip.clientWidth);th.forEach(function(b,k){k===i?b.setAttribute('aria-current','true'):b.removeAttribute('aria-current')})},{passive:true});
strip.addEventListener('click',function(e){
var a=e.target.closest('a'),D=window.HTMLDialogElement;if(!a||!D)return;e.preventDefault();
var v=d.createElement('dialog');v.className='ys-zoom';v.innerHTML='<button type="button" class="ys-x" aria-label="'+S.t[3]+'">×</button><img alt="">';
var im=one('img',v);im.src=a.href;im.alt=one('img',a).alt;v.onclick=function(){v.close()};v.onclose=function(){v.remove()};d.body.appendChild(v);v.showModal()})}
var dots={black:'#1b1b1b',white:'#fff',gray:'#808a93',grey:'#808a93',blue:'#4a6fa5','light blue':'#a8c4e6',red:'#c0392b',green:'#3c7a57',pink:'#e6a6b8',silver:'#cfd4d8',gold:'#d9b36a'};
all('form.variations_form').forEach(function(form){
all('.variations select',form).forEach(function(s){
var o=all('option',s).filter(function(x){return x.value});if(!o.length||o.length>8)return;
var w=d.createElement('div');w.className='ys-opts';w.setAttribute('role','group');w.setAttribute('aria-label',(one('label[for="'+s.id+'"]')||{textContent:''}).textContent);
o.forEach(function(x){var b=d.createElement('button');b.type='button';b.textContent=x.textContent;b.dataset.v=x.value;var c=dots[x.textContent.trim().toLowerCase()];if(c){var i=d.createElement('i');i.style.background=c;b.prepend(i)}
b.onclick=function(){s.value=x.value;$?$(s).trigger('change'):s.dispatchEvent(new Event('change',{bubbles:true}));mark()};w.appendChild(b)});
function mark(){all('button',w).forEach(function(b){b.setAttribute('aria-pressed',b.dataset.v===s.value)})}
s.classList.add('yw-sr');s.tabIndex=-1;s.after(w);mark();
if($)$(form).on('woocommerce_update_variation_values reset_data found_variation',mark)});
if($)$(form).on('found_variation',function(){var t=one('.ys-strip');if(t)t.scrollTo({left:0})})});
var cf=one('form.woocommerce-cart-form');
if(cf)d.body.addEventListener('change',function(e){if(e.target.matches('form.woocommerce-cart-form input.qty')){var u=one('form.woocommerce-cart-form [name=update_cart]');if(u){u.disabled=false;u.removeAttribute('aria-disabled');clearTimeout(timer);timer=setTimeout(function(){u.click()},500)}}});
})(document);
