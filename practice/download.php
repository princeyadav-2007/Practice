<?php
$pdo = new mysqli("localhost","root","","file_upload");
$rows = $pdo->query(
    'SELECT id, username, file_name, file_size ,created_at
     FROM upload ORDER BY created_at DESC'
);

echo '<ul>';
foreach ($rows as $row) {
    $id   = (int)$row['id'];
    $href = 'download2.php?id=' . $id;
    echo '<li>';
    echo '<a href="' . htmlspecialchars($href) . '">'
       . htmlspecialchars($row['file_name'])
       . '</a> ('
       . number_format($row['file_size'])
       . ' bytes, '
       . $row['created_at']
       . ')</li>';
}
echo '</ul>';
?>