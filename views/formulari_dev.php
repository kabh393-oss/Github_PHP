<?php 
include 'header.php'; ?>

<main>
    <h1>Afegir Nou Desenvolupador</h1>
    
    <div class="form-container">
        <form action="../actions/desar_dev.php" method="POST">
            
            <div class="form-group">
                <label for="nom">Nom del Desenvolupador/Estudi:</label>
                <input type="text" id="nom" name="nom" required placeholder="Ex: Nintendo, Ubisoft...">
            </div>

            <div class="form-group">
                <label for="pais">País d'origen:</label>
                <input type="text" id="pais" name="pais" required placeholder="Ex: Japó, França...">
            </div>

            <button type="submit" class="btn-desar">Guardar Desenvolupador</button>
            <a href="llista_devs.php" class="btn-cancelar">Tornar a la llista</a>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>