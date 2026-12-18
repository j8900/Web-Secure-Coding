<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>회원가입</title>
        <link rel="stylesheet" href="../css/sign_up.css?v=<?=time()?>">
        <script src="../js/sign_up.js?v=<?=time()?>"></script>
    </head>
    <body>
        <?php include "../include/header.php" ?>

        <div class="signup-container">
            <h2>회원가입</h2>
            <form class="signup-form" method="post" action="signup_proc.php">

                <div class="signup-row">
                    <label for="input_id">아이디</label>
                    <input id="input_id" name="input_id" type="text" placeholder="아이디 입력">
                    <input type="button" value="중복체크" onclick="id_check()">
                </div>
                <span id="check_result"></span>

                <div class="signup-row">
                    <label for="input_pw">비밀번호</label>
                    <input type="password" id="input_pw" name="input_pw" placeholder="비밀번호 입력">
                </div>
                <span class="pw-guide">
                    ※ 특수문자, 대소문자를 포함하여 8자 이상으로 입력해주세요.
                </span>

                <div class="signup-row">
                    <label for="input_pw2">비밀번호 확인</label>
                    <input type="password" id="input_pw2" name="input_pw2" placeholder="비밀번호 확인">
                </div>

                <div class="signup-row">
                    <label for="input_name">사용자명</label>
                    <input id="input_name" name="input_name" type="text" placeholder="이름 입력">
                </div>

                <div class="signup-row">
                    <label for="input_mail">이메일(선택)</label>
                    <input id="input_mail" name="input_mail" type="email" placeholder="이메일 입력">
                </div>

                <div class="signup-actions">
                    <input type="submit" value="회원가입">
                    <button type="button" onclick="history.back()">이전</button>
                </div>
            </form>
        </div>
    </body>
</html>
