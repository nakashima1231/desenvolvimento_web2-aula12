<?php
require('conexao.php');
session_start();

if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != "gerente") {
    ?>
    <a href="login.php">Fazer login</a>
    <?php
    exit;
}

$filtro = "";
$statusSelecionado = "todos";

if(isset($_GET['status']) && $_GET['status'] != "todos") {
    $statusSelecionado = $_GET['status'];

    if(in_array($statusSelecionado, array("disponivel", "em_rota", "entregue", "cancelado"))) {
        $filtro = " WHERE entregas.status = '$statusSelecionado'";
    } else {
        $statusSelecionado = "todos";
    }
}

$comando = "SELECT entregas.*,
                   consumidor.nome AS nome_consumidor,
                   entregador.nome AS nome_entregador
            FROM `entregas`
            INNER JOIN `usuarios` AS consumidor ON entregas.id_consumidor = consumidor.id
            LEFT JOIN `usuarios` AS entregador ON entregas.id_entregador = entregador.id"
            . $filtro . " ORDER BY entregas.id DESC";

$stm = $conexao->prepare($comando);
$stm->execute();
$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Gerente</title>
</head>
<body>
    <h1>Olá, <?php echo $_SESSION['nome']; ?>!</h1>
    <a href="sair.php">Sair</a>
    <hr>

    <h2>Painel Administrativo - Todas as Entregas</h2>

    <form action="painelGerente.php" method="get">
        <label for="status">Filtrar por status:</label>
        <select name="status" id="status">
            <option value="todos" <?php if($statusSelecionado == "todos") echo "selected"; ?>>Todos</option>
            <option value="disponivel" <?php if($statusSelecionado == "disponivel") echo "selected"; ?>>Disponível</option>
            <option value="em_rota" <?php if($statusSelecionado == "em_rota") echo "selected"; ?>>Em rota</option>
            <option value="entregue" <?php if($statusSelecionado == "entregue") echo "selected"; ?>>Entregue</option>
            <option value="cancelado" <?php if($statusSelecionado == "cancelado") echo "selected"; ?>>Cancelado</option>
        </select>
        <input type="submit" value="Filtrar">
    </form>
    <hr>

    <?php
    if(count($entregas) > 0) {
        foreach($entregas as $e) {
            ?>
            <div>
                <p><strong>Pedido #<?php echo $e['id']; ?></strong></p>
                <p><strong>Consumidor:</strong> <?php echo $e['nome_consumidor']; ?></p>
                <p><strong>Dimensões (L x A x P):</strong> <?php echo $e['largura']; ?>cm x <?php echo $e['altura']; ?>cm x <?php echo $e['profundidade']; ?>cm</p>
                <p><strong>Peso:</strong> <?php echo $e['peso']; ?> kg</p>
                <p><strong>Conteúdo sensível:</strong> <?php echo $e['sensivel']; ?></p>
                <p><strong>Status:</strong> <?php echo $e['status']; ?></p>

                <?php if(!empty($e['nome_entregador'])) { ?>
                    <p><strong>Entregador:</strong> <?php echo $e['nome_entregador']; ?></p>
                <?php } else { ?>
                    <p><strong>Entregador:</strong> <em>Nenhum entregador associado.</em></p>
                <?php } ?>

                <?php if($e['status'] != "entregue" && $e['status'] != "cancelado") { ?>
                    <form action="cancelarEntrega.php" method="post">
                        <input type="hidden" name="id_entrega" value="<?php echo $e['id']; ?>">
                        <input type="submit" value="Cancelar Pedido">
                    </form>
                <?php } else { ?>
                    <p><em>Este pedido não pode mais ser cancelado.</em></p>
                <?php } ?>
            </div>
            <hr>
            <?php
        }
    } else {
        echo "Nenhuma entrega encontrada para este filtro.";
    }
    ?>
</body>
</html>