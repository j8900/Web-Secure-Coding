<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>네비게이션바</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
        <link rel="stylesheet" href="../css/header.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h1><button onclick="go_home()"><i class="fa-solid fa-gears"></i> GGEAR</button></h1>
                <nav>
                    <ul>
                        <li><button onclick="go_home()"><i class="fa-solid fa-house"></i> HOME &nbsp</button></li>
                        <li><button onclick="go_freeboard()"><i class="fa-solid fa-clipboard"></i> 자유 게시판 &nbsp</button></li>
                        <li><button onclick="go_memboard()"><i class="fa-solid fa-clipboard-user"></i> 회원 게시판 &nbsp</button></li>
                        <?php
                            if (session_status() === PHP_SESSION_NONE)
                                session_start();
                            
                            if(isset($_SESSION["user_id"])) {
                                echo '<li><button onclick="go_mypage()"><i class="fa-solid fa-user-plus"></i> 마이페이지&nbsp </button></li>';
                                echo '<li><button onclick="go_logout()"><i class="fa-solid fa-lock-open"></i> 로그아웃&nbsp</button></li>';
                                echo "<li><button>"."<i class='fa-solid fa-user-check'></i> [ ".htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8")." ]"."</button></li>";
                            }
                            else
                                echo '<li><button onclick="go_login()"><i class="fa-solid fa-user-lock"></i> 로그인</button></li>';
                        ?>
                    </ul>
                </nav>
            </div>
        </header>
        <script src="../js/header.js?v=<?=time()?>"></script>
    </body>
</html>