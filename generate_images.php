<?php
/**
 * Image Generator for Keralan Kitchen
 * Creates placeholder images for all menu items
 */

// Ensure images directory exists
if (!is_dir('images')) {
    mkdir('images', 0755, true);
}

// Menu items with names and colors
$menu_items = [
    ['name' => 'Appam', 'color' => [255, 200, 87]],        // Golden
    ['name' => 'Puttu', 'color' => [210, 180, 140]],       // Tan
    ['name' => 'Dosa', 'color' => [184, 134, 11]],         // Dark goldenrod
    ['name' => 'Idli', 'color' => [240, 240, 240]],        // White
    ['name' => 'Biryani', 'color' => [188, 143, 143]],     // Rosy brown
    ['name' => 'Chicken Curry', 'color' => [205, 92, 92]], // Indian red
    ['name' => 'Fish Curry', 'color' => [128, 128, 0]],    // Olive
    ['name' => 'Veg Stew', 'color' => [107, 142, 35]],     // Olive drab
    ['name' => 'Samosa', 'color' => [218, 165, 32]],       // Goldenrod
    ['name' => 'Pakora', 'color' => [255, 165, 0]],        // Orange
    ['name' => 'Mango Lassi', 'color' => [255, 215, 0]],   // Gold
    ['name' => 'Gulab Jamun', 'color' => [139, 69, 19]],   // Saddle brown
];

// Map to file names used in database
$filenames = [
    'appam.jpg',
    'puttu.jpg',
    'dosa.jpg',
    'idli.jpg',
    'biryani.jpg',
    'chicken_curry.jpg',
    'fish_curry.jpg',
    'veg_stew.jpg',
    'samosa.jpg',
    'pakora.jpg',
    'mango_lassi.jpg',
    'gulab_jamun.jpg',
];

$created_count = 0;

foreach ($menu_items as $index => $item) {
    $filename = 'images/' . $filenames[$index];
    
    // Create image (300x200 pixels)
    $image = imagecreatetruecolor(300, 200);
    
    // Define colors
    $bgColor = imagecolorallocate($image, $item['color'][0], $item['color'][1], $item['color'][2]);
    $darkColor = imagecolorallocate($image, 
        max(0, $item['color'][0] - 50), 
        max(0, $item['color'][1] - 50), 
        max(0, $item['color'][2] - 50)
    );
    $textColor = imagecolorallocate($image, 255, 255, 255);
    $borderColor = imagecolorallocate($image, 100, 100, 100);
    
    // Fill background
    imagefilledrectangle($image, 0, 0, 300, 200, $bgColor);
    
    // Add border
    imagerectangle($image, 0, 0, 299, 199, $borderColor);
    imagerectangle($image, 2, 2, 297, 197, $borderColor);
    
    // Add decorative circle
    imagefilledellipse($image, 150, 100, 120, 120, $darkColor);
    imagefilledellipse($image, 150, 100, 100, 100, $bgColor);
    
    // Add food emoji representation (using text)
    $emojis = [
        'Appam' => '🥞',
        'Puttu' => '🍲',
        'Dosa' => '🥘',
        'Idli' => '⚪',
        'Biryani' => '🍚',
        'Chicken Curry' => '🍗',
        'Fish Curry' => '🐟',
        'Veg Stew' => '🥘',
        'Samosa' => '📐',
        'Pakora' => '🍟',
        'Mango Lassi' => '🥤',
        'Gulab Jamun' => '🍪',
    ];
    
    // Add item name as text
    $fontFile = __DIR__ . '/arial.ttf';
    
    // If font file doesn't exist, use built-in font
    if (file_exists($fontFile)) {
        imagettftext($image, 16, 0, 50, 160, $textColor, $fontFile, $item['name']);
    } else {
        // Use built-in font (smaller)
        imagestring($image, 5, 50, 180, $item['name'], $textColor);
    }
    
    // Save image as JPEG
    imagejpeg($image, $filename, 85);
    imagedestroy($image);
    
    $created_count++;
    echo "✓ Created: $filename<br>";
}

echo "<br><strong>Successfully created $created_count placeholder images!</strong><br>";
echo "<a href='index.php'>Go back to Homepage</a>";
?>
