
const searchInput = document.getElementById("search");
const productCards = document.querySelectorAll(".product-card");
const noProducts = document.getElementById("noProducts");

let selectedCategory = "All";

function filterCategory(category) {

    selectedCategory = category;

    document.querySelectorAll(".filter-buttons button").forEach(btn => {
        btn.classList.toggle(
            "active",
            btn.textContent.trim() === category
        );
    });

    updateProducts();

    document.getElementById("products").scrollIntoView({
        behavior: "smooth"
    });
}

function updateProducts() {

    const searchText = searchInput.value.toLowerCase();
    let visibleCount = 0;

    productCards.forEach(card => {

        const name = card.dataset.name;
        const category = card.dataset.category;

        const matchesSearch = name.includes(searchText);
        const matchesCategory =
            selectedCategory === "All" ||
            category === selectedCategory;

        if (matchesSearch && matchesCategory) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    noProducts.style.display =
        visibleCount === 0 ? "block" : "none";
}

searchInput.addEventListener("input", updateProducts);

document.querySelectorAll(".filter-buttons button").forEach(btn => {
    btn.addEventListener("click", () => {
        filterCategory(btn.textContent.trim());
    });
});
