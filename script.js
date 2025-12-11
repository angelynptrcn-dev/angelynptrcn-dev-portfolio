const menuBtn = document.getElementById("menuBtn");
const menu = document.getElementById("menu");
const links = menu.querySelectorAll("a");

menuBtn.addEventListener("click", () => {
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
    menu.style.flexDirection = "column";
});

links.forEach(link => {
    link.addEventListener("click", () => {
        menu.style.display = "none";
        links.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
    });
});

const tabButtons = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
        tabButtons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        const target = btn.dataset.tab;
        tabContents.forEach(content => {
            content.id === target ? content.classList.add("active") : content.classList.remove("active");
        });
    });
});
