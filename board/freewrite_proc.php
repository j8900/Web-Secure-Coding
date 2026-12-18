<?php
    session_start();

    $captcha = $_POST['captcha'] ?? '';

    if (!isset($_SESSION['captcha']) || strtoupper(trim($captcha)) !== $_SESSION['captcha']) {
        echo "<script>
            alert('보안문자가 일치하지 않습니다.');
            history.back();
        </script>";
        exit;
    }
    unset($_SESSION['captcha']);

    $input_title = $_POST["input_title"];
    $input_name = $_POST["input_name"];
    $input_cont = $_POST["input_cont"];
    $input_pass = $_POST["input_pass"];

    if (empty($input_title)) {
        echo "<script>
            alert('게시글 제목을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (empty($input_name)) {
        echo "<script>
            alert('작성자명을 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    if (empty($input_pass)) {
        echo "<script>
            alert('게시글 비밀번호를 입력해주세요');
            history.go(-1);
        </script>";
        exit;
    }

    include "../db/db_con.php";

    $sql = "insert into freeboard (title, content, writer, password) values (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $input_title, $input_cont, $input_name, $input_pass);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($con);

    echo "<script>
        alert('게시글이 작성되었습니다');
        location.href='./free_list.php';
    </script>"
?>