// ===== STARS =====
const starsContainer = document.getElementById("stars");
for (let i = 0; i < 80; i++) {
    const star = document.createElement("div");
    star.classList.add("star");
    const size = Math.random() * 3 + 1;
    star.style.cssText = 
        width: ${size}px;
        height: ${size}px;
        top: ${Math.random() * 100}%;
        left: ${Math.random() * 100}%;
        animation-delay: ${Math.random() * 3}s;
        animation-duration: ${Math.random() * 3 + 2}s;
    ;
    starsContainer.appendChild(star);
}

// ===== ACTIVE SIDEBAR =====
document.querySelectorAll(".sidebar a").forEach(link => {
    link.addEventListener("click", function () {
        document.querySelectorAll(".sidebar a").forEach(l => l.classList.remove("active"));
        this.classList.add("active");
    });
});