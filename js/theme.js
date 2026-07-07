// Apply saved theme on page load
if (localStorage.getItem("theme") === "dark") {
    document.documentElement.classList.add("dark-mode");
}

document.addEventListener("DOMContentLoaded", function () {

    const btn = document.getElementById("themeToggle");

    if (!btn) return;

    if (document.documentElement.classList.contains("dark-mode")) {
        btn.innerHTML = "☀ Light";
    } else {
        btn.innerHTML = "🌙 Dark";
    }

    btn.addEventListener("click", function () {

        document.documentElement.classList.toggle("dark-mode");

        if (document.documentElement.classList.contains("dark-mode")) {

            localStorage.setItem("theme","dark");

            btn.innerHTML="☀ Light";

        } else {

            localStorage.setItem("theme","light");

            btn.innerHTML="🌙 Dark";

        }

    });

});