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

    include "../db/db_con.php";

    $num = $_POST["num"];
    $sql = "select num from memboard where num = ? and user_id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "is", $num, $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) === 0) {
        echo "<script>
            alert('권한이 없습니다.');
            history.go(-1);
        </script>";
        exit;
    }

    $input_title = $_POST["input_title"];
    $input_cont = $_POST["input_cont"];
    
    $sql = "select file_name, file_copy from memboard where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $num);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    
    $row = mysqli_fetch_assoc($result);
    $ex_file_name = $row["file_name"];
    $ex_file_copy = $row["file_copy"];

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


    if (isset($_POST["file_delete"]) && $_POST["file_delete"] == "1") {
        if(!empty($ex_file_copy)) {
            $filepath = "../uploads/".$ex_file_copy;
            unlink($filepath);
            $file_name = "";
            $file_copy = "";
        }
    }
    else if ($file_error === UPLOAD_ERR_OK && $file_name != "") {
        if(!empty($ex_file_copy)) {
            $filepath = "../uploads/".$ex_file_copy;
            unlink($filepath);
        }

        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'txt'];
        if (!in_array($ext, $allowed, true)) {
            echo "<script>
                alert('허용되지 않은 파일 형식입니다.');
                history.go(-2);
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
    else {
        $file_name = $ex_file_name;
        $file_copy = $ex_file_copy;
    }

    $sql = "update memboard set title = ?, content = ?, file_name = ?, file_copy = ? where num = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $input_title, $input_cont, $file_name, $file_copy, $num);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 수정되었습니다.');
        location.href='./mem_view.php?num=$num';
    </script>";
?>