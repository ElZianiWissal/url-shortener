function copyLink(link) {
    navigator.clipboard.writeText(link)
        .then(() => showToast("Lien copié !"))
        .catch(() => showToast("Erreur lors de la copie"));
}

function showToast(message) {
    const toast = document.getElementById("toast");

    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

function confirmDelete() {
    return confirm("Voulez-vous vraiment supprimer ce lien ?");
}

function toggleQr(id) {
    const element = document.getElementById(id);

    if (!element) {
        return;
    }

    element.style.display =
        element.style.display === "none" ? "block" : "none";
}

document.addEventListener("DOMContentLoaded", () => {

    // Recherche des liens
    const searchInput = document.getElementById("searchInput");

    if (searchInput) {
        searchInput.addEventListener("keyup", () => {
            const value = searchInput.value.toLowerCase();

            document.querySelectorAll(".link-card").forEach(card => {
                card.style.display =
                    card.textContent.toLowerCase().includes(value)
                        ? "block"
                        : "none";
            });
        });
    }

    // Graphique statistiques
    const chartElement = document.getElementById("clicksChart");

    if (chartElement && typeof Chart !== "undefined") {
        new Chart(chartElement, {
            type: "bar",
            data: {
                labels: ["Liens", "Clics"],
                datasets: [{
                    label: "Statistiques",
                    data: [
                        Number(chartElement.dataset.links),
                        Number(chartElement.dataset.clicks)
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    }

    // Mode sombre
    const themeToggle = document.getElementById("themeToggle");

    if (themeToggle) {

        // Charger le thème sauvegardé
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark");
            themeToggle.textContent = "☀️";
        }

        themeToggle.addEventListener("click", () => {

            document.body.classList.toggle("dark");

            const isDark = document.body.classList.contains("dark");

            localStorage.setItem(
                "theme",
                isDark ? "dark" : "light"
            );

            themeToggle.textContent = isDark ? "☀️" : "🌙";
        });
    }

});