<?php

do {
    $password = readline("Введіть слово: ");
} while ($password !== ucfirst($password));
print "Ваш новий пароль: " . $password . "\n";

while (true) {
    $input = readline("Введіть щось: ");

    if (is_numeric($input)) {
        break;
    }
}

for ($i = 21; $i >= 1; $i--) {
    if ($i % 3 != 0) {
        continue;
    }
    print $i;
}
