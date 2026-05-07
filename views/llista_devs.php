<?php 
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';
include 'header.php';

$desenvolupadors = obtenirTotsElsDevs($pdo);
 
?>

<main>
    <h2>Llistat de Desenvolupadors</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>País</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($desenvolupadors) > 0): ?>
                <?php foreach ($desenvolupadors as $dev): ?>
                    <tr>
                        <td><?php echo $dev['id']; ?></td>
                        <td><?php echo $dev['nom']; ?></td>
                        <td><?php echo $dev['pais']; ?></td>
                        <td>
                            <a href="../actions/esborrar_dev.php?id=<?php echo $dev['id']; ?>" 
                               class="btn-perill" 
                               onclick="return confirm('Segur que vols eliminar aquest estudi?')">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No hi ha desenvolupadors registrats.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include 'footer.php'; ?>