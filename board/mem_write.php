<?php
    session_start();
    if (!isset($_SESSION["user_id"])) {
        echo "<script>
        alert('회원만 이용가능합니다.');
        location.href='../auth/login.php';
        </script>";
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
        <h2>게시글 작성</h2>

        <div class="edit-container">
            <form class="edit-form" method="post" action="memwrite_proc.php" enctype="multipart/form-data">
                <div class="edit-row">
                    <label for="input_title">제목 <i class="fa-solid fa-pen-to-square"></i></label>
                    <input id="input_title" name="input_title" type="text" placeholder="제목 입력">
                </div>

                <label for="input_cont">본문 <i class="fa-solid fa-pen-to-square"></i></label>
                <textarea id="input_cont" name="input_cont" placeholder="내용을 입력하세요"></textarea>

                <div class="edit-row">
                    <label for="input_file">파일 첨부 <i class="fa-solid fa-paperclip"></i></label>
                    <input type="file" id="input_file" name="input_file">
                </div>

                <div class="edit-actions">
                    <input type="submit" value="작성">
                    <input type="button" onclick="location.href='mem_list.php'" value="목록으로">
                </div>
            </form>
        </div>
    </body>
</html>
