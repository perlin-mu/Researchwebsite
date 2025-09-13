<?php
session_start();
session_destroy();
header("Location: /RESEARCH_VCMT/index.php");
exit();
