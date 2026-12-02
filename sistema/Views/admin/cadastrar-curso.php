
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($tituloFormulario); ?> | Plataforma Zafra</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/painel.css">
</head>

<body class="painel-body">

    <header class="painel-header">
        <div class="painel-header-conteudo">

            <h2>Plataforma Zafra</h2>

            <a href="index.php?controle=UsuarioController&metodo=logout"
               class="botao-sair">
                Sair
            </a>

        </div>
    </header>

    <main class="painel-container">

        <section class="painel-boas-vindas">
            <h1><?php echo htmlspecialchars($tituloFormulario); ?></h1>

            <p>
                Preencha os dados para cadastrar uma nova edição de curso.
            </p>
        </section>

        <section class="painel-secao">

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if ($professores === null) { ?>

                <div class="mensagem-erro">
                    Não foi possível consultar os professores.
                </div>

            <?php } else if (count($professores) == 0) { ?>

                <div class="mensagem-erro">
                    Não existem professores cadastrados para selecionar.
                </div>

            <?php } else { ?>

                <form method="POST"
                    action="index.php?controle=CursoController&amp;metodo=<?php echo $modoEdicao ? 'editar' : 'cadastrar'; ?><?php echo $modoEdicao ? '&amp;id_curso=' . (int)$id_curso : ''; ?>"
                    class="formulario-cursos">

                    <div class="campo-cursos">
                        <label for="nome">Nome do curso</label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                    <div class="campo-cursos">
                        <label for="descricao">Descrição</label>

                        <textarea
                            id="descricao"
                            name="descricao"
                            rows="4"
                            required
                        ><?php echo htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <div class="campo-cursos">
                        <label for="professor_id">Professor responsável</label>

                        <select id="professor_id" name="professor_id" required>

                            <option value="">Selecione um professor</option>

                            <?php foreach ($professores as $professor) { ?>

                                <option
                                    value="<?php echo $professor->id_professor; ?>"
                                    <?php
                                    echo ((string)$professor->id_professor === (string)$professor_id)
                                        ? "selected"
                                        : "";
                                    ?>
                                >
                                    <?php echo htmlspecialchars($professor->nome_completo); ?>
                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="formulario-cursos-colunas">

                        <div class="campo-cursos">
                            <label for="carga_horaria">Carga horária (horas)</label>

                            <input
                                type="number"
                                id="carga_horaria"
                                name="carga_horaria"
                                min="1"
                                max="255"
                                value="<?php echo htmlspecialchars($carga_horaria); ?>"
                                required
                            >
                        </div>

                        <div class="campo-cursos">
                            <label for="vagas">Quantidade de vagas</label>

                            <input
                                type="number"
                                id="vagas"
                                name="vagas"
                                min="1"
                                max="65535"
                                value="<?php echo htmlspecialchars($vagas); ?>"
                                required
                            >
                        </div>

                    </div>

                    <div class="formulario-cursos-colunas">

                        <div class="campo-cursos">
                            <label for="data_inicio">Data de início</label>

                            <input
                                type="date"
                                id="data_inicio"
                                name="data_inicio"
                                value="<?php echo htmlspecialchars($data_inicio); ?>"
                                required
                            >
                        </div>

                        <div class="campo-cursos">
                            <label for="data_fim">Data de término</label>

                            <input
                                type="date"
                                id="data_fim"
                                name="data_fim"
                                value="<?php echo htmlspecialchars($data_fim); ?>"
                                required
                            >
                        </div>

                    </div>

                    <div class="campo-cursos">
                        <label for="dias_semana">Dias da semana</label>

                        <input
                            type="text"
                            id="dias_semana"
                            name="dias_semana"
                            placeholder="Ex.: Segunda a sexta-feira"
                            value="<?php echo htmlspecialchars($dias_semana, ENT_QUOTES, 'UTF-8'); ?>"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="formulario-cursos-colunas">

                        <div class="campo-cursos">
                            <label for="hora_inicio">Horário de início</label>

                            <input
                                type="time"
                                id="hora_inicio"
                                name="hora_inicio"
                                value="<?php echo htmlspecialchars($hora_inicio); ?>"
                                required
                            >
                        </div>

                        <div class="campo-cursos">
                            <label for="hora_fim">Horário de término</label>

                            <input
                                type="time"
                                id="hora_fim"
                                name="hora_fim"
                                value="<?php echo htmlspecialchars($hora_fim); ?>"
                                required
                            >
                        </div>

                    </div>

                    <div class="campo-cursos">
                        <label for="status">Status do curso</label>

                        <select id="status" name="status" required>

                            <option value="ATIVO" <?php echo ($status == "ATIVO") ? "selected" : ""; ?>>
                                Ativo
                            </option>

                            <option value="ENCERRADO" <?php echo ($status == "ENCERRADO") ? "selected" : ""; ?>>
                                Encerrado
                            </option>

                            <option value="INATIVO" <?php echo ($status == "INATIVO") ? "selected" : ""; ?>>
                                Inativo
                            </option>

                        </select>
                    </div>

                    <div class="painel-acoes">

                        <a href="index.php?controle=CursoController&metodo=listar"
                           class="botao-secundario">
                            Cancelar
                        </a>

                        <button type="submit" class="botao-primario">
                            <?php echo $modoEdicao ? "Salvar alterações" : "Cadastrar curso"; ?>
                        </button>

                    </div>

                </form>

            <?php } ?>

        </section>

    </main>

</body>
</html>
