<?php
if ($_GET['randomId'] != "l8axGFkAmVr5sQkXIDCpLs7FYNFSw9IyRsO3AqeoVx2Bwzh8qbRGHEhJvCbWBQ_T") {
    echo "Access Denied";
    exit();
}

// display the HTML code:
echo stripslashes($_POST['wproPreviewHTML']);

?>  
