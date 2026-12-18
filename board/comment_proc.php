<?php
    session_start();
    include "../db/db_con.php";

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
            alert('권한이 없습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    $board_num = $_POST["board_num"];
    $user_id = $_SESSION["user_id"];
    $user_name = $_SESSION["user_name"];
    $content = $_POST["input_cmt"];
    
    if (empty($content)) {
        echo "<script>
            alert('댓글을 입력해주세요.');
            history.go(-1);
        </script>";
        exit;
    }

    $sql = "insert into comment (board_num, user_id, user_name, content) values (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "isss", $board_num, $user_id, $user_name, $content);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $sql = "select * from memboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $board_num);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    $row = mysqli_fetch_assoc($result);
    $comments = $row["comments"];
    $comments++;
    $views = $row["views"];
    $views--;
    
    $sql = "update memboard set comments = ?, views = ? where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "iii", $comments, $views, $board_num);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>location.href='mem_view.php?num=$board_num'</script>";
?>