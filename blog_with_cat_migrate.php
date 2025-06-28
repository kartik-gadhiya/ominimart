<?php
// database connection (adjust credentials as needed)
$oldDb = new PDO('mysql:host=localhost;dbname=takeitda_oc4db;charset=utf8', 'root', 'kartik@123');
$newDb = new PDO('mysql:host=localhost;dbname=ominimart_;charset=utf8mb4', 'root', 'kartik@123');

// Project paths - FIXED: Changed to base storage path
$oldBasePath = 'core/public/storage/images/';
$newImagePath = 'core/public/storage/images/blog/';

// Create new directory if it doesn't exist
if (!file_exists($newImagePath)) {
    mkdir($newImagePath, 0755, true);
    echo "✔ Created new image directory: $newImagePath\n";
}

// helper: slugify string
function slugify($text) {
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
    return trim($text, '-');
}

// helper: resize image to 708x277
function resizeImage($sourcePath, $destinationPath, $width = 708, $height = 277) {
    echo "    DEBUG: Attempting to resize image\n";
    echo "    DEBUG: Source exists: " . (file_exists($sourcePath) ? 'YES' : 'NO') . "\n";
    
    // Check if source file exists
    if (!file_exists($sourcePath)) {
        echo "    DEBUG: Source file does not exist: $sourcePath\n";
        return false;
    }
    
    // Get image info
    $imageInfo = @getimagesize($sourcePath);
    if (!$imageInfo) {
        echo "    DEBUG: Cannot get image info from: $sourcePath\n";
        return false;
    }
    
    echo "    DEBUG: Original image size: {$imageInfo[0]}x{$imageInfo[1]}\n";
    
    $sourceWidth = $imageInfo[0];
    $sourceHeight = $imageInfo[1];
    $imageType = $imageInfo[2];
    
    echo "    DEBUG: Image type: $imageType\n";
    
    // Create source image resource based on type
    $sourceImage = false;
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $sourceImage = @imagecreatefromjpeg($sourcePath);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = @imagecreatefrompng($sourcePath);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = @imagecreatefromgif($sourcePath);
            break;
        case IMAGETYPE_WEBP:
            if (function_exists('imagecreatefromwebp')) {
                $sourceImage = @imagecreatefromwebp($sourcePath);
            }
            break;
        default:
            echo "    DEBUG: Unsupported image type: $imageType\n";
            return false;
    }
    
    if (!$sourceImage) {
        echo "    DEBUG: Failed to create source image resource\n";
        return false;
    }
    
    echo "    DEBUG: Source image resource created successfully\n";
    
    // Create destination image
    $destinationImage = imagecreatetruecolor($width, $height);
    
    // Preserve transparency for PNG and GIF
    if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
        imagealphablending($destinationImage, false);
        imagesavealpha($destinationImage, true);
        $transparent = imagecolorallocatealpha($destinationImage, 255, 255, 255, 127);
        imagefilledrectangle($destinationImage, 0, 0, $width, $height, $transparent);
    }
    
    // Resize image
    $resizeResult = imagecopyresampled(
        $destinationImage, $sourceImage,
        0, 0, 0, 0,
        $width, $height, $sourceWidth, $sourceHeight
    );
    
    echo "    DEBUG: Image resampling: " . ($resizeResult ? 'SUCCESS' : 'FAILED') . "\n";
    
    // Create destination directory if it doesn't exist
    $destinationDir = dirname($destinationPath);
    if (!file_exists($destinationDir)) {
        mkdir($destinationDir, 0755, true);
        echo "    DEBUG: Created destination directory: $destinationDir\n";
    }
    
    // Save resized image based on original type
    $result = false;
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $result = @imagejpeg($destinationImage, $destinationPath, 90);
            break;
        case IMAGETYPE_PNG:
            $result = @imagepng($destinationImage, $destinationPath, 9);
            break;
        case IMAGETYPE_GIF:
            $result = @imagegif($destinationImage, $destinationPath);
            break;
        case IMAGETYPE_WEBP:
            if (function_exists('imagewebp')) {
                $result = @imagewebp($destinationImage, $destinationPath, 90);
            }
            break;
    }
    
    echo "    DEBUG: Image save result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
    echo "    DEBUG: Destination file exists after save: " . (file_exists($destinationPath) ? 'YES' : 'NO') . "\n";
    
    // Clean up memory
    imagedestroy($sourceImage);
    imagedestroy($destinationImage);
    
    return $result;
}

// ==========================
// Migrate Categories
// ==========================
echo "Starting category migration...\n";

$categories = $oldDb->query("
    SELECT c.category_id, d.name, d.meta_keywords, d.meta_description 
    FROM oc4_journal3_blog_category c
    JOIN oc4_journal3_blog_category_description d ON c.category_id = d.category_id
    WHERE d.language_id = 1
")->fetchAll(PDO::FETCH_ASSOC);

$catMap = []; // map old_id => new_id

foreach ($categories as $cat) {
    $slug = slugify($cat['name']);
    $stmt = $newDb->prepare("
        INSERT INTO bcategories (name, slug, status, created_at, updated_at)
        VALUES (?, ?, 1, NOW(), NOW())
    ");
    $stmt->execute([$cat['name'], $slug]);
    $catMap[$cat['category_id']] = $newDb->lastInsertId();
    echo "  • Category: {$cat['name']}\n";
}

echo "✔ Categories migrated: " . count($categories) . " categories\n\n";

// ==========================
// Check GD Extension
// ==========================
if (!extension_loaded('gd')) {
    die("ERROR: GD extension is not loaded. Please install php-gd extension.\n");
}
echo "✔ GD extension is loaded\n";

// ==========================
// Migrate Posts with Image Resizing
// ==========================
echo "Starting post migration with image processing...\n";

$posts = $oldDb->query("
    SELECT p.post_id, d.name as title, d.description, d.meta_keywords, d.meta_description, d.tags, p.image, p.date_created
    FROM oc4_journal3_blog_post p
    JOIN oc4_journal3_blog_post_description d ON p.post_id = d.post_id
    WHERE d.language_id = 1
")->fetchAll(PDO::FETCH_ASSOC);

$processedImages = 0;
$failedImages = 0;

foreach ($posts as $index => $post) {
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "Processing post " . ($index + 1) . "/" . count($posts) . ": {$post['title']}\n";
    echo "Original image value: '" . $post['image'] . "'\n";
    
    // Get first category (if any)
    $categoryId = $oldDb->query("
        SELECT category_id
        FROM oc4_journal3_blog_post_to_category
        WHERE post_id = {$post['post_id']}
        LIMIT 1
    ")->fetchColumn();

    $newCatId = $categoryId ? ($catMap[$categoryId] ?? null) : null;
    $slug = slugify($post['title']);
    
    // Initialize photo JSON as empty array
    $photoJson = '[]';
    
    // Process image if exists
    if (!empty($post['image']) && trim($post['image']) !== '') {
        // FIXED: Construct path correctly - don't duplicate 'catalog'
        $oldImageFullPath = $oldBasePath . $post['image'];
        
        // Get original filename
        $originalFileName = basename($post['image']);
        
        // Create new image path
        $newImagePath_relative = 'blog/' . $originalFileName;
        $newImageFullPath = $newImagePath . $originalFileName;
        
        echo "DEBUG: Image processing details:\n";
        echo "  - Original DB value: '{$post['image']}'\n";
        echo "  - Original filename: '$originalFileName'\n";
        echo "  - Source full path: '$oldImageFullPath'\n";
        echo "  - Destination full path: '$newImageFullPath'\n";
        echo "  - New relative path: '$newImagePath_relative'\n";
        
        // Check if source image exists
        if (file_exists($oldImageFullPath)) {
            echo "  ✔ Source image found\n";
            
            // Attempt to resize image
            if (resizeImage($oldImageFullPath, $newImageFullPath, 708, 277)) {
                echo "  ✔ Image resized successfully (708x277)\n";
                
                // Double check the destination file exists
                if (file_exists($newImageFullPath)) {
                    $photoJson = json_encode([$newImagePath_relative]);
                    echo "  ✔ Photo JSON created: $photoJson\n";
                    $processedImages++;
                } else {
                    echo "  ✗ Destination file not found after resize\n";
                    $failedImages++;
                }
            } else {
                echo "  ✗ Failed to resize image\n";
                $failedImages++;
            }
        } else {
            echo "  ✗ Source image not found at: $oldImageFullPath\n";
            
            // ADDITIONAL DEBUG: Try to find the actual image location
            echo "  DEBUG: Checking alternative paths...\n";
            
            // Try different possible base paths
            $possiblePaths = [
                'core/public/storage/images/' . $post['image'],
                'storage/images/' . $post['image'],
                'images/' . $post['image'],
                $post['image'], // Direct path
                'core/public/' . $post['image'],
            ];
            
            $found = false;
            foreach ($possiblePaths as $testPath) {
                echo "    Testing: $testPath\n";
                if (file_exists($testPath)) {
                    echo "    ✔ FOUND at: $testPath\n";
                    $oldImageFullPath = $testPath;
                    $found = true;
                    break;
                }
            }
            
            if ($found) {
                // Try to process the found image
                if (resizeImage($oldImageFullPath, $newImageFullPath, 708, 277)) {
                    echo "  ✔ Image resized successfully from alternative path\n";
                    
                    if (file_exists($newImageFullPath)) {
                        $photoJson = json_encode([$newImagePath_relative]);
                        echo "  ✔ Photo JSON created: $photoJson\n";
                        $processedImages++;
                    } else {
                        echo "  ✗ Destination file not found after resize\n";
                        $failedImages++;
                    }
                } else {
                    echo "  ✗ Failed to resize image from alternative path\n";
                    $failedImages++;
                }
            } else {
                echo "    ✗ Image not found in any tested location\n";
                $failedImages++;
            }
        }
    } else {
        echo "  • No image specified for this post\n";
    }
    
    echo "Final photo JSON to be stored: $photoJson\n";

    // Insert post into database
    $stmt = $newDb->prepare("
        INSERT INTO posts (
            title, slug, details, photo, category_id,
            tags, meta_keywords, meta_descriptions, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $executeResult = $stmt->execute([
        $post['title'],
        $slug,
        $post['description'],
        $photoJson,
        $newCatId,
        substr($post['tags'] ?? '', 0, 255),
        substr($post['meta_keywords'] ?? '', 0, 255),
        $post['meta_description'] ?? '',
        $post['date_created'],
        $post['date_created']
    ]);
    
    if ($executeResult) {
        $newPostId = $newDb->lastInsertId();
        echo "  ✔ Post saved to database with ID: $newPostId\n";
        
        // Verify what was actually stored
        $storedPhoto = $newDb->query("SELECT photo FROM posts WHERE id = $newPostId")->fetchColumn();
        echo "  ✔ Verified stored photo value: $storedPhoto\n";
    } else {
        echo "  ✗ Failed to save post to database\n";
        print_r($stmt->errorInfo());
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✔ Posts migrated: " . count($posts) . " posts\n";
echo "✔ Images processed successfully: $processedImages\n";
if ($failedImages > 0) {
    echo "⚠ Images failed to process: $failedImages\n";
}

// ==========================
// Debug: Show sample results
// ==========================
echo "\n=== DEBUG: Sample migrated posts ===\n";
$samplePosts = $newDb->query("SELECT id, title, photo FROM posts ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
foreach ($samplePosts as $sample) {
    echo "ID: {$sample['id']}, Title: {$sample['title']}, Photo: {$sample['photo']}\n";
}

// Show posts with non-empty photos
echo "\n=== Posts with images ===\n";
$postsWithImages = $newDb->query("SELECT id, title, photo FROM posts WHERE photo != '[]' LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
if (empty($postsWithImages)) {
    echo "No posts found with images!\n";
} else {
    foreach ($postsWithImages as $sample) {
        echo "ID: {$sample['id']}, Title: {$sample['title']}, Photo: {$sample['photo']}\n";
    }
}

echo "\n=== FINAL SUMMARY ===\n";
echo "Categories: " . count($categories) . "\n";
echo "Posts: " . count($posts) . "\n";
echo "Images processed: $processedImages\n";
echo "Images failed: $failedImages\n";
echo "New image directory: $newImagePath\n";
echo "======================\n";

echo "\nMigration completed!\n";
?>