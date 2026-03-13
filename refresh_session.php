<?php
session_start();
require_once 'fungsi.php';

check_session_timeout();
echo "Session refreshed";