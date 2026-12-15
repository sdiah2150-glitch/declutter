<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/auth.php';
logout_user(); flash('success','Berhasil logout.'); redirect('/index.php');
