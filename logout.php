<?php
session_start();
session_destroy();
header("Location: site.html");
exit;
