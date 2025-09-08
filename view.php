<?php
class View {
    public function exibirFormulario(): void {
        echo '
        <form method="POST" action="controller.php">
            <label>Nome do aluno:</label><br>
            <input type="text" name="nome" required><br><br>

            <label>Disciplina:</label><br>
            <input type="text" name="disciplina" required><br><br>

            <label>Nota 1:</label><br>
            <input type="number" name="nota1" step="0,01" required><br><br>

            <label>Nota 2:</label><br>
            <input type="number" name="nota2" step="0.01" required><br><br>

            <label>Nota 3:</label><br>
            <input type="number" name="nota3" step="0.01" required><br><br>

            <button type="submit">Calcular Média</button>
        </form>
        ';
    }

    public function exibirResultado(string $nome, string $disciplina, float $media): void {
        echo "<h3>Resultado</h3>";
        echo "Aluno: <strong>$nome</strong><br>";
        echo "Disciplina: <strong>$disciplina</strong><br>";
        echo "Média: <strong>" . number_format($media, 2, ',', '.') . "</strong><br>";
    }
}
