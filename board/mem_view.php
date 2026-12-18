<?php
    session_start();
    if (!isset($_SESSION["user_id"])) {
        echo "<script>
        alert('회원만 이용가능합니다.');
        location.href='../auth/login.php';
        </script>";
        exit;
    }

    include "../db/db_con.php";

    if (!isset($_GET["num"]))
        echo "<script>location.href='./mem_list.php</script>";

    $sql = "select * from memboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_GET["num"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row == 0)
        echo "<script>location.href='./mem_list.php'</script>";

    $views = $row["views"];
    $views++;
    $sql = "update memboard set views= ? where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $views, $_GET["num"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $sql = "select * from memboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_GET["num"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $num = $row["num"];
    $title = htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8');
    $content = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');
    $user_name= htmlspecialchars($row["user_name"], ENT_QUOTES, 'UTF-8');
    $userid = $row["user_id"];
    $write_time = $row["write_time"];
    $display_date = date("Y-m-d H:i", strtotime($row['write_time']));
    $views = $row["views"];
    $likes = $row["likes"];
    $comments = $row["comments"];
    $file_name = $row["file_name"];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>회원 게시판</title>
        <link rel="stylesheet" href="../css/board_view.css?v=<?=time()?>">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <h2>회원게시판 View</h2>
        <div class="view-container">
            <table>
                <tr>
                    <td><i class='fa-solid fa-book'></i> <?php echo "제목:&nbsp $title"?></td>
                    <td><i class='fa-solid fa-calendar-days'></i> &nbsp <?php echo "$display_date"?></td>
                </tr>
                <tr>
                    <td><i class='fa-solid fa-user-pen'></i> <?php echo "작성자:&nbsp $user_name"?></td>
                    <td><i class= 'fa-solid fa-eye'></i> <?php echo "조회수 {$views}"?>  &nbsp;&nbsp;  <i class='fa-solid fa-thumbs-up'></i> <?php echo "추천수 {$likes}"?> &nbsp;&nbsp; <i class="fa-solid fa-comment"></i> &nbsp<?php echo "댓글 {$comments}"?></td>
                </tr>
                <tr>
                    <td colspan=2><div class="view-content"><?php echo nl2br($content); ?></div></td>
                </tr>
                <?php
                if (!empty($file_name)) {
                    echo "
                    <tr>
                        <td colspan='2' class='file-cell'>
                            <i class='fa-solid fa-paperclip'></i> 첨부파일:
                            <a href='download.php?num=$num'>$file_name &nbsp;<i class='fa-solid fa-download'></i></a>
                        </td>
                    </tr>
                    ";
                }
                ?>
                <tr>
                    <td>
                        <form method="POST" action="mem_edit.php">
                            <input type="hidden" name=num value="<?php echo $num ?>">
                            <button type="submit" name="type" value="likes"><i class="fa-solid fa-thumbs-up"></i> 추천</button>
                            <?php
                                if (isset($_SESSION["user_id"])) {
                                    if ($userid == $_SESSION["user_id"]) {
                                    echo '<button type="submit" name="type" value="modify"><i class="fa-solid fa-pen-to-square"></i> 수정</button>';
                                    echo '<button type="submit" name="type" value="delete"><i class="fa-solid fa-x"></i> 삭제</button>';
                                    }
                                }
                            ?>
                        </form>
                    </td>
                    <td class="view-list-btn">
                        <button onclick="location.href='mem_list.php'"><i class="fa-solid fa-list-ul"></i> 게시글 목록</button>
                    </td>
                </tr>
            </table>
        </div>

        <div class="comment-form">
            <form method="post" action="comment_proc.php">
                <input type="hidden" name="board_num" value="<?php echo $num; ?>">
                <textarea name="input_cmt" placeholder="댓글을 입력하세요"></textarea>
                <input type="submit" value="등록">
            </form>
        </div>

        <div class="comment-list">
            <?php
            $sql = "select * from comment where board_num=$num order by id";
            $result = mysqli_query($con, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $user_name = htmlspecialchars($row["user_name"], ENT_QUOTES, 'UTF-8');
                    $content = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');

                    echo "<div class='comment'>";
                    echo "<b>{$user_name}</b> <span class='date'>{$row['write_time']}</span><br>";
                    echo "<div class='comment-text'>" . nl2br($content) . "</div>";

                    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']) {
                        echo "<div class='comment-actions'>
                        <a class='comment-action' href='comment_delete.php?comment_id={$row['id']}&board_num={$num}'>[삭제]</a>
                        </div>";
                    }
                    echo "</div>";
                }
            }
            else
                echo "<p>아직 댓글이 없습니다.</p>";
            ?>
        </div>
    </body>
</html>