<?php 
require_once __DIR__ . '/../config/db.php';
include 'header.php';

$query = $pdo->query("SELECT * FROM videojoc");
$videojocs = $query->fetchAll();

?>

<h2>Catàleg complet de videojocs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Gènere</th>
            <th>Preu</th>
            <th>Llançament</th>
            <th>Desenvolupador</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>

<?php if (isset($videojocs) && count($videojocs) > 0): ?>
    <?php foreach ($videojocs as $joc): ?>
        <tr>
            <td><?php echo $joc['id']; ?></td>
            <td><?php echo $joc['titol']; ?></td>
            <td><?php echo $joc['genere']; ?></td>
            <td><?php echo $joc['preu']; ?> €</td>
            <td><?php echo $joc['data_llancament']; ?></td>
            <td><?php echo $joc['id_desenvolupador'] ?? 'N/A'; ?></td>
            <td>
                <button>Editar</button>
                <button>Eliminar</button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="7">No s'han trobat videojocs a la base de dades.</td>
    </tr>
<?php endif; ?>
<?php include 'footer.php'; ?>