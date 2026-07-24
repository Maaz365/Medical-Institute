const toggle = document.getElementById("menu-toggle");
const overlay = document.getElementById("sidebar-overlay");

if (localStorage.getItem("sidebar") === "collapsed") {
    document.body.classList.add("sidebar-collapsed");
}

toggle.addEventListener("click", function () {

    if (window.innerWidth <= 991) {

        document.body.classList.toggle("sidebar-open");

    } else {

        document.body.classList.toggle("sidebar-collapsed");

        localStorage.setItem(
            "sidebar",
            document.body.classList.contains("sidebar-collapsed")
                ? "collapsed"
                : "expanded"
        );

    }

});

overlay.addEventListener("click", function () {

    document.body.classList.remove("sidebar-open");

});

document.querySelectorAll(".submenu-toggle").forEach(toggle => {

    toggle.addEventListener("click", function (e) {

        e.preventDefault();

        this.parentElement.classList.toggle("open");

    });

});