document.addEventListener('DOMContentLoaded',function(){
 const dataEl=document.getElementById('conditionData');
 const titleEl=document.getElementById('conditionTitle');
 const descEl=document.getElementById('conditionDescription');
 if(dataEl&&titleEl&&descEl){
  const conditions=JSON.parse(dataEl.textContent);
  document.querySelectorAll('.condition-tab').forEach(function(tab){
   tab.addEventListener('click',function(){
    const item=conditions[Number(tab.dataset.condition)];
    titleEl.textContent=item.title;descEl.textContent=item.description;
    document.querySelectorAll('.condition-tab').forEach(function(other){other.classList.remove('active');other.setAttribute('aria-selected','false')});
    tab.classList.add('active');tab.setAttribute('aria-selected','true');
   });
  });
 }
 // Close the mobile navigation after a visitor follows an in-page link.
 document.querySelectorAll('#mainNav .nav-link:not(.dropdown-toggle),#mainNav .dropdown-item').forEach(function(link){
  link.addEventListener('click',function(){const nav=document.getElementById('mainNav');if(nav&&nav.classList.contains('show'))bootstrap.Collapse.getOrCreateInstance(nav).hide()});
 });
});
