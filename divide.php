<?php

mb_internal_encoding('UTF-8');

$name = trim(readline("Введите имя: "));
$surname = trim(readline("Введите фамилию: "));
$patronymic = trim(readline("Введите отчество: "));

$Surname = mb_strtoupper(mb_substr($surname, 0, 1, 'UTF-8'), 'UTF-8')
    . mb_substr($surname, 1, null, 'UTF-8');

$Name = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8')
    . mb_substr($name, 1, null, 'UTF-8');

$Patronymic = mb_strtoupper(mb_substr($patronymic, 0, 1, 'UTF-8'), 'UTF-8')
    . mb_substr($patronymic, 1, null, 'UTF-8');

$fullName = "$Surname $Name $Patronymic";

$initialName = mb_strtoupper(mb_substr($Name, 0, 1, 'UTF-8'), 'UTF-8');
$initialPatronymic = mb_strtoupper(mb_substr($Patronymic, 0, 1, 'UTF-8'), 'UTF-8');

$surnameAndInitials = "$Surname $initialName.$initialPatronymic.";

$initialSurname = mb_strtoupper(mb_substr($Surname, 0, 1, 'UTF-8'), 'UTF-8');
$fio = $initialSurname . $initialName . $initialPatronymic;

echo "Полное имя: '$fullName'" . PHP_EOL;
echo "Фамилия и инициалы: '$surnameAndInitials'" . PHP_EOL;
echo "Аббревиатура: '$fio'" . PHP_EOL;
