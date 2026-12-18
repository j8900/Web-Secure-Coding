<?php
    $num = $_POST["num"];
    $type = $_POST["type"];

    include "../db/db_con.php";
    session_start();
    if (!isset($_SESSION["user_id"])) {
        echo "<script>
        alert('회원만 이용가능합니다.');
        location.href='../auth/login.php';
        </script>";
        exit;
    }

    $sql = "select * from memboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $num);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        echo "<script>history.go(-1);</script>";
        exit;
    }

    $title = $row["title"];
    $content = $row["content"];
    $user_id = $row["user_id"];
    $writer = $row["user_name"];
    $likes = $row["likes"];
    $views = $row["views"];
    $file_name = $row["file_name"];
    $file_copy = $row["file_copy"];

    if ($user_id != $_SESSION["user_id"]) {
        echo "<script>
            alert('권한이 없습니다.');
            location.href='./mem_list.php';
        </script>";
        exit;
    }


    if ($type == "delete") {
        if(!empty($file_copy)) {
            $filepath = "../uploads/".$file_copy;
            unlink($filepath);
        }

        $sql = "delete from memboard where num = ? and user_id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "is", $num, $_SESSION["user_id"]);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            echo "<script>
                alert('권한이 없습니다.');
                history.go(-1);
            </script>";
            exit;
        }
        mysqli_stmt_close($stmt);

        echo "<script>
            alert('게시글이 삭제되었습니다');
            location.href='./mem_list.php';
        </script>";
        exit;
    }
    else if ($type == "likes") {
        $user_id = $_SESSION["user_id"];
        
        $sql = "select * from likes where board_num=? and user_id= ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "is", $num, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $count = mysqli_stmt_num_rows($stmt);
        mysqli_stmt_close($stmt);

        if ($count <= 0) {
            $sql = "insert into likes (board_num, user_id) values (?, ?)";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "is", $num, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $likes++;
            $views--;

            $sql = "update memboard set likes=$likes, views=$views where num = ?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "i", $num);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            echo "<script>location.href='mem_view.php?num=$num'</script>";
            exit;
        }
        else {
            $views--;
            $sql = "update memboard set likes=$likes, views=$views where num = ?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "i", $num);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            echo "<script>
                alert('이미 추천한 글입니다.');
                location.href='mem_view.php?num=$num';
                exit;
            </script>";
        }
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
        <title>회원 게시판</title>
        <link rel="stylesheet" href="../css/board_edit.css?v=<?=time()?>">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <h2>게시글 수정</h2>

        <div class="edit-container">
            <form class="edit-form" method="post" action="memedit_proc.php" enctype="multipart/form-data">
                <input type="hidden" id="num" name="num" value="<?php echo $num?>">

                <div class="edit-row">
                    <label for="input_title">제목 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_title" name="input_title" type="text" value="<?php echo $title ?>">
                </div>

                <label for="input_cont">본문 <i class="fa-solid fa-pen-to-square"></i></label>
                <textarea id="input_cont" name="input_cont"><?php echo $content ?></textarea>

                <div class="edit-row">
                    <label for="input_file">파일 수정 <i class="fa-solid fa-paperclip"></i></label>
                    <?php
                    if (!empty($file_name))
                        echo  '<strong>[기존]</strong>'.$file_name.'<i class="fa-solid fa-arrows-rotate"></i>';
                    ?>
                    <input type="file" id="input_file" name="input_file">
                </div>

                <?php  
                if (!empty($file_name)) {
                    echo '
                    <div class="edit-row">
                        <label for="file_delete">파일 삭제</label>
                        <input type="checkbox" id="file_delete" name="file_delete" value="1">
                    </div>
                    ';
                }
                ?>

                <div class="edit-actions">
                    <input type="submit" value="수정 완료">
                    <input type="button" onclick="location.href='mem_view.php?num=<?php echo $num?>'" value="뒤로가기">
                </div>
            </form>
        </div>
    </body>
</html>
