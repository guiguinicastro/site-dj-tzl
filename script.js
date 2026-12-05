document.getElementById('yr').textContent = '© ' + new Date().getFullYear();

  const menuOpen = document.getElementById('menuOpen');
  const menuClose = document.getElementById('navClose');
  const panel = document.getElementById('navPanel');
  menuOpen.addEventListener('click', ()=> panel.classList.add('open'));
  menuClose.addEventListener('click', ()=> panel.classList.remove('open'));
  panel.querySelectorAll('a').forEach(a=> a.addEventListener('click', ()=> panel.classList.remove('open')));

  const lightbox = document.getElementById('lightbox');
  const lbImg = document.getElementById('lbImg');
  document.querySelectorAll('.masonry .lb img').forEach(img=>{
    img.addEventListener('click', ()=>{
      lbImg.src = img.src;
      lightbox.classList.add('open');
    });
  });
  document.getElementById('lbClose').addEventListener('click', ()=> lightbox.classList.remove('open'));
  lightbox.addEventListener('click', (e)=>{ if(e.target===lightbox) lightbox.classList.remove('open'); });

  try{
    gsap.registerPlugin(ScrollTrigger);
    gsap.utils.toArray('.reveal').forEach((el)=>{
      gsap.to(el, {
        opacity:1, y:0, duration:1, ease:'power3.out',
        scrollTrigger:{ trigger: el, start:'top 85%' }
      });
    });
    gsap.to('.hero video', {
      scale:1, ease:'none',
      scrollTrigger:{ trigger:'.hero', start:'top top', end:'bottom top', scrub:true }
    });
  }catch(e){
    document.querySelectorAll('.reveal').forEach(el=>{ el.style.opacity=1; el.style.transform='none'; });
  }
