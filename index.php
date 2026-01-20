<?php

declare(strict_types=1);

ini_set("display_error",1);

$page = $_GET["PAGE"];

require __DIR__ . "/{$page}.php";
