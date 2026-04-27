<?php
$output = "C:\\Users\\Durga Devi\\.gemini\\antigravity\\brain\\a5ddd542-ac78-4e9d-92f8-7c7d0ca11d2b\\bdu_full_source_code.md";
$source_dir = "d:\\xampp\\htdocs\\attendanceapp";

$extensions = ['php', 'js', 'css'];
$content = "# BDU Attendance App - Complete Source Code\n\n";

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source_dir));

foreach ($iterator as $file) {
    if (!$file->isDir()) {
        $ext = pathinfo($file->getFilename(), PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), $extensions)) {
            $rel_path = str_replace($source_dir . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $rel_path = str_replace('\\', '/', $rel_path);
            
            // Skip the script itself
            if ($rel_path == 'generate_doc.php') continue;

            $file_content = file_get_contents($file->getPathname());
            $content .= "\n## File: $rel_path\n```$ext\n$file_content\n```\n";
        }
    }
}

file_put_contents($output, $content);
echo "Done";
?>
