<?php
// Включаем строгую проверку типов. Если передашь строку вместо числа — скрипт упадет с ошибкой (это хорошо для отладки).
declare(strict_types=1);

// 1. Получаем данные из параметров сниппета (в MODX они всегда приходят как строки или null)
// Оператор '??' (null coalescing) задает значение по умолчанию
$length = (int) ($scriptProperties['length'] ?? 0);
$width  = (int) ($scriptProperties['width'] ?? 0);
$material = (string) ($scriptProperties['material'] ?? 'pine'); // pine (сосна) или oak (дуб)

// 2. Логика расчета (имитация бизнес-логики)
if ($length <= 0 || $width <= 0) {
    return 'Ошибка: укажите корректные размеры (length и width).';
}

// Площадь в метрах (например, 120см * 60см)
$area = ($length / 100) * ($width / 100);

// PHP 8: Выражение match (более крутая замена switch-case)
$pricePerMeter = match ($material) {
    'pine' => 2000, // Цена за м2 сосны
    'oak'  => 5000, // Цена за м2 дуба
    'ash'  => 4500, // Ясень
    default => 2000,
};

// Базовая стоимость работы (сварка каркаса)
$baseWorkPrice = 3000;

// Итоговая формула
$totalPrice = ($area * $pricePerMeter) + $baseWorkPrice;

// 3. Возврат результата
// number_format красиво форматирует число (2 знака после запятой, разделитель тысяч)
return number_format($totalPrice, 2, '.', ' ') . ' руб.';