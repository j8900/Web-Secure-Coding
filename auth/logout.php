<?php
    session_start();
    session_unset();
    session_destroy();

    echo "<script>location.href='../main/index.php'</script>"
?>