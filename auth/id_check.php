<?php
    $input_id = $_POST["input_id"];
    if (empty($input_id)) {
        echo "none";
        exit;
    }

    include "../db/db_con.php";

    $sql = "select 1 from users where user_id= ? limit 0,1";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $input_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $count = mysqli_stmt_num_rows($stmt);

    if ($count > 0)
        echo "이미 사용중인 아이디입니다.";
    else
        echo "사용 가능한 아이디입니다.";
?>