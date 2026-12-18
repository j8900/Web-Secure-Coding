document.addEventListener("DOMContentLoaded", function() {
    const select = document.getElementById("order");
    const params = new URLSearchParams(window.location.search);
    const page = params.get("page");
    const order = params.get("order");
    const input_select = params.get("input_select");
    const input_search = params.get("input_search");

    select.addEventListener("change", function() {
        location.href = "./free_search.php?page="+page+"&input_select="+input_select+"&input_search="+input_search
                        +"&order="+ this.value;
    });
});