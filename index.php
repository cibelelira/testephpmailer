<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Contato</title>
    <link rel="stylesheet" href="css/bulma.min.css">
</head>

<body>
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-half">
                    <h1 class="title has-text-centered">Formulário de Contato</h1>

                    <form action="enviar.php" method="POST">
                        <div class="field">
                            <label class="label">Nome</label>
                            <div class="control">
                                <input name="nome" class="input" type="text" placeholder="Seu nome">
                            </div>

                            <div class="field">
                                <label class="label">E-mail *</label>
                                <div class="control">
                                    <input name="email" class="input" type="email" placeholder="Seu E-mail">
                                </div>

                                <div class="field">
                                    <label class="label">Assunto</label>
                                    <div class="control">
                                        <div class="select is-fullwidth">
                                            <select name="assunto">
                                                <option>Serviço Back-End</option>
                                                <option>Serviço Front-End</option>
                                                <option>Serviço Mobile</option>
                                                <option>Reportar erro</option>
                                                <option>Outros assuntos</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="field">
                                        <label class="label">Mensagem *</label>
                                        <div class="control">
                                            <textarea name="mensagem" class="textarea" placeholder="Deixe sua mensagem" maxlength="3000"></textarea>
                                        </div>


                                    </div>

                                    <div class="field is-grouped">
                                        <div class="control">
                                            <button class="button is-link is-medium">Enviar</button>
                                        </div>
                                    </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

</body>

</html>