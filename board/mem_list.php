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
    date_default_timezone_set("Asia/Seoul");


    $sql = "select count(*) as total from memboard";
    $result = mysqli_query($con, $sql);
    $_result = mysqli_fetch_assoc($result);
    $count = $_result["total"];

    $limit = 5;

    $total_page = ceil($count/$limit);

    if(!isset($_GET['page']) or !ctype_digit($_GET['page']))
        $page = 1;
    else
        $page = $_GET["page"];


    if (($page<1) or ($page > $total_page))
        $page = 1;

    $offset = ($page-1)*$limit;

    if (!isset($_GET["order"]))
        $order = "num";
    else
        $order = $_GET["order"];

    if ($order != "views" and $order != "likes")
        $order = "num";

    $sql = "select * from memboard order by $order desc limit $limit offset $offset";
    $result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>회원 게시판</title>
        <script src="../js/mem_list.js?v=<?=time()?>"></script>
        <link rel="stylesheet" href="../css/board_list.css?v=<?=time()?>">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    </head>
    <body>
        <?php include "../include/header.php"; ?>
        <h2><i class="fa-solid fa-users"></i> 회원 게시판</h2>
        <form method="get" action="./mem_search.php">
            <select id="input_select" name="input_select">
                <option value="title">제목</option>
                <option value="writer">작성자</option>
            </select>
            <input id="input_search" name="input_search" placeholder="검색어 입력" size="80">
            <input type="submit" value="검색">
        </form>
        <select id="order">
            <option value="recent" <?= ($_GET['order'] ?? '') == 'recent' ? 'selected' : '' ?>>최신순</option>
            <option value="views" <?= ($_GET['order'] ?? '') == 'views' ? 'selected' : '' ?>>조회순</option>
            <option value="likes" <?= ($_GET['order'] ?? '') == 'likes' ? 'selected' : '' ?>>추천순</option>
        </select>

        <table>
            <?php
            if (mysqli_num_rows($result)>0) {
                echo "<tr>";
                echo "<th>No.</th>";
                echo "<th width='800'>제목 <i class='fa-solid fa-book'></i></th>";
                echo "<th>작성자 <i class='fa-solid fa-user-pen'></i></th>";
                echo "<th>날짜 <i class='fa-solid fa-calendar-days'></i></th>";
                echo "<th>조회 <i class= 'fa-solid fa-eye'></i></th>";
                echo "<th>추천 <i class='fa-solid fa-thumbs-up'></i></th>";
                echo "</tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    $today_date = date("Y-m-d");
                    $write_day = substr($row['write_time'], 0, 10);

                    if ($write_day == $today_date)
                        $display_time = date("H:i", strtotime($row['write_time']));
                    else
                        $display_time = $write_day;

                    if ($row["comments"] <= 0)
                        $comments = "";
                    else
                        $comments = "<strong>[{$row['comments']}]</strong>";

                    $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
                    $user_name = htmlspecialchars($row['user_name'], ENT_QUOTES, 'UTF-8');

                    echo "<tr onclick=\"location.href='mem_view.php?num={$row['num']}'\" style='cursor:pointer'>";
                    echo "<td>{$row['num']}</td>";
                    if (empty($row["file_name"]))
                        echo "<td>{$title}&nbsp; $comments</td>";
                    else
                        echo "<td>{$title}&nbsp; $comments &nbsp; <i class='fa-solid fa-file'></i></td>";
                    echo "<td>{$user_name}</td>";
                    echo "<td>{$display_time}</td>";
                    echo "<td>{$row['views']}</td>";
                    echo "<td>{$row['likes']}</td>";
                    echo "</tr>";
                }
            }
            else {
                echo "<tr><td colspan='6' class='no-posts'>등록된 글이 없습니다.</td></tr>";
            }
            ?>
        </table>
        <div>
            <?php
            for ($i=1;$i<=$total_page;$i++) {
                if ($i == $page)
                    echo "<b>[{$i}]</b> ";
                else
                    echo "<a href='mem_list.php?page={$i}&order={$order}'>$i</a> ";
            }
            ?>
        </div>
        <input type="button" onclick="location.href='./mem_write.php'" value="게시글 작성">
    </body>
</html>