/* The Dakshiini Cafe — small interactions only. All content is in the HTML so search engines can read it. */
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];

// mobile menu
const burger=$('.burger'),nav=$('.nav');
if(burger)burger.onclick=()=>{const o=nav.classList.toggle('open');burger.setAttribute('aria-expanded',o)};

// footer year
$$('[data-year]').forEach(e=>e.textContent=new Date().getFullYear());

// ticker: duplicate the items once for a seamless loop
const tk=$('.ticker-track');if(tk)tk.innerHTML+=tk.innerHTML;

// hero slider
const slides=$$('.slide'),dots=$('.dots');
if(slides.length>1&&dots){
  let cur=0,timer;
  const go=i=>{cur=(i+slides.length)%slides.length;slides.forEach((s,j)=>s.classList.toggle('on',j===cur));$$('button',dots).forEach((b,j)=>b.setAttribute('aria-current',j===cur))};
  const auto=()=>{clearInterval(timer);if(!matchMedia('(prefers-reduced-motion:reduce)').matches)timer=setInterval(()=>go(cur+1),5500)};
  slides.forEach((_,i)=>{const b=document.createElement('button');b.setAttribute('aria-label','Slide '+(i+1));b.onclick=()=>{go(i);auto()};dots.append(b)});
  go(0);auto();
}

// filter chips: buttons with data-f inside [data-filter="#target"] show or hide children by data-g
$$('[data-filter]').forEach(box=>{
  const target=$(box.dataset.filter);if(!target)return;
  box.onclick=e=>{const b=e.target.closest('button');if(!b)return;
    $$('button',box).forEach(x=>x.setAttribute('aria-pressed',x===b));
    $$('[data-g]',target).forEach(el=>el.hidden=!(b.dataset.f==='all'||el.dataset.g===b.dataset.f));
    apply()};
});

// menu page: "bestsellers only" works together with the category chips
const bestOnly=$('#bestOnly');
function apply(){
  if(!bestOnly)return;
  $$('.item').forEach(it=>it.hidden=bestOnly.checked&&!it.dataset.best);
  $$('.menu-cat').forEach(c=>{if(!c.hidden&&bestOnly.checked&&!$$('.item:not([hidden])',c).length)c.dataset.empty=1;else delete c.dataset.empty;
    c.style.display=c.dataset.empty?'none':''});
}
if(bestOnly)bestOnly.onchange=apply;

// gallery lightbox
const gal=$('.gal');
if(gal)gal.onclick=e=>{const im=e.target.closest('button')?.querySelector('img');if(!im)return;
  const lb=document.createElement('div');lb.className='lightbox';lb.innerHTML=`<button aria-label="Close">×</button><img src="${im.src}" alt="${im.alt}">`;
  const close=()=>{lb.remove();document.removeEventListener('keydown',esc)},esc=ev=>ev.key==='Escape'&&close();
  lb.onclick=close;document.addEventListener('keydown',esc);document.body.append(lb);$('button',lb).focus()};
