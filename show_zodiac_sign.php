<?php include('layouts/header.php'); ?>

<?php
$data_nascimento = $_POST['data_nascimento'];
$data = DateTime::createFromFormat('Y-m-d', $data_nascimento);
$signos = simplexml_load_file("signos.xml");

$signoEncontrado = null;

foreach ($signos->signo as $signo) {
    $inicio = DateTime::createFromFormat('d/m/Y', (string)$signo->dataInicio . '/' . $data->format('Y'));
    $fim = DateTime::createFromFormat('d/m/Y', (string)$signo->dataFim . '/' . $data->format('Y'));

    if ($data >= $inicio && $data <= $fim) {
        $signoEncontrado = $signo;
        break;
    }
}

if ($signoEncontrado) {
    echo "<div class='card p-4 shadow-sm'>
            <h2 class='text-center'>{$signoEncontrado->signoNome}</h2>
            <p class='mt-3'>{$signoEncontrado->descricao}</p>
          </div>";
} else {
    echo "<div class='alert alert-warning'>Não foi possível identificar o signo.</div>";
}
?>

<a href='index.php' class='btn btn-secondary mt-3'>Voltar</a>

<?php include('layouts/footer.php'); ?>