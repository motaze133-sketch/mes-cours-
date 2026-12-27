// Toast notification
function showToast(message) {
    let toast = document.querySelector('.toast-message');
    if (toast) toast.remove();
    toast = document.createElement('div');
    toast.className = 'toast-message';
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
}

// Mise à jour du compteur panier
async function updateCartCount() {
    try {
        const response = await fetch('ajax/get_cart_count.php');
        const data = await response.json();
        const counter = document.getElementById('cartCounter');
        if (counter) counter.innerText = data.total;
    } catch (e) {
        console.error('Erreur mise à jour panier', e);
    }
}

// Ajout au panier
async function addToCart(productId, productName) {
    const formData = new URLSearchParams();
    formData.append('id', productId);
    try {
        const response = await fetch('ajax/add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData
        });
        const data = await response.json();
        if (data.success) {
            updateCartCount();
            showToast(`🛒 ${productName} ajouté au panier`);
        } else {
            showToast('❌ ' + data.message);
        }
    } catch (e) {
        showToast('Erreur réseau');
    }
}

// Attacher les événements aux boutons "Ajouter au panier"
function attachCartEvents() {
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        // Évite les doublons d'écouteurs
        btn.removeEventListener('click', btn._handler);
        const handler = async (e) => {
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            await addToCart(id, name);
        };
        btn.addEventListener('click', handler);
        btn._handler = handler;
    });
}

// Recherche globale (redirection vers index.php)
const searchInput = document.getElementById('searchInputGlobal');
const searchBtn = document.getElementById('searchBtnGlobal');
if (searchInput && searchBtn) {
    const performSearch = () => {
        const q = searchInput.value.trim();
        if (q) window.location.href = `index.php?q=${encodeURIComponent(q)}`;
        else window.location.href = 'index.php';
    };
    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') performSearch();
    });
}

// Catégories (clic sur cartes) : redirection avec filtre
document.querySelectorAll('.category-card').forEach(card => {
    card.addEventListener('click', () => {
        const cat = card.dataset.cat;
        if (cat) window.location.href = `index.php?cat=${cat}`;
    });
});

// Newsletter
const newsBtn = document.getElementById('newsBtnFooter');
const newsEmail = document.getElementById('newsEmailFooter');
if (newsBtn && newsEmail) {
    newsBtn.addEventListener('click', async () => {
        const email = newsEmail.value.trim();
        const formData = new URLSearchParams();
        formData.append('email', email);
        try {
            const response = await fetch('ajax/subscribe_newsletter.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData
            });
            const data = await response.json();
            showToast(data.success ? `📧 ${data.message}` : `⚠️ ${data.message}`);
            if (data.success) newsEmail.value = '';
        } catch (e) {
            showToast('Erreur lors de l\'inscription');
        }
    });
}

// Hero CTA
const heroCta = document.getElementById('heroCta');
if (heroCta) {
    heroCta.addEventListener('click', () => {
        showToast("🚀 Offre Neo Gamer X9 - bientôt disponible");
    });
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', () => {
    attachCartEvents();
    updateCartCount();
});