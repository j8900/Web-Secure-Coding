<?php
    include "../db/db_con.php";

    $num = $_POST["num"];
    $input_pass = $_POST["input_pass"];
    $input_title = $_POST["input_title"];
    $input_cont = $_POST["input_cont"];

    $sql = "SELECT password FROM freeboard WHERE num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $num);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        echo "<script>
            alert('잘못된 요청입니다.');
            history.go(-1);
        </script>";
        exit;
    }

    $db_pass = $row["password"];
    if ($db_pass != $input_pass) {
        echo "<script>
            alert('비밀번호가 일치하지 않습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    $sql = "UPDATE freeboard SET title = ?, content = ? WHERE num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $input_title, $input_cont, $num);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_close($con);

    echo "<script>
        alert('게시글이 수정되었습니다.');
        location.href='./free_view.php?num=$num';
    </script>";
?>