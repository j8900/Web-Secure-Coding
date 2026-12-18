function id_check() {
    let input_id = document.getElementById("input_id").value;

    fetch("id_check.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "input_id=" + input_id
    })

    .then(response => response.text())
    .then(data => {
        if(data == "none")
            document.getElementById("check_result").innerText = "\n아이디를 입력해주세요";
        else
            document.getElementById("check_result").innerText = "\n"+input_id+"은(는) "+data;
    })
}