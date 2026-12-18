<?php
    include "../db/db_con.php";
    date_default_timezone_set("Asia/Seoul");

    if (!isset($_GET['input_select']))
        $input_select = "title";
    else
        $input_select = $_GET['input_select'];

    if (($input_select != "title") and ($input_select != "writer"))
        $input_select = "title";


    if (!isset($_GET['input_search']))
        $input_search = "";
    else
        $input_search = $_GET['input_search'];


    $sql = "select count(*) as total from freeboard where ($input_select like concat('%', ?, '%'))";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $input_search);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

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

    $sql = "select * from freeboard where $input_select like concat('%',?,'%') order by $order desc limit ? offset ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sii", $input_search, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>자유 게시판</title>
        <script src="../js/free_search.js"></script>
        <link rel="stylesheet" href="../css/board_list.css?v=<?=time()?>">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    </head>
    <body>
        <?php include "../include/header.php"; ?>
        <h2><i class="fa-solid fa-comments"></i> 자유 게시판</h2>
        <form method="get" action="./free_search.php">
            <select id="input_select" name="input_select">
                <option value="title" <?php if ($input_select=="title") echo "selected"; ?>>제목</option>
                <option value="writer" <?php if ($input_select=="writer") echo "selected"; ?>>작성자</option>
            </select>
            <?php
                if($_GET["input_search"] != "")
                    $pholder = htmlspecialchars($_GET["input_search"], ENT_QUOTES, 'UTF-8');
                else
                    $pholder="검색어 입력";
            ?>

            <input id="input_search" name="input_search" placeholder="<?php echo $pholder; ?>" size="80">
            <input type="submit" value="검색">
        </form>
        <select id="order">
            <option value="recent" <?= ($_GET['order'] ?? '') == 'recent' ? 'selected' : '' ?>>최신순</option>
            <option value="views" <?= ($_GET['order'] ?? '') == 'views' ? 'selected' : '' ?>>조회순</option>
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
                echo "</tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    $today_date = date("Y-m-d");
                    $write_day = substr($row['write_time'], 0, 10);

                    if ($write_day == $today_date)
                        $display_time = date("H:i", strtotime($row['write_time']));
                    else
                        $display_time = $write_day;
                    
                    $title = htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8');
                    $writer= htmlspecialchars($row["writer"], ENT_QUOTES, 'UTF-8');

                    echo "<tr onclick=\"location.href='free_view.php?num={$row['num']}'\" style='cursor:pointer'>";
                    echo "<td>{$row['num']}</td>";
                    echo "<td>{$title}</td>";
                    echo "<td>{$writer}</td>";
                    echo "<td>{$display_time}</td>";
                    echo "<td>{$row['views']}</td>";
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
                    echo "<a href='free_search.php?page={$i}&input_select={$input_select}&input_search={$input_search}&order={$order}'>$i</a> ";
            }
            ?>
        </div>
        <input type="button" onclick="location.href='./free_write.php'" value="게시글 작성">
    </body>
</html>