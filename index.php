<?php
$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "7";
$lab_title = "Сортировка массивов. Визуализация алгоритмов.";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title";

if (!isset($_POST['element0'])) {
    echo "<!DOCTYPE html>";
    echo "<html lang='ru'><head><meta charset='UTF-8'><title>Ошибка</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap' rel='stylesheet'>";
    echo "<link rel='stylesheet' href='style.css'>";
    echo "</head><body>";
    echo "<div class='container'>";
    echo "<h2>Ошибка</h2>";
    echo "<p>Массив не задан. Сортировка невозможна.</p>";
    echo '<a href="input.php" class="back-link">Вернуться к вводу данных</a>';
    echo "</div></body></html>";
    exit();
}


$elementCount = isset($_POST['elementCount']) ? (int)$_POST['elementCount'] : 1;
$arr = [];
$invalid_elements = [];

for ($i = 0; $i < $elementCount; $i++) {
    $key = 'element' . $i;
    if (isset($_POST[$key])) {
        $value = trim($_POST[$key]);
        if ($value === '') {
            $invalid_elements[] = $i;
        } elseif (is_numeric(str_replace(',', '.', $value))) {
            $arr[] = (float)str_replace(',', '.', $value);
        } else {
            $invalid_elements[] = $i;
        }
    }
}

// ошибки
if (count($arr) == 0) {
    echo "<!DOCTYPE html>";
    echo "<html lang='ru'><head><meta charset='UTF-8'><title>Ошибка</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap' rel='stylesheet'>";
    echo "<link rel='stylesheet' href='style.css'>";
    echo "</head><body>";
    echo "<div class='container'>";
    echo "<h2>Ошибка</h2>";
    echo "<p>Массив пуст. Сортировка невозможна.</p>";
    echo '<a href="input.php" class="back-link">Вернуться к вводу данных</a>';
    echo "</div></body></html>";
    exit();
}

if (!empty($invalid_elements)) {
    echo "<!DOCTYPE html>";
    echo "<html lang='ru'><head><meta charset='UTF-8'><title>Ошибка валидации</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap' rel='stylesheet'>";
    echo "<link rel='stylesheet' href='style.css'>";
    echo "</head><body>";
    echo "<div class='container'>";
    echo "<h2>Ошибка валидации</h2>";
    echo "<p>Следующие элементы не являются числами: ";
    foreach ($invalid_elements as $idx) {
        echo ($idx + 1) . " ";
    }
    echo "</p>";
    echo '<a href="input.php" class="back-link">Вернуться к вводу данных</a>';
    echo "</div></body></html>";
    exit();
}


$algorithm = isset($_POST['algorithm']) ? $_POST['algorithm'] : 'selection';

$algorithm_names = [
    'selection' => 'Сортировка выбором',
    'bubble' => 'Пузырьковая сортировка',
    'shell' => 'Сортировка Шелла',
    'gnome' => 'Сортировка садового гнома',
    'quick' => 'Быстрая сортировка',
    'php_sort' => 'Встроенная функция PHP (sort)'
];

$algorithm_name = isset($algorithm_names[$algorithm]) ? $algorithm_names[$algorithm] : 'Неизвестный алгоритм';






function printArrayState($arr, $stepNum, $message = '') {
    echo "<div class='iteration'>";
    echo "<span class='iteration-num'>Шаг $stepNum:</span> ";
    if ($message) {
        echo "<span class='iteration-message'>$message</span><br>";
    }
    echo "<div class='array-state'>[ ";
    foreach ($arr as $val) {
        echo number_format($val, 2, '.', '') . " ";
    }
    echo "]</div>";
    echo "</div>";
}

// Сортировка выбором

function selectionSort(&$arr, &$iterations) {
    $n = count($arr);
    $step = 0;  // отдельный счетчик для визуальных шагов
    $iterations = 0;
    printArrayState($arr, $step, "Начальное состояние");
    
    for ($i = 0; $i < $n - 1; $i++) {
        $min_idx = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            $iterations++;
            if ($arr[$j] < $arr[$min_idx]) {
                $min_idx = $j;
            }
        }
        if ($min_idx != $i) {
            $temp = $arr[$i];
            $arr[$i] = $arr[$min_idx];
            $arr[$min_idx] = $temp;
        }
        $step++;
        printArrayState($arr, $step, "Минимальный элемент " . number_format($arr[$i], 2, '.', '') . " на позиции " . ($i + 1));
    }
    return $iterations;
}

//Пузырьковая сортировка

function bubbleSort(&$arr, &$iterations) {
    $n = count($arr);
    $step = 0;
    $iterations = 0;
    printArrayState($arr, $step, "Начальное состояние");
    
    for ($i = 0; $i < $n - 1; $i++) {
        $swapped = false;
        for ($j = 0; $j < $n - $i - 1; $j++) {
            $iterations++;
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $swapped = true;
            }
        }
        $step++;
        printArrayState($arr, $step, "Проход " . ($i + 1));
        if (!$swapped) break;
    }
    return $iterations;
}

//Сортировка Шелла
function shellSort(&$arr, &$iterations) {
    $n = count($arr);
    $step = 0;
    $iterations = 0;
    printArrayState($arr, $step, "Начальное состояние");
    
    for ($gap = floor($n / 2); $gap > 0; $gap = floor($gap / 2)) {
        for ($i = $gap; $i < $n; $i++) {
            $temp = $arr[$i];
            $j = $i;
            while ($j >= $gap && $arr[$j - $gap] > $temp) {
                $iterations++;
                $arr[$j] = $arr[$j - $gap];
                $j -= $gap;
            }
            $iterations++;
            $arr[$j] = $temp;
        }
        $step++;
        printArrayState($arr, $step, "Шаг = $gap");
    }
    return $iterations;
}

//
function gnomeSort(&$arr, &$iterations) {
    $n = count($arr);
    $step = 0;
    $iterations = 0;
    $i = 1;
    printArrayState($arr, $step, "Начальное состояние");
    
    while ($i < $n) {
        $iterations++;
        if ($i == 0 || $arr[$i - 1] <= $arr[$i]) {
            $i++;
        } else {
            $temp = $arr[$i];
            $arr[$i] = $arr[$i - 1];
            $arr[$i - 1] = $temp;
            $i--;
            $step++;
            printArrayState($arr, $step, "Обмен элементов");
        }
    }
    return $iterations;
}

//Быстрая сортировка (рекурсивная)

function quickSort(&$arr, $left, $right, &$iterations, &$step, &$depth = 0) {
    if ($left >= $right) return;
    
    $pivot = $arr[$left + floor(($right - $left) / 2)];
    $i = $left;
    $j = $right;
    
    while ($i <= $j) {
        $iterations++;
        while ($arr[$i] < $pivot) {
            $i++;
            $iterations++;
        }
        while ($arr[$j] > $pivot) {
            $j--;
            $iterations++;
        }
        if ($i <= $j) {
            $temp = $arr[$i];
            $arr[$i] = $arr[$j];
            $arr[$j] = $temp;
            $i++;
            $j--;
            $step++;
            printArrayState($arr, $step, "Разделение по опорному элементу " . number_format($pivot, 2, '.', ''));
        }
    }
    
    if ($left < $j) quickSort($arr, $left, $j, $iterations, $step, $depth + 1);
    if ($i < $right) quickSort($arr, $i, $right, $iterations, $step, $depth + 1);
}

//Обертка для быстрой сортировки
function quickSortWrapper(&$arr, &$iterations) {
    $step = 0;
    $iterations = 0;
    printArrayState($arr, $step, "Начальное состояние");
    quickSort($arr, 0, count($arr) - 1, $iterations, $step);
    return $iterations;
}

//Встроенная сортировка PHP

function phpSort(&$arr, &$iterations) {
    $step = 0;
    $iterations = 0;
    printArrayState($arr, $step, "Начальное состояние");
    sort($arr);
    $step++;
    printArrayState($arr, $step, "После сортировки (количество итераций не отслеживается)");
    return $iterations;
}




$original_arr = $arr;
$iterations = 0;
$start_time = microtime(true);

switch ($algorithm) {
    case 'selection':
        selectionSort($arr, $iterations);
        break;
    case 'bubble':
        bubbleSort($arr, $iterations);
        break;
    case 'shell':
        shellSort($arr, $iterations);
        break;
    case 'gnome':
        gnomeSort($arr, $iterations);
        break;
    case 'quick':
        quickSortWrapper($arr, $iterations);
        break;
    case 'php_sort':
        phpSort($arr, $iterations);
        break;
}

$end_time = microtime(true);
$execution_time = $end_time - $start_time;



?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $algorithm_name; ?></h1>
        
        <div class="info-panel">
            <p><strong>ФИО:</strong> <?php echo "$student_surname $student_name $student_patronymic"; ?></p>
            <p><strong>Группа:</strong> <?php echo $student_group; ?></p>
            <p><strong>Лабораторная работа №<?php echo $lab_number; ?></strong></p>
        </div>
        
        <div class="initial-array">
            <strong>Входные данные:</strong> [ <?php 
                foreach ($original_arr as $val) {
                    echo number_format($val, 2, '.', '') . " ";
                }
            ?> ]
        </div>
        
        <div class="info-panel">
            <p><strong>Результат проверки валидности:</strong>Все элементы являются числами</p>
        </div>
        
        <h2>Процесс сортировки</h2>
        <div id="sorting-process">
            <?php
            ?>
        </div>
        
        <div class="result-array">
            <strong>Отсортированный массив:</strong> [ <?php 
                foreach ($arr as $val) {
                    echo number_format($val, 2, '.', '') . " ";
                }
            ?> ]
        </div>
        
        <div class="summary">
            <p><strong>Сортировка завершена</strong></p>
            <p>Проведено итераций: <strong><?php echo $iterations; ?></strong></p>
            <p>Сортировка заняла: <strong><?php echo number_format($execution_time, 6); ?></strong> секунд</p>
        </div>
        
        <div style="text-align: center;">
            <a href="input.php" class="back-link">← Вернуться к вводу данных</a>
        </div>
    </div>
</body>
</html>