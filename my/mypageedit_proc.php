<?php
    if ($_POST["input_pw"] != $_POST["input_pw2"]) {
        echo "<script>
            alert('입력된 비밀번호가 일치하지 않습니다');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $input_pw = hash('sha256', $_POST["input_pw"]);
    $input_name = $_POST["input_name"];
    $input_mail = $_POST["input_mail"];

    $res = "";

    session_start();

    if (!isset($_SESSION["csrf_token"]) or !isset($_POST["csrf_token"]) or (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))) {
        echo "<script>
        alert('잘못된 요청입니다.');
        history.go(-1);
        </script>";
        exit;
    }

    $user_id = $_SESSION["user_id"];

    if (empty($_POST["input_pw"]) and empty($input_name) and empty($input_mail)) {
        echo "<script>
        alert('변경 사항이 없습니다.');
        location.href='./mypage_edit.php'
        </script>";
        exit;
    }

    if(!empty($_POST["input_pw"])) {
        $sql = "update users set user_pw = ? where user_id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $input_pw, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $res .= "[비밀번호] ";
    }

    if(!empty($input_name)) {
        $sql = "update users set user_name = ? where user_id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $input_name, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $res.= "[사용자명] ";
    }

    if(!empty($input_mail)) {
        $sql = "update users set user_mail = ? where user_id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $input_mail, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $res .= "[이메일] ";
    }
    
    mysqli_close($con);

    echo "<script>
        alert('{$res}이(가) 수정되었습니다.');
        location.href='./mypage.php'
        </script>";
?>