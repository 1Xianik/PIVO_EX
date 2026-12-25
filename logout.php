<?php
require 'db.php';
session_destroy();
go('auth.php');