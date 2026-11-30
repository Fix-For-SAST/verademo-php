<?php
const TRUSTED_DIR = __DIR__ . "/documents";
const DEFAULT_FILE = __DIR__ . "/documents/default.txt";

function getValidFile(string $file)
{
    $fileAbsPath = realPath($file);
    return ($fileAbsPath && str_starts_with($fileAbsPath, TRUSTED_DIR)
        ? $fileAbsPath : DEFAULT_FILE);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo '<h1>Document Reader Service</h1>';
    echo '<p>Read documents from the system.</p>';
    echo '<form method="post">';
    echo '<label for="filename">Enter filename to read:</label><br>';
    echo '<input type="text" id="filename" name="filename" placeholder="readme.txt" required><br><br>';
    echo '<button type="submit">Read Document</button>';
    echo '</form>';
    echo '<hr>';
    echo '<p><strong>Available documents:</strong></p>';
    echo '<ul>';
    echo '<li>readme.txt</li>';
    echo '<li>guide.txt</li>';
    echo '<li>terms.txt</li>';
    echo '</ul>';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['filename']) && !empty($_POST['filename'])) {
        $filename = $_POST['filename'];
        $validPath = getValidFile($filename);
        
        try {
            if ($validPath !== DEFAULT_FILE) {
                $content = file_get_contents($validPath);
                echo '<h2>Document: ' . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') . '</h2>';
                echo '<pre>' . htmlspecialchars($content, ENT_QUOTES, 'UTF-8') . '</pre>';
            } else {
                echo '<p style="color: red;">Error: Document not found.</p>';
            }
        } catch (Exception $e) {
            echo '<p style="color: red;">Error reading document: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
        }
        echo '<p><a href="javascript:history.back()">Back</a></p>';
    } else {
        echo '<p style="color: red;">Error: No filename provided.</p>';
    }
}

?>
