var btnMenu = document.getElementById('btn-menu')

btnMenu.addEventListener('click', ()=>{
    menu.classList.add('abrir-menu');
});


var menu = document.getElementById('menu-mobile');

menu.addEventListener('click', ()=>{
    menu.classList.remove('abrir-menu');
});


var overlay = document.getElementById('overlay-menu');

overlay.addEventListener('click', ()=>{
    menu.classList.remove('abrir-menu');
});

// Target blank
var branco = document.querySelectorAll('.btn-social a').forEach(link =>{
    link.setAttribute('target', '_blank');
    link.setAttribute('rel', 'noopener noreferrer')
});

var btnContacto = document.querySelectorAll('.btn-contacto a').forEach(link =>{
    link.setAttribute('target', '_blank');
    link.setAttribute('rel', 'noopener noreferrer')
});