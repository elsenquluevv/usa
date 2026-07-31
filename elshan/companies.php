<?php
require 'auth.php';
require '../config/db.php';

$data = $db->query("SELECT * FROM companies")->fetchAll();
?>

<h2>Şirkətlər</h2>

<table border="1">
<tr>
    <th>Ad</th>
    <th>Badge</th>
    <th>Status</th>
</tr>

<?php foreach($data as $c): ?>
<tr>
    <td><?= $c['name'] ?></td>
    <td><?= $c['badge'] ?></td>
    <td><?= $c['status'] ?></td>
</tr>
<?php endforeach; ?>
</table>
