<?php
require_once 'model.php';
require_once 'view.php';

$view = new View();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $disciplina = $_POST['disciplina'];
    $nota1 = (float) $_POST['nota1'];
    $nota2 = (float) $_POST['nota2'];
    $nota3 = (float) $_POST['nota3'];

    $aluno = new Aluno($nome, $disciplina, $nota1, $nota2, $nota3);
    $media = $aluno->calcularMedia();

    $view->exibirResultado($aluno->getNome(), $aluno->getDisciplina(), $media);
} else {
    $view->exibirFormulario();
}