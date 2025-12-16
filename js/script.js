// Récupération des éléments HTML
const searchForm = document.querySelector('.search-form-container');
const cart = document.querySelector('.shopping-cart-container');
const loginForm = document.querySelector('.login-form-container');
const navbar = document.querySelector('.header .navbar');

// Bouton recherche
const searchBtn = document.querySelector('#search-btn');
searchBtn?.addEventListener('click', () => {
    searchForm.classList.toggle('active');
    cart.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
});

// Bouton panier
const cartBtn = document.querySelector('#cart-btn');
cartBtn?.addEventListener('click', () => {
    cart.classList.toggle('active');
    searchForm.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
});

// Bouton login (formulaire popup)
const loginBtn = document.querySelector('#login-btn');
loginBtn?.addEventListener('click', () => {
    loginForm.classList.toggle('active');
    searchForm.classList.remove('active');
    cart.classList.remove('active');
    navbar.classList.remove('active');
});

// Bouton menu mobile
const menuBtn = document.querySelector('#menu-btn');
menuBtn?.addEventListener('click', () => {
    navbar.classList.toggle('active');
    searchForm.classList.remove('active');
    cart.classList.remove('active');
    loginForm.classList.remove('active');
});

// Lors du scroll : refermer le menu
window.addEventListener('scroll', () => {
    navbar.classList.remove('active');
});

// Effet parallaxe dans la section .home
const homeSection = document.querySelector('.home');
const parallaxImg = document.querySelector('.home .home-parallax-img');

homeSection?.addEventListener('mousemove', (e) => {
    const x = (window.innerWidth - e.pageX * 2) / 90;
    const y = (window.innerHeight - e.pageY * 2) / 90;
    if (parallaxImg) {
        parallaxImg.style.transform = `translateX(${y}px) translateY(${x}px)`;
    }
});

homeSection?.addEventListener('mouseleave', () => {
    if (parallaxImg) {
        parallaxImg.style.transform = `translateX(0px) translateY(0px)`;
    }
});


