const burger = document.getElementById('burger');
const nav = document.getElementById('nav');

if (burger && nav) {
    burger.addEventListener('click', () => {
        nav.classList.toggle('nav--open');
        burger.classList.toggle('burger--active');
    });
}

const searchInput = document.getElementById('searchInput');
const categoryButtons = document.querySelectorAll('.category-btn');
const cards = document.querySelectorAll('.menu-card');
const emptyMessage = document.getElementById('emptyMessage');

let activeCategory = 'Все';

function filterProducts() {
    const searchValue = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.dataset.name;
        const category = card.dataset.category;

        const matchesSearch = name.includes(searchValue);
        const matchesCategory = activeCategory === 'Все' || category === activeCategory;

        if (matchesSearch && matchesCategory) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    emptyMessage.classList.toggle('show', visibleCount === 0);
}

searchInput.addEventListener('input', filterProducts);

categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        categoryButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        activeCategory = button.dataset.category;
        filterProducts();
    });
});