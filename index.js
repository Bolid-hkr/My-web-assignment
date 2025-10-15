

let search = document.querySelector('.search');
document.querySelector('#search').onclick=() =>{
    search.classList.toggle('active');
}



document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const menuToggle = document.querySelector('.fa-bars');
    const navMenu = document.querySelector('.header .content');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Close menu when clicking a link
    const navLinks = document.querySelectorAll('.header .content a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navMenu.classList.remove('active');
        });
    });
});




document.addEventListener('DOMContentLoaded', function() {
    // Get DOM elements
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const overlay = document.querySelector('.overlay');
    
    // Function to toggle mobile menu
    function toggleMobileMenu() {
        menuToggle.classList.toggle('active');
        mobileNav.classList.toggle('active');
        overlay.classList.toggle('active');
        
        // Toggle body scroll when menu is open
        document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
    }
    
    // Event listeners
    if (menuToggle && mobileNav) {
        // Toggle menu when hamburger button is clicked
        menuToggle.addEventListener('click', toggleMobileMenu);
        
        // Close menu when overlay is clicked
        overlay.addEventListener('click', toggleMobileMenu);
        
        // Close menu when a nav link is clicked
        const navLinks = document.querySelectorAll('.mobile-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', toggleMobileMenu);
        });
    } else {
        console.error('Mobile navigation elements not found');
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            // Close mobile menu if window is resized to desktop size
            menuToggle.classList.remove('active');
            mobileNav.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
});


document.addEventListener("DOMContentLoaded", () => {
  const addToCartButtons = document.querySelectorAll(".cart-btn");

  addToCartButtons.forEach(btn => {
      btn.addEventListener("click", e => {
          e.preventDefault();
          const cakeName = btn.parentElement.querySelector("h2")?.textContent;
          const priceText = btn.parentElement.querySelector(".price")?.textContent;
          const price = parseInt(priceText.replace("Rs", "").replace("/-", "").trim());

          let cart = JSON.parse(localStorage.getItem("cart")) || [];
          const existing = cart.find(item => item.name === cakeName);

          if (existing) {
              existing.quantity += 1;
          } else {
              cart.push({ name: cakeName, price: price, quantity: 1 });
          }

          localStorage.setItem("cart", JSON.stringify(cart));
          updateCartCount();
      });
  });

  function updateCartCount() {
      const cart = JSON.parse(localStorage.getItem("cart")) || [];
      const totalItems = cart.reduce((acc, item) => acc + item.quantity, 0);
      document.querySelector(".cart-count").textContent = `(${totalItems})`;
  }

  updateCartCount();
});
