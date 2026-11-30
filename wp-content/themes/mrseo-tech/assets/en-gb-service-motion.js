(()=>{const root=document.querySelector('.gb-native-sequence');if(!root)return;
const arts=[...root.querySelectorAll('.gb-premium-art svg,.gb-lower-art svg,.pti-extra-visual svg')];
const reduced=matchMedia('(prefers-reduced-motion: reduce)'),seen=new Set();let paused=false;
const sync=()=>{for(const svg of arts){const on=!paused&&!reduced.matches&&!document.hidden&&seen.has(svg);const method=on?'unpauseAnimations':'pauseAnimations';if(typeof svg[method]==='function')svg[method]()}root.querySelectorAll('[data-gb-motion]').forEach(b=>{b.textContent=paused?'Resume motion':'Pause motion';b.setAttribute('aria-pressed',String(paused||reduced.matches));b.disabled=reduced.matches})};
const hero=root.querySelector('.gb-native-hero-shell .psc-hero-scene');
if(hero){const tabs=[...hero.querySelectorAll('[data-gb-tab]')];const choose=i=>{hero.dataset.pucPhase=String(i);tabs.forEach((t,j)=>t.setAttribute('aria-pressed',String(i===j)));hero.querySelector('[data-gb-index]').textContent='0'+(i+1)+' / 03';hero.querySelector('[data-gb-caption-text]').textContent=tabs[i].dataset.gbCaption};tabs.forEach((t,i)=>t.addEventListener('click',()=>choose(i)));if(tabs.length)choose(0)}
if(!root.querySelector('[data-gb-motion]')&&arts.length){const target=root.querySelector('.gb-native-problems .pti-wrap');if(target){const b=document.createElement('button');b.type='button';b.className='gb-motion-button';b.dataset.gbMotion='';target.append(b)}}
root.querySelectorAll('[data-gb-motion]').forEach(b=>b.addEventListener('click',()=>{paused=!paused;sync()}));
if('IntersectionObserver'in window){const observer=new IntersectionObserver(es=>{for(const e of es)e.isIntersecting?seen.add(e.target):seen.delete(e.target);sync()});arts.forEach(s=>observer.observe(s))}else arts.forEach(s=>seen.add(s));
document.addEventListener('visibilitychange',sync);reduced.addEventListener('change',sync);sync()})();
