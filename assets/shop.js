/* Yoctowp shop: basket without leaving the page, colours, quick view, live search. No library needed. */
(function(d){
'use strict';
var S=window.ywpShop;if(!S)return;
var T=S.t,$=window.jQuery;
function all(s,r){return[].slice.call((r||d).querySelectorAll(s))}
function one(s,r){return(r||d).querySelector(s)}
function make(tag,cls,html){var e=d.createElement(tag);if(cls)e.className=cls;if(html)e.innerHTML=html;return e}
function json(u,o){return fetch(u,o||{}).then(function(r){if(!r.ok)throw r.status;return r.json()})}

/* Number on the basket */
function count(n){all('.ys-n').forEach(function(e){e.dataset.n=n;e.textContent=n||''})}
function recount(){json(S.api,{credentials:'same-origin'}).then(function(c){count(c.items_count||0)}).catch(function(){})}
if(/woocommerce_items_in_cart=[1-9]/.test(d.cookie)&&!+(one('.ys-n')||{dataset:{n:1}}).dataset.n)recount();

/* Message after adding */
var box,timer;
function toast(name){
  if(!box){box=make('div','ys-toast');box.setAttribute('role','status');d.body.appendChild(box)}
  box.innerHTML='<p><strong></strong><span></span></p><div><a class="ys-btn ys-btn--line" href="'+S.cart+'">'+T[1]+'</a><a class="ys-btn" href="'+S.pay+'">'+T[2]+'</a></div><button type="button" class="ys-x" aria-label="'+T[3]+'">×</button>';
  one('strong',box).textContent=T[0];one('span',box).textContent=name;
  function off(){box.classList.remove('yw-on')}
  one('.ys-x',box).onclick=off;requestAnimationFrame(function(){box.classList.add('yw-on')});clearTimeout(timer);timer=setTimeout(off,7000)}

/* Puts a product, or one variation of it, in the basket. */
function add(o){
  var f=new FormData();f.append('product_id',o.vid||o.id);f.append('quantity',o.qty||1);
  if(o.el)o.el.classList.add('ys-wait');
  return fetch(S.add,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){
    if(o.el)o.el.classList.remove('ys-wait');
    if(!j||j.error){location.href=o.url||(j&&j.product_url);return false}
    count(+((one('.ys-n')||{dataset:{}}).dataset.n||0)+(+o.qty||1));toast(o.name);
    var G=window._googlesitekit,W=G&&G.wcdata;
    if($)$(d.body).trigger('added_to_cart',[j.fragments,j.cart_hash,$('<a>').attr('data-product_id',o.id)]);
    else{
      d.body.dispatchEvent(new CustomEvent('wc-blocks_added_to_cart',{bubbles:true}));
      var P=W&&(W.products||[]).filter(function(x){return x.id==o.id})[0];
      if(P&&G.gtagEvent&&(W.eventsToTrack||[]).indexOf('add_to_cart')>-1)G.gtagEvent('add_to_cart',{currency:W.currency,value:P.price/100,items:[{item_id:P.id,item_name:P.name,price:P.price/100}]})}
    recount();return true
  }).catch(function(){location.href=o.url})}
d.addEventListener('click',function(e){
  var b=e.target.closest&&e.target.closest('a.ajax_add_to_cart');
  if(!b||e.metaKey||e.ctrlKey||b.classList.contains('ys-wait')){if(b&&b.classList.contains('ys-wait'))e.preventDefault();return}
  e.preventDefault();var c=b.closest('li'),n=c&&one('.ys-name',c);
  add({id:b.dataset.product_id,vid:b.dataset.vid,qty:b.dataset.quantity,name:(n?n.textContent.trim():'')+(b.dataset.pick?', '+b.dataset.pick:''),url:b.href,el:b})});

/* Colours on a card: the photo follows, and the button adds that colour. */
function show(card,b){var i=one('.ys-pic img',card);if(!i)return;
  if(!i.dataset.was)i.dataset.was=i.src+' '+(i.getAttribute('srcset')||'');
  if(b&&b.dataset.pic){i.removeAttribute('srcset');i.src=b.dataset.pic}
  else if(!b){var w=i.dataset.was,k=w.indexOf(' ');if(w.slice(k+1))i.setAttribute('srcset',w.slice(k+1));i.src=w.slice(0,k)}}
d.addEventListener('click',function(e){
  var b=e.target.closest&&e.target.closest('.ys-dots button');if(!b)return;
  var card=b.closest('li'),on=b.getAttribute('aria-pressed')!=='true',a=one('a.button',card);
  all('.ys-dots button',card).forEach(function(x){x.setAttribute('aria-pressed',x===b&&on)});
  show(card,on?b:null);if(!a)return;
  if(!a.dataset.word)a.dataset.word=a.textContent;
  a.classList.toggle('ajax_add_to_cart',on);a.textContent=on?T[4]:a.dataset.word;
  if(on){a.dataset.vid=b.dataset.vid;a.dataset.pick=b.textContent.trim()}else{delete a.dataset.vid;delete a.dataset.pick}});
if(window.matchMedia&&matchMedia('(hover:hover)').matches){
  d.addEventListener('mouseover',function(e){var b=e.target.closest&&e.target.closest('.ys-dots button');if(b)show(b.closest('li'),b)});
  d.addEventListener('mouseout',function(e){var b=e.target.closest&&e.target.closest('.ys-dots button');if(b)show(b.closest('li'),one('.ys-dots [aria-pressed=true]',b.closest('li')))})}

/* Photos of a product */
function gallery(g){
  var strip=one('.ys-strip',g),th=all('.ys-thumbs button',g);if(!strip)return;
  th.forEach(function(b,i){b.onclick=function(){strip.scrollTo({left:i*strip.clientWidth,behavior:'smooth'})}});
  strip.addEventListener('scroll',function(){var i=Math.round(strip.scrollLeft/strip.clientWidth);th.forEach(function(b,k){k===i?b.setAttribute('aria-current','true'):b.removeAttribute('aria-current')})},{passive:true});
  strip.addEventListener('click',function(e){
    var a=e.target.closest('a');if(!a||!window.HTMLDialogElement)return;e.preventDefault();
    var v=make('dialog','ys-zoom','<button type="button" class="ys-x" aria-label="'+T[3]+'">×</button><img alt="">'),im=one('img',v);
    im.src=a.href;im.alt=one('img',a).alt;v.onclick=function(){v.close()};v.onclose=function(){v.remove()};d.body.appendChild(v);v.showModal()})}

/* A list of choices becomes buttons, with the colour where it has one. */
function options(form){
  all('.variations select',form).forEach(function(s){
    var o=all('option',s).filter(function(x){return x.value});if(!o.length||o.length>12)return;
    var lab=one('label[for="'+s.id+'"]',form),w=make('div','ys-opts'),said=make('span','ys-said');
    w.setAttribute('role','group');w.setAttribute('aria-label',lab?lab.textContent:'');if(lab)lab.appendChild(said);
    o.forEach(function(x){
      var b=make('button');b.type='button';b.textContent=x.textContent;b.dataset.v=x.value;
      var c=S.hues[x.textContent.trim().toLowerCase()];if(c){var i=make('i');i.style.background=c;b.prepend(i)}
      b.onclick=function(){s.value=x.value;s.dispatchEvent(new Event('change',{bubbles:true}));mark()};w.appendChild(b)});
    function mark(){var n='';all('button',w).forEach(function(b){var y=b.dataset.v===s.value;b.setAttribute('aria-pressed',y);if(y)n=b.textContent});said.textContent=n?': '+n:'';w.classList.remove('ys-need')}
    s.classList.add('yw-sr');s.tabIndex=-1;s.after(w);mark();
    if($)$(form).on('woocommerce_update_variation_values reset_data found_variation',mark)})}
function ask(form){all('.ys-opts',form).forEach(function(w){if(!one('[aria-pressed=true]',w)){w.classList.add('ys-need');w.dataset.ask=T[5]}})}
d.addEventListener('click',function(e){
  var b=e.target.closest&&e.target.closest('.single_add_to_cart_button.wc-variation-selection-needed,.variations_form:not(.ys-qform) .ys-now');if(!b)return;
  var f=b.closest('form'),v=one('[name=variation_id]',f);if(v&&+v.value)return;
  e.preventDefault();e.stopImmediatePropagation();ask(f)},true);

/* Quick view */
var kept={},Q;
function load(id){return kept[id]||(kept[id]=json(S.quick+id+'?v='+S.v).then(function(j){return j.html}).catch(function(e){delete kept[id];throw e}))}
function chosen(form){
  var list=[];try{list=JSON.parse(form.dataset.product_variations)||[]}catch(x){}
  var sel=all('.variations select',form);if(sel.some(function(s){return!s.value}))return null;
  return list.filter(function(v){return sel.every(function(s){var a=v.attributes[s.dataset.attribute_name||s.name];return a===''||a===s.value})})[0]||null}
function quick(id,url,pick){
  if(!window.HTMLDialogElement){location.href=url;return}
  if(!Q){Q=make('dialog','ys-quick woocommerce');d.body.appendChild(Q);
    Q.addEventListener('click',function(e){if(e.target===Q||e.target.closest('.ys-quick>.ys-x'))Q.close()});
    Q.addEventListener('close',function(){d.documentElement.classList.remove('ys-still')})}
  Q.setAttribute('aria-label',T[13]);Q.innerHTML='<button type="button" class="ys-x" aria-label="'+T[3]+'">×</button><div class="ys-q ys-load"><div></div><div></div></div>';
  d.documentElement.classList.add('ys-still');if(!Q.open)Q.showModal();
  load(id).then(function(h){
    var q=one('.ys-q',Q);q.classList.remove('ys-load');q.innerHTML=h;
    var g=one('.ys-gal',q),f=one('form',q);if(g)gallery(g);if(!f)return;
    var many=f.classList.contains('variations_form'),price=one('.price',q),was=price.innerHTML,btn=one('.single_add_to_cart_button',f);
    options(f);
    f.addEventListener('change',function(){if(!many)return;
      var v=chosen(f),hid=one('[name=variation_id]',f);hid.value=v?v.variation_id:'';price.innerHTML=v&&v.price_html?v.price_html:was;
      var no=v&&(!v.is_in_stock||!v.is_purchasable);btn.disabled=!!no;btn.textContent=no?T[12]:T[4];
      if(v&&v.image&&v.image.src){var im=one('.ys-strip img',q);im.removeAttribute('srcset');im.src=v.image.src;im.closest('a')&&(im.closest('a').href=v.image.full_src);one('.ys-strip',q).scrollTo({left:0})}});
    if(pick){var o=all('.ys-opts button',f).filter(function(b){return b.textContent.trim()===pick})[0];if(o)o.click()}
    f.addEventListener('submit',function(e){
      var v=many?chosen(f):null;if(many&&!v){e.preventDefault();ask(f);return}
      if(e.submitter&&e.submitter.name==='ywp_buy')return;
      e.preventDefault();
      add({id:id,vid:v&&v.variation_id,qty:one('.qty',f).value,url:url,el:btn,name:one('.product_title',q).textContent+(v?', '+all('.ys-opts [aria-pressed=true]',f).map(function(b){return b.textContent}).join(', '):'')}).then(function(ok){if(ok)Q.close()})})
  }).catch(function(){location.href=url})}
d.addEventListener('click',function(e){
  var b=e.target.closest&&e.target.closest('.ys-eye');if(!b)return;
  var c=b.closest('li'),p=one('.ys-dots [aria-pressed=true]',c);quick(b.dataset.quick,one('.ys-name a',c).href,p&&p.textContent.trim())});
['pointerenter','focusin'].forEach(function(n){d.addEventListener(n,function(e){var b=e.target.closest&&e.target.closest('.ys-eye');if(b)load(b.dataset.quick).catch(function(){})},true)});

/* Search while typing */
all('form.ys-find').forEach(function(form){
  var inp=one('input[type=search]',form),pan=make('div','ys-hits'),data,ask1,at=-1;
  pan.id='ys-hits';pan.hidden=true;form.appendChild(pan);form.setAttribute('autocomplete','off');
  inp.setAttribute('role','combobox');inp.setAttribute('aria-controls','ys-hits');inp.setAttribute('aria-expanded','false');inp.setAttribute('aria-autocomplete','list');
  function plain(s){return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/(\d)\s+(m|k|hz|w|mm|inch)\b/g,'$1$2').replace(/[^a-z0-9.]+/g,' ').trim()}
  function near(a,b){ /* one letter wrong, missing, added or swapped */
    if(Math.abs(a.length-b.length)>1)return false;var i=0;while(i<a.length&&a[i]===b[i])i++;
    return a.slice(i+1)===b.slice(i+1)||a.slice(i)===b.slice(i+1)||a.slice(i+1)===b.slice(i)||(a[i]===b[i+1]&&a[i+1]===b[i]&&a.slice(i+2)===b.slice(i+2))}
  function rate(q,name,more){
    var n=plain(name),nw=n.split(' '),mw=plain(more||'').split(' '),sum=0;
    var ok=q.every(function(t){var s=0;
      nw.forEach(function(w,i){if(w===t)s=Math.max(s,12-i*.01);else if(w.indexOf(t)===0)s=Math.max(s,9-i*.01);else if(t.length>2&&w.indexOf(t)>0)s=Math.max(s,5)});
      if(!s)mw.forEach(function(w){if(w.indexOf(t)===0)s=Math.max(s,4)});
      if(!s&&t.length>3)nw.concat(mw).forEach(function(w){if(near(t,w)||(w.length>t.length&&near(t,w.slice(0,t.length))))s=Math.max(s,3)});
      sum+=s;return s});
    return ok?sum:0}
  function lit(el,name,q){ /* shows which letters matched */
    var low=name.toLowerCase(),hit=[],i=0;q.forEach(function(t){var k=low.search(new RegExp('(^|[^a-z0-9])'+t.replace(/[.]/g,'\\.')));if(k>-1){if(!/[a-z0-9]/.test(low[k]))k++;hit.push([k,k+t.length])}});
    hit.sort(function(a,b){return a[0]-b[0]});hit.forEach(function(h){if(h[0]<i)return;el.appendChild(d.createTextNode(name.slice(i,h[0])));var m=make('mark');m.textContent=name.slice(h[0],h[1]);el.appendChild(m);i=h[1]});
    el.appendChild(d.createTextNode(name.slice(i)))}
  function head(t){var h=make('p','ys-hh');h.textContent=t;pan.appendChild(h)}
  function row(x,q,cls){var a=make('a','ys-hit '+(cls||''));a.href=x.u;a.id='ys-hit-'+all('.ys-hit',pan).length;a.setAttribute('role','option');
    if(cls==='ys-hit--p'){var i=make('img');i.width=i.height=52;i.alt='';i.loading='lazy';if(x.i)i.src=x.i;a.appendChild(i)}
    var s=make('span','ys-ht'),b=make('b');lit(b,x.n,q);s.appendChild(b);if(x.c){var c=make('small');c.textContent=x.c;s.appendChild(c)}a.appendChild(s);
    if(x.p){var p=make('span','ys-hp');if(x.w){var w=make('del');w.textContent=x.w;p.appendChild(w)}var n=make('strong');n.textContent=x.x?T[12]:x.p;p.appendChild(n);a.appendChild(p)}pan.appendChild(a)}
  function chips(l){var w=make('div','ys-hc');l.forEach(function(c){var a=make('a','ys-hit');a.href=c.u;a.textContent=c.n;a.setAttribute('role','option');a.id='ys-hit-c'+w.children.length;w.appendChild(a)});pan.appendChild(w)}
  function find(l,q){return l.map(function(x,i){return[rate(q,x.n,x.k),i,x]}).filter(function(r){return r[0]}).sort(function(a,b){return b[0]-a[0]||a[1]-b[1]}).map(function(r){return r[2]})}
  function draw(){
    if(!data)return;var v=inp.value.trim(),q=plain(v).split(' ').filter(Boolean);pan.innerHTML='';at=-1;inp.removeAttribute('aria-activedescendant');
    var p=q.length?find(data.p,q):[],c=q.length?find(data.c,q):data.c,g=q.length&&v.length>1?find(data.g,q):[];
    if(q.length&&!p.length&&!c.length&&!g.length){var m=make('p','ys-h0');m.textContent=T[11]+' “'+v+'”';pan.appendChild(m);c=data.c}
    if(c.length){head(T[7]);chips(c.slice(0,6))}
    if(p.length||!q.length||(!g.length&&!p.length)){head(p.length?T[9]:T[6]);(p.length?p:data.p).slice(0,p.length?6:4).forEach(function(x){row(x,p.length?q:[],'ys-hit--p')})}
    if(g.length){head(T[8]);g.slice(0,3).forEach(function(x){row(x,q)})}
    if(p.length>6){var a=make('button','ys-all');a.type='submit';a.textContent=T[10]+' ('+p.length+')';pan.appendChild(a)}
    open(true)}
  function open(y){pan.hidden=!y;inp.setAttribute('aria-expanded',y);form.classList.toggle('ys-on',y)}
  function start(){if(data)return draw();ask1=ask1||json(S.find).then(function(j){data=j;if(d.activeElement===inp)draw()}).catch(function(){ask1=null})}
  pan.setAttribute('role','listbox');pan.setAttribute('aria-label',T[9]);
  inp.addEventListener('focus',start);inp.addEventListener('input',start);
  inp.addEventListener('keydown',function(e){
    var h=all('.ys-hit',pan);if(e.key==='Escape'&&!pan.hidden){e.preventDefault();open(false);return}
    if(pan.hidden||!h.length)return;
    if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();if(h[at]){h[at].classList.remove('ys-at');h[at].removeAttribute('aria-selected')}
      at=(at+(e.key==='ArrowDown'?1:-1)+h.length+(at<0&&e.key==='ArrowUp'?1:0))%h.length;h[at].classList.add('ys-at');h[at].setAttribute('aria-selected','true');h[at].scrollIntoView({block:'nearest'});inp.setAttribute('aria-activedescendant',h[at].id)}
    else if(e.key==='Enter'&&h[at]){e.preventDefault();h[at].click()}});
  d.addEventListener('pointerdown',function(e){if(!form.contains(e.target))open(false)});
  form.addEventListener('focusout',function(e){if(e.relatedTarget&&!form.contains(e.relatedTarget))open(false)})});

/* This page */
all('.ys-gal').forEach(gallery);
all('form.variations_form').forEach(function(f){options(f);if($)$(f).on('found_variation',function(){var t=one('.ys-strip');if(t)t.scrollTo({left:0})})});
var cf=one('form.woocommerce-cart-form'),wait;
if(cf)d.body.addEventListener('change',function(e){if(e.target.matches('form.woocommerce-cart-form input.qty')){var u=one('form.woocommerce-cart-form [name=update_cart]');if(u){u.disabled=false;u.removeAttribute('aria-disabled');clearTimeout(wait);wait=setTimeout(function(){u.click()},500)}}});
})(document);
