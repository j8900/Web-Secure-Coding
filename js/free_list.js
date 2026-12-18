document.addEventListener("DOMContentLoaded", function() {
    const select = document.getElementById("order");
    const params = new URLSearchParams(window.location.search);
    const page = params.get("page");
    const order = params.get("order");

    select.addEventListener("change", function() {
        location.href = "./free_list.php?page="+page+"&order="+ this.value;
    });
});