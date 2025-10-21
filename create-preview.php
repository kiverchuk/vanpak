<?php
// Путь к корневой папке с изображениями
$baseDir = $_SERVER['DOCUMENT_ROOT'] .'/img/staff/';
$previewDir = 'preview';

// Ширина превью
$targetWidth = 622;

// Поддерживаемые форматы изображений
$supportedFormats = ['jpg', 'jpeg', 'png', 'gif'];

// Создаем папку preview, если её нет
if (!file_exists($baseDir . $previewDir)) {
    mkdir($baseDir . $previewDir, 0755, true);
}

// Рекурсивная функция для обработки изображений
function processImages($dir, $baseDir, $previewDir, $targetWidth, $supportedFormats) {
    $items = scandir($dir);
    
    foreach ($items as $item) {
        if ($item == '.' || $item == '..' || $item == $previewDir) {
            continue;
        }
        
        $path = $dir . $item;
        
        if (is_dir($path)) {
            // Рекурсивно обрабатываем вложенные папки
            processImages($path . '/', $baseDir, $previewDir, $targetWidth, $supportedFormats);
        } else {
            // Проверяем расширение файла
            $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            if (in_array($ext, $supportedFormats)) {
                createWebpPreview($path, $dir, $baseDir, $previewDir, $targetWidth);
            }
        }
    }
}

// Функция для создания превью в формате WEBP
function createWebpPreview($imagePath, $currentDir, $baseDir, $previewDir, $targetWidth) {
    // Получаем информацию об изображении
    $imageInfo = getimagesize($imagePath);
    if (!$imageInfo) {
        return;
    }
    
    $mime = $imageInfo['mime'];
    $width = $imageInfo[0];
    $height = $imageInfo[1];
    
    // Создаем изображение из исходного файла
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($imagePath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($imagePath);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($imagePath);
            break;
        default:
            return;
    }
    
    if (!$image) {
        return;
    }
    
    // Вычисляем новые размеры
    $ratio = $targetWidth / $width;
    $targetHeight = $height * $ratio;
    
    // Создаем новое изображение
    $preview = imagecreatetruecolor($targetWidth, $targetHeight);
    
    // Сохраняем прозрачность для PNG и GIF
    if ($mime == 'image/png' || $mime == 'image/gif') {
        imagealphablending($preview, false);
        imagesavealpha($preview, true);
        $transparent = imagecolorallocatealpha($preview, 255, 255, 255, 127);
        imagefilledrectangle($preview, 0, 0, $targetWidth, $targetHeight, $transparent);
    }
    
    // Копируем и изменяем размер изображения
    imagecopyresampled($preview, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
    
    // Определяем путь для сохранения превью
    $relativePath = str_replace($baseDir, '', $currentDir);
    $previewFullDir = $baseDir . $previewDir . '/' . $relativePath;
    
    // Создаем папки для превью, если их нет
    if (!file_exists($previewFullDir)) {
        mkdir($previewFullDir, 0755, true);
    }
    
    $filename = pathinfo($imagePath, PATHINFO_FILENAME);
    $previewPath = $previewFullDir . $filename . '.webp';
    
    // Сохраняем изображение в формате WEBP
    imagewebp($preview, $previewPath, 100);
    
    // Освобождаем память
    imagedestroy($image);
    imagedestroy($preview);
    
    echo "Created preview: " . $previewPath . "\n";
}

// Запускаем обработку
processImages($baseDir, $baseDir, $previewDir, $targetWidth, $supportedFormats);

echo "All previews have been generated!\n";
?>