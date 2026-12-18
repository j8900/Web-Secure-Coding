<?php
    session_start();
    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('권한이 없습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";


    $sql = "select * from users where user_id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (empty($row["user_mail"]))
        $user_mail = "이메일 미등록";
    else
        $user_mail = $row["user_mail"];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>마이페이지</title>
        <link rel="stylesheet" href="../css/mypage.css">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        
        <div class="mypage-container">
            <h2>마이페이지</h2>
            <form class="mypage-form">
                <div class="mypage-row">
                    <label>아이디</label>
                    <input value="<?php echo $row["user_id"]?>" disabled>
                </div>

                <div class="mypage-row">
                    <label>사용자명</label>
                    <input value="<?php echo $row["user_name"]?>" disabled>
                </div>

                <div class="mypage-row">
                    <label>이메일(선택)</label>
                    <input value="<?php echo $user_mail?>" disabled>
                </div>

                <div class="mypage-actions">
                    <input type="button" onclick="location.href='./mypage_edit.php'" value="회원정보 수정">
                </div>
            </form>
        </div>
    </body>
</html>