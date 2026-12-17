
document.addEventListener("DOMContentLoaded", function () {

    // Find the current page name
    const currentPage =
        window.location.pathname.split("/").pop() || "index.php";

    // Select all navigation links
    document.querySelectorAll(".nav-link").forEach(function (link) {

        const targetPage = link.getAttribute("href").split("/").pop();

        // Highlight the current page
        if (targetPage === currentPage) {

            document.querySelectorAll(".nav-link").forEach(item => {
                item.classList.remove("active");
            });

            link.classList.add("active");
        }

    });

});
