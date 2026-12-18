<?php
    $num = $_POST["num"];
    $input_pass = $_POST["input_pass"];
    $type = $_POST["type"];

    if (empty($input_pass) or !ctype_digit($input_pass) or strlen($input_pass)!=4) {
        echo "<script>
            alert('비밀번호 숫자 4자리를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $sql = "select * from freeboard where num= ? and password= ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $num, $input_pass);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        echo "<script>
            alert('비밀번호가 일치하지 않습니다');
            history.go(-1);
        </script>";
        exit;
    }

    $title = $row["title"];
    $content = $row["content"];
    $writer = $row["writer"];

    if ($type == "delete") {
        $sql = "delete from freeboard where num = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "i", $num);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        echo "<script>
            alert('게시글이 삭제되었습니다');
            location.href='./free_list.php';
        </script>";
        exit;
    }
    else if ($type != "modify") {
        echo "<script>history.go(-1)</script>";
        exit;
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>자유 게시판</title>
        <link rel="stylesheet" href="../css/board_edit.css?v=<?=time()?>">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <h2>게시글 수정</h2>

        <div class="edit-container">
            <form class="edit-form" method="post" action="freeedit_proc.php">
                <input type="hidden" id="num" name="num" value="<?php echo $num?>">
                <input type="hidden" name="input_pass" value="<?php echo $input_pass?>">

                <div class="edit-row">
                    <label for="input_title">제목 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_title" name="input_title" type="text" value="<?php echo $title ?>">
                </div>

                <div class="edit-row">
                    <label>작성자명</label>
                    <input type="text" value="<?php echo $writer ?>" disabled>
                </div>

                <label for="input_cont">본문 <i class="fa-solid fa-pen-to-square"></i></label>
                <textarea id="input_cont" name="input_cont"><?php echo $content ?></textarea>

                <div class="edit-actions">
                    <input type="submit" value="수정 완료">
                    <input type="button" onclick="location.href='free_view.php?num=<?php echo $num?>'" value="뒤로가기">
                </div>
            </form>
        </div>
    </body>
</html>
