<?php

require_once '../app/helpers/Auth.php';

Auth::logout();

header('Location: login.php?logout=1');
exit;

?>