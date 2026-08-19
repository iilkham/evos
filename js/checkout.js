const burger = document.getElementById('burger');
const nav = document.getElementById('nav');

if (burger && nav) {
    burger.addEventListener('click', () => {
        nav.classList.toggle('nav--open');
        burger.classList.toggle('burger--active');
    });
}

const checkoutForm = document.getElementById('checkoutForm');

if (checkoutForm) {
    checkoutForm.addEventListener('submit', () => {
        const button = checkoutForm.querySelector('.checkout-submit');
        button.textContent = 'Оформляем заказ...';
        button.disabled = true;
    });
}