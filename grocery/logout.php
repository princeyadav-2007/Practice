
<?php

session_start();

require_once 'db.php';


$_SESSION = [];

session_destroy();

// Redirect to Homepage
header("Location: index.php?logout=1");
exit();

?>
