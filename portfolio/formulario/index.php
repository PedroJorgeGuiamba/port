<?php include_once '../formulario/Controller/FormularioController.php'; ?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <main>
        <section class="formulario">
            <section class="interface">
                <h2 class="titulo">FALA <span>COMIGO</span></h2>
                <form method="post" id="formularioContacto">
                    <input type="text" id="nome" placeholder="Nome" required name="nome">
                    <label for="nome"></label>
                    <input type="email" id="email" placeholder="Email" required name="email">
                    <label for="email"></label>
                    <input type="text" id="contacto" placeholder="Contacto" name="contacto" >
                    <label for="contacto"></label>
                    <textarea name="mensagem" id="">Sua Mensagem</textarea required>
                    <label for="mensagem"></label>
                    
                    <div class="btn-enviar">
                        <input type="submit" value="Enviar">
                    </div>
                </form>
            </section>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script>
        //Validation
        $("#formularioContacto").validate({
            rules: {
                contacto: {
                    required: true,
                    pattern: /^(\+258)?[ -]?[8][2-7][0-9]{7}$/
                },
                email: {
                    required: true,
                    email: true
                },
                nome: {
                    required: true
                },
                mensagem: {
                    required: true
                }
            },
            messages: {
                contacto: {
                    required: "Informe um contacto de celular.",
                    pattern: "Número inválido. Ex: +258 84xxxxxxx"
                },
                email: {
                    required: "Informe o e-mail.",
                    email: "Endereço de e-mail inválido."
                },
                nome: {
                    required: "Informe um nome.",
                },
                mensagem: {
                    required: "Preencha o cammpo de texto."
                }
            },
            errorClass: "is-invalid",
            validClass: "is-valid",
            highlight: function(element) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid").addClass("is-valid");
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    </script>
</body>
</html>