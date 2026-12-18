<?php
    include "../db/db_con.php";

    if (!isset($_GET["num"]))
        echo "<script>location.href='./free_list.php</script>";

    $sql = "select * from freeboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_GET["num"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);    
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row == 0)
        echo "<script>location.href='./free_list.php'</script>";

    $views = $row["views"];
    $views++;
    $sql = "update freeboard set views = ? where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $views, $_GET["num"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);


    $sql = "select * from freeboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_GET["num"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);


    $num = $row["num"];
    $title = htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8');
    $content = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');
    $writer= htmlspecialchars($row["writer"], ENT_QUOTES, 'UTF-8');
    $write_time = $row["write_time"];
    $display_date = date("Y-m-d H:i", strtotime($row['write_time']));
    $views = $row["views"];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>자유 게시판</title>
        <link rel="stylesheet" href="../css/board_view.css?v=<?=time()?>">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <h2>자유게시판 View</h2>
        <div class="view-container">
            <table>
                <tr>
                    <td><i class='fa-solid fa-book'></i> <?php echo "제목:&nbsp; $title"?></td>
                    <td><i class='fa-solid fa-calendar-days'></i>&nbsp; <?php echo "$display_date"?></td>
                </tr>
                <tr>
                    <td><i class='fa-solid fa-user-pen'></i> <?php echo "작성자:&nbsp; $writer"?></td>
                    <td><i class= 'fa-solid fa-eye'></i> <?php echo "조회수&nbsp; {$views}"?></td>
                </tr>
                <tr>
                    <td colspan=2><div class="view-content"><?php echo nl2br($content); ?></div></td>
                </tr>
                <tr>
                    <td>
                        <form method="POST" action="free_edit.php">
                            <input type="hidden" name=num value="<?php echo $num ?>">
                            <input id="input_pass" name="input_pass" placeholder="비밀번호 입력">
                            <button type="submit" name="type" value="modify"><i class="fa-solid fa-pen-to-square"></i> 수정</button>
                            <button type="submit" name="type" value="delete"><i class="fa-solid fa-x"></i> 삭제</button>
                        </form>
                    </td>
                    <td class="view-list-btn">
                        <button onclick="location.href='free_list.php'"><i class="fa-solid fa-list-ul"></i> 게시글 목록</button>
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>