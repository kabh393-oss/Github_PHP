<?php 
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';
include 'header.php'; 

$desenvolupadors = obtenirTotsElsDevs($pdo);
?>

<main>
    <h1>Afegir Nou Videojoc</h1>
    
    <div class="form-container">
        <form action="../actions/desar_joc.php" method="POST">
            
            <div class="form-group">
                <label for="titol">Títol del Videojoc:</label>
                <input type="text" id="titol" name="titol" required placeholder="Ex: Elden Ring">
            </div>

            <div class="form-group">
                <label for="preu">Preu (€):</label>
                <input type="number" step="0.01" id="preu" name="preu" required placeholder="Ex: 59.99">
            </div>

            <div class="form-group">
                <label for="dev_id">Desenvolupador:</label>
                <select id="dev_id" name="dev_id">
                    <option value="">Selecciona un estudi...</option>
                    <?php foreach ($desenvolupadors as $dev): ?>
                        <option value="<?php echo $dev['id']; ?>">
                            <?php echo $dev['nom']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-desar">Guardar Videojoc</button>
            <a href="llista.php" class="btn-cancelar">Tornar enrere</a>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>