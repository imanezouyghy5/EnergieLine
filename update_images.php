<?php
require 'admin/db.php';
$db = get_db();

$dir = __DIR__;
$uploads_dir = $dir . '/admin/uploads';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

// Get all products and create a cleaned name map
$products = $db->query("SELECT id, nom FROM products");
$product_map = [];
while ($row = $products->fetch_assoc()) {
    // Remove special characters that can't be in filenames
    $clean_nom = str_replace(['/', '"', "'", ':', '\\', '?', '*', '<', '>', '|'], ['', '', '', '', '', '', '', '', '', ''], $row['nom']);
    $product_map[$clean_nom] = $row['id'];
}

$files = scandir($dir);
foreach ($files as $file) {
    if (in_array($file, ['.', '..'])) continue;
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    
    // Process only image files
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $filename_without_ext = pathinfo($file, PATHINFO_FILENAME);
        $clean_file = str_replace(['/', '"', "'", ':', '\\', '?', '*', '<', '>', '|'], ['', '', '', '', '', '', '', '', '', ''], $filename_without_ext);
        
        if (isset($product_map[$clean_file])) {
            $product_id = $product_map[$clean_file];
            
            // Move file to admin/uploads
            $new_path = $uploads_dir . '/' . $file;
            if(rename($dir . '/' . $file, $new_path)) {
                // Update database
                $update_stmt = $db->prepare("UPDATE products SET image = ? WHERE id = ?");
                $update_stmt->bind_param("si", $file, $product_id);
                $update_stmt->execute();
                
                echo "Updated product ID $product_id with image $file\n";
            } else {
                echo "Failed to move $file\n";
            }
        } else {
            echo "No product found for image: $file\n";
        }
    }
}
echo "Done.\n";
