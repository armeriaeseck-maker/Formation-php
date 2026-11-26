<?php
$s = "123";
$hash = '$2y$10$IM0JcYJvSbZO.HeduXc6r.SwIF1DByrZmjY6xp4VHqV.7EvC5DVIS';
echo password_verify($s, $hash);
