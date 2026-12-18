<?php
    session_start();
    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('권한이 없습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    if(!isset($_SESSION["csrf_token"]))
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    include "../db/db_con.php";

    $sql = "select * from users where user_id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>회원정보 수정</title>
        <link rel="stylesheet" href="../css/mypage_edit.css">
        <script src="./sign_up.js"></script>
    </head>
    <body>
        <?php include "../include/header.php" ?>
        
        <div class="mypage-edit-container">
            <h2>회원정보 수정</h2>
            <form class="mypage-edit-form" method="post" action="mypageedit_proc.php">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION["csrf_token"] ?>">

                <div class="mypage-edit-row">
                    <label>아이디</label>
                    <input value="<?php echo $row["user_id"]?>" disabled>
                </div>

                <div class="mypage-edit-row">
                    <label for="input_pw">비밀번호</label>
                    <input type="password" id="input_pw" name="input_pw" placeholder="새 비밀번호 입력">
                </div>

                <div class="mypage-edit-row">
                    <label for="input_pw2">비밀번호 확인</label>
                    <input type="password" id="input_pw2" name="input_pw2" placeholder="비밀번호 확인">
                </div>

                <div class="mypage-edit-row">
                    <label for="input_name">사용자명</label>
                    <input id="input_name" name="input_name" placeholder="<?php echo $row["user_name"]?>">
                </div>

                <div class="mypage-edit-row">
                    <label for="input_mail">이메일(선택)</label>
                    <input id="input_mail" name="input_mail" placeholder="<?php echo $row["user_mail"]?>">
                </div>

                <div class="mypage-edit-actions">
                    <input type="submit" value="수정완료">
                    <button type="button" onclick="history.back()">이전</button>
                </div>
            </form>
        </div>
    </body>
</html>
