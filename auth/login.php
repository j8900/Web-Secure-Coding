<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>로그인</title>
        <link rel="stylesheet" href="../css/login.css">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        
        <div class="login-container">
            <h2>로그인</h2>
            <form class="login-form" method="post" action="login_proc.php">
                <label for="input_id">아이디</label>
                <input id="input_id" name="input_id" type="text" placeholder="아이디 입력">

                <label for="input_pw">비밀번호</label>
                <input type="password" id="input_pw" name="input_pw" placeholder="비밀번호 입력">

                <div class="login-actions">
                    <input type="submit" value="로그인">
                    <button type="button" onclick="location.href='sign_up.php'">회원가입</button>
                </div>
            </form>
        </div>
    </body>
</html>
