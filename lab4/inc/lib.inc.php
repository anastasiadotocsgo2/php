<?php
declare(strict_types=1);


function getMenu(array $menu, bool $vertical = true): void {
    echo "<ul>";
    foreach ($menu as $item) {
        echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
    }
    echo "</ul>";
}

function drawTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): void {
    echo "<table style='border-collapse: collapse;'>";
    for ($i = 1; $i <= $rows; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $cols; $j++) {
            $value = $i * $j;
            if ($i === 1 || $j === 1) {
                echo "<th style='background-color: $color; text-align: center; border: 1px solid black; padding: 5px;'>$value</th>";
            } else {
                echo "<td style='border: 1px solid black; padding: 5px;'>$value</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
}
