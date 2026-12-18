<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>GGEAR</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
        <link rel="stylesheet" href="../css/index.css">
    </head>
    <body>
        <?php include "../include/header.php" ?>
        <main>
            <div class="container">
                <h4>Welcome</h4>
                <?php
                if (session_status() === PHP_SESSION_NONE)
                    session_start();

                if (!isset($_SESSION["user_id"]))
                    echo "<h2>Web <span></span></h2>";
                else
                    echo "<h2>Logged In <span></span></h2>"
                ?>
                <p>101 110 011 010 111 000 101 010 011 001 110 101</p>
                <br>
                <button class="velog">Velog Document</button><br>
                <button class="shield"><i class="fa-solid fa-shield-virus"></i></button>
            </div>
        </main>
        <?php
        if (isset($_SESSION["user_name"]))
            $user_name = $_SESSION["user_name"];
        else
            $user_name = "";
        ?>
        <script>const user_name = "<?php echo $user_name; ?>"</script>
        <script src="../js/index.js?v=<?=time()?>"></script>
    </body>
</html>