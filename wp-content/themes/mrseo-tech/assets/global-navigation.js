/* Progressive enhancement: all service links exist in server HTML.
 * Tab selection changes visibility only; no network requests or DOM-generated links. */
(()=>{
 for(const root of document.querySelectorAll('[data-global-navigation]')){
  const sidebar=root.querySelector('.mgn-sidebar');
  const tabs=[...root.querySelectorAll('[data-mgn-tab]')];
  const panels=[...root.querySelectorAll('[data-mgn-panel]')];
  if(!sidebar||tabs.length!==5||panels.length!==5||tabs.some(tab=>!panels.some(panel=>panel.dataset.mgnPanel===tab.dataset.mgnTab)))continue;
  sidebar.setAttribute('role','tablist');
  sidebar.setAttribute('aria-orientation','vertical');
  tabs.forEach(tab=>tab.setAttribute('role','tab'));
  panels.forEach(panel=>{panel.setAttribute('role','tabpanel');panel.tabIndex=0});
  function select(index,focus=false){
   tabs.forEach((tab,i)=>{
    const active=i===index;
    tab.setAttribute('aria-selected',String(active));
    tab.tabIndex=active?0:-1;
    panels.find(panel=>panel.dataset.mgnPanel===tab.dataset.mgnTab).hidden=!active;
   });
   if(focus)tabs[index].focus();
  }
  tabs.forEach((tab,i)=>{
   tab.addEventListener('click',()=>select(i));
   tab.addEventListener('keydown',event=>{
    const next=event.key==='ArrowDown'||event.key==='ArrowRight'?(i+1)%tabs.length:
     event.key==='ArrowUp'||event.key==='ArrowLeft'?(i+tabs.length-1)%tabs.length:
     event.key==='Home'?0:event.key==='End'?tabs.length-1:null;
    if(next===null)return;
    event.preventDefault();select(next,true);
   });
  });
  select(0);
  root.classList.add('is-enhanced');
  // Existing Services disclosure delegates keyboard focus to the active tab.
  const trigger=root.closest('.nav-dropdown')?.querySelector('.services-menu-toggle');
  trigger?.addEventListener('keydown',event=>{
   if(event.key==='ArrowDown')requestAnimationFrame(()=>tabs.find(tab=>tab.getAttribute('aria-selected')==='true')?.focus());
  });
 }
})();
