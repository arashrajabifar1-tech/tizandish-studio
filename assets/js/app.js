(() => {
 const button=document.querySelector('.menu-toggle');
 const nav=document.querySelector('#nav');
 if(button&&nav){
  button.addEventListener('click',()=>{
   const open=button.getAttribute('aria-expanded')==='true';
   button.setAttribute('aria-expanded',String(!open));
   nav.classList.toggle('open',!open);
  });
  nav.addEventListener('click',event=>{
   if(event.target instanceof HTMLAnchorElement){
    button.setAttribute('aria-expanded','false');
    nav.classList.remove('open');
   }
  });
 }
 const year=document.querySelector('#year');
 if(year) year.textContent=String(new Date().getFullYear());
})();
