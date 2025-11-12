document.addEventListener('DOMContentLoaded', () => {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    const cartItems = document.querySelector('.cart-items');
    const totalPriceElement = document.querySelector('.total-price');
    let totalPrice = 0;

    addToCartButtons.forEach(button => {
        button.addEventListener('click', () => {
            const product = button.parentElement;
            const productName = product.querySelector('h2').innerText;
            const productPrice = parseFloat(product.querySelector('p').innerText.replace('Price: $', ''));

            const cartItem = document.createElement('li');
            cartItem.innerText = `${productName} - $${productPrice.toFixed(2)}`;
            cartItems.appendChild(cartItem);

            totalPrice += productPrice;
            totalPriceElement.innerText = totalPrice.toFixed(2);
        });
    });
});




let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector(' .navbar');

menu.onclick = () =>{
   menu.classList.toggle('fa-times');
   navbar.classList.toggle('active');
};

window.onscroll = () =>{
   menu.classList.remove('fa-times');
   navbar.classList.remove('active');
};


document.querySelector('#close-edit').onclick = () =>{
   document.querySelector('.edit-form-container').style.display = 'none';
   window.location.href = 'admin.php';
};