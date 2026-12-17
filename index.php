<?php
// Inclui o arquivo de configuração e conexão com o banco de dados
include "config/database.php";

// Inclui o cabeçalho padrão da aplicação (menu, CSS, etc.)
include "includes/header.php";

// Inicializa as variáveis de mensagem de feedback vazias
$msg_sucesso = "";
$msg_erro = "";


/*************   CODIFICAR A PARTIR DAQUI   *************/

//Quando o submit(ou seja o action) é feito
//para a própria página é necessário verificar
// na primeira linha de código se está chegando
//algum informação/recarregamento da página
if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        //1ª ETAPA: Capturar o login(cpf) e a senha
        $cpf = $_POST["cpf"];
        $senha = $_POST["senha"];

        //verificação opcional para checar 
        //se o usuário digitou cpf e senha
        if (empty($cpf) || empty($senha))
            {
                $msg_erro = "Você deve informar todos os campos.";
            }
        else
            {
                //2º ETAPA: Preparar o comando SQL que será executado na conexao de dados
                $sql = $conexao->prepare("SELECT * FROM usuarios WHERE cpf = ?");
                //3ª ETAPA: Relacionar cada parametro do comando (cada ?)
                $sql->bind_param("s",$cpf);
                //4ª ETAPA: Executar o comando no banco de dados
                $sql->execute();
                //5ª ETAPA: Guardar os resultados do SELECT
                //quando fazemos uma operação de busca é preciso
                //guardar os dados que o SQL executou
                $resultado = $sql->get_result();

                if ($resultado->num_rows > 0)
                    {
                        //Se existe resultado(> 0) vamos checar se a senha
                        //equivale ao hash de senha que está no BD

                        //Para capturar o conjunto de dados que está em resultado
                        //precisamos isolar uma linha/conjunto de registro
                        $usuario = $resultado->fetch_assoc();

                        //Verificar se a senha digitada 
                        // corresponde a senha que está em usuario
                            if (password_verify($senha,$usuario["senha"]))
                                {

                                    
                                    //A função header redireciona o usuário
                                    header("Location:painel.php");
                                    exit;
                                    
                                }
                            else
                                {
                                    $msg_erro = "A senha informada está errada.";
                                }

                    }
                else
                    {
                        $msg_erro = "O CPF informado não está cadastrado";
                    }


            }
    }


?>

<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Acesso ao Sistema</h2>

    <?php if ($msg_erro): ?>
        <p style="padding: 10px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; font-weight: bold; text-align: center;"><?= $msg_erro ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">CPF:</label>
            <input type="tel"
                name="cpf"
                required
                pattern="[0-9]{11}"
                inputmode="numeric"
                maxlength="11"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);"
                style="width: 100%; padding: 8px;"
                placeholder="Apenas 11 números">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Senha:</label>
            <input type="password" name="senha" required style="width: 100%; padding: 8px;" placeholder="Sua senha">
        </div>

        <button type="submit" class="btn btn-success" style="width: 100%;">Entrar</button>
    </form>

    <div style="margin-top: 15px; text-align: center;">
        <small>Não possui uma conta? <a href="cadastro.php">Cadastre-se aqui</a>.</small>
    </div>
</div>

<?php include "includes/footer.php"; ?>