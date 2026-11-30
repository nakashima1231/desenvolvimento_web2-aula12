<?php
require('conexao.php');
session_start();

if(isset($_SESSION['id_usuario']) && $_SESSION['tipo'] == "gerente") {
    if(isset($_POST['id_entrega'])) {
        $id_entrega = $_POST['id_entrega'];

        $comando = "UPDATE `entregas`
                    SET `status` = 'cancelado'
                    WHERE `id` = '$id_entrega'
                    AND `status` != 'entregue'
                    AND `status` != 'cancelado'";

        $linhas = $conexao->exec($comando);

        if($linhas > 0) {
            echo "Pedido cancelado com sucesso!";
        } else {
            echo "Não foi possível cancelar. O pedido pode já ter sido entregue ou cancelado.";
        }
    } else {
        echo "Entrega não informada.";
    }
    ?>
    <br><a href="painelGerente.php">Voltar ao Painel Administrativo</a>
    <?php
} else {
    ?>
    <a href="login.php">Fazer login</a>
    <?php
}
?>