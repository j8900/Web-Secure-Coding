<?php
    session_start();
    date_default_timezone_set("Asia/Seoul");

    if (!isset($_SESSION["user_id"])) {
        echo "<script>
        alert('회원만 이용가능합니다.');
        location.href='../auth/login.php';
        </script>";
        exit;
    }

    $input_title = $_POST["input_title"];
    $user_id = $_SESSION["user_id"];
    $user_name = $_SESSION["user_name"];
    $input_cont = $_POST["input_cont"];

    if (empty($input_title)) {
        echo "<script>
            alert('게시글 제목을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $sql = "select write_time from memboard where user_id = ? order by write_time desc limit 3";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    $times = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $times[] = strtotime($row['write_time']);
    }

    if (count($times) >= 3) {
        $last_time = $times[0];
        $third_time = $times[2];

        if (($last_time - $third_time) <= 60 && (time() - $last_time) < 60) {
            echo "<script>
                alert('짧은 시간 내에 다수의 게시물이 작성되었습니다.\\n잠시 후 시도해주세요');
                history.go(-1);
            </script>";
            exit;
        }
    }

    /* 파일 처리 부분 */
    if (isset($_FILES["input_file"]["name"]))
        $file_name = $_FILES["input_file"]["name"];
    else
        $file_name = "";


    if (isset($_FILES["input_file"]["tmp_name"]))
        $file_tmp = $_FILES["input_file"]["tmp_name"];
    else
        $file_tmp = "";


    if (isset($_FILES["input_file"]["error"]))
        $file_error = $_FILES["input_file"]["error"];
    else
        $file_error = 4;

    $file_copy = "";


    if ($file_error === UPLOAD_ERR_OK && $file_name != "") {
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        
        $allowed = ['jpg', 'jpeg', 'png', 'txt'];
        if (!in_array($ext, $allowed, true)) {
            echo "<script>
                alert('허용되지 않은 파일 형식입니다.');
                history.go(-1);
            </script>";
            exit;
        }


        $file_copy = date("Ymd_His") . "." . $ext;

        $upload_dir = "../uploads/";

        if (!move_uploaded_file($file_tmp, $upload_dir . $file_copy)) {
            echo "<script>
                alert('파일 업로드에 실패하였습니다.');
                history.go(-1);
            </script>";
            exit;
        }
    }

    $sql = "insert into memboard (title, content, user_id, user_name, file_name, file_copy) values (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $input_title, $input_cont, $user_id, $user_name, $file_name, $file_copy);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 작성되었습니다');
        location.href='./mem_list.php';
    </script>"
?>