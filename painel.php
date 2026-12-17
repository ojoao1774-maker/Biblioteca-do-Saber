<?php
// Inclui o arquivo responsável pela conexão com o banco de dados
include "config/database.php";

// Inclui o arquivo de cabeçalho (layout visual, navegação, scripts CSS, etc.)
include "includes/header.php";



// Inicializa a variável de mensagem (feedback visual) vazia
$msg = "";

?>


<div class="card">
    <h2>Sistema de acesso ao usuário</h2>
    <?php if($msg): ?>
        <p style="padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:4px; font-weight:bold; margin-bottom:15px;"><?= $msg ?></p>
    <?php endif; ?>
    
    
</div>



<?php include "includes/footer.php"; ?>