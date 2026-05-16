<?php
session_start();
session_destroy();
header('Location: /smartclinic/login.php');
exit;