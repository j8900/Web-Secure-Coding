<?php
    if (empty($_POST["input_id"])) {
        echo "<script>
            alert('아이디를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (empty($_POST["input_pw"])) {
        echo "<script>
            alert('비밀번호를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $input_id = $_POST["input_id"];
    $input_pw = hash('sha256', $_POST["input_pw"]);

    $sql = "select user_pw, user_id, user_name from user where user_id = ? limit 0,1";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $input_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        mysqli_close($con);

        echo "<script>
            alert('정보가 일치하지 않습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    mysqli_stmt_bind_result($stmt, $db_pass, $db_user_id, $db_user_name);
    mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    if ($input_pw == $db_pass) {
        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"] = $db_user_id;
        $_SESSION["user_name"] = $db_user_name;

        echo "<script>
            alert('로그인 완료');
            location.href='../main/index.php';
        </script>";
    }
    else {
        echo "<script>
            alert('정보가 일치하지 않습니다.');
            history.go(-1);
        </script>";
    }
?>