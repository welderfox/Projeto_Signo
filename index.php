<?php include('layouts/header.php'); ?>

<h1 class="text-center mb-4">Descubra seu Signo</h1>

<form id="signo-form" method="POST" action="show_zodiac_sign.php" class="p-4 border rounded bg-white shadow-sm">
    <div class="mb-3">
        <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
        <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Consultar</button>
</form>

<?php include('layouts/footer.php'); ?>