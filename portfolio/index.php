<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Dev Icons -->
    <link rel="stylesheet" type='text/css' href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <title>Bem-vindo ao Meu Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <script src="scripts.js" defer></script>
</head>
<body>
    <header>
        <div class="interface">
            <div class="logo">
                <a href="">
                    <img src="img/Captura_de_ecrã_2025-01-16_111451-removebg-preview.png" alt="">
                </a>
            </div>

            <nav class="menu-desktop">
                <ul>
                    <li><a href="#topo-do-site">Inicio</a></li>
                    <li><a href="#especialidades">Especialidades</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#portfolio">Projectos</a></li>
                </ul>
            </nav>

            <div class="btn-contacto">
                <a href="formulario/index.php">
                    <button>Contacto</button>
                </a>
            </div>

            <div class="btn-abrir-menu" id="btn-menu">
                <i class="bi bi-list"></i>
            </div>

            <div class="menu-mobile" id="menu-mobile">
                <div class="btn-fechar">
                    <i class="bi bi-x-lg"></i>
                </div>

                <nav>
                    <ul>
                        <li><a href="#topo-do-site">Inicio</a></li>
                        <li><a href="#especialidades">Especialidades</a></li>
                        <li><a href="#sobre">Sobre</a></li>
                        <li><a href="#portfolio">Projectos</a></li>
                        <li><a href="formulario/index.php">Contacto</a></li>
                    </ul>
                </nav>
            </div>

            <div class="overlay-menu" id="overlay-menu"></div>
        </div>
    </header>

    <main>
        <section class="topo-do-site" id="topo-do-site">
            <div class="interface">
                <div class="flex">
                    <div class="txt-topo-do-site">
                        <h1>Building The Future With U Every Day<span>.</span></h1>
                        <p>Unindo evolução constante, criatividade e paixão pela tecnologia, 
                            estou construindo meu caminho como programador, desenvolvendo soluções que
                        conectam inovação e impacto para o futuro.
                        </p>

                        <div class="btn-contacto">
                            <a href="formulario/index.php">
                                <button>Entre em contacto</button>
                            </a>
                        </div>
                    </div>

                    <div class="img-topo-site">
                        <img src="img/man-target-neon-icon-web-development-vector-icon-element-simple-symbol-websites-web-design-mobile-app-infographics-line-symbol-website-design-white-background_120339-696-removebg-preview.png" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="especialidades" id="especialidades">
            <div class="interface">
                <h2 class="titulo">Minhas <span>Especialidades</span></h2>
                <div class="flex">
                    <div class="especialidades-box">
                        <i class="bi bi-code-square"></i>
                        <h3>Website</h3>
                        <p>Desenvolvo websites completos com foco em arquitetura organizada, responsividade e
                            acessibilidade. Tenho experiência em HTML, CSS, JavaScript, PHP e ASP.NET MVC, aplicando
                            boas práticas para garantir interfaces modernas, funcionais e voltadas à experiência do usuário.</p>
                    </div>

                    <div class="especialidades-box">
                        <i class="devicon-java-plain"></i>
                        <h3>Java</h3>
                        <p>Possuo sólidos conhecimentos em Java, com foco em programação orientada a objetos e
                            desenvolvimento de sistemas robustos. Já trabalhei tanto com aplicações desktop em Swing.Estou iniciando estudos para atender trabalhos tanto com APIs REST em Java EE e Spring Boot, integrando bancos de dados e aplicando
                            boas práticas de design de software.</p>
                    </div>

                    <div class="especialidades-box">
                        <i class="devicon-dot-net-plain-wordmark"></i>
                        <h3>C# & ASP.NET MVC</h3>
                        <p>Tenho experiência no desenvolvimento de sistemas em C# com ASP.NET MVC, utilizando
                            Entity Framework e SQL Server. Já implementei autenticação com Identity Framework,
                            CRUDs completos e projetos estruturados em camadas
                            (Controllers, Services, Repositories e ViewModels).</p>
                    </div>

                    <div class="especialidades-box">
                        <i class="devicon-git-plain-wordmark"></i>
                        <h3>Git & GitHub</h3>
                        <p>Utilizo Git e GitHub para versionamento de código e trabalho colaborativo. Domino os
                            principais comandos, fluxo de branches e pull requests, aplicando boas práticas de controle
                            de versão em todos os meus projetos acadêmicos e pessoais.</p>
                    </div>
                </div>

                <div class="flex">
                    <div class="especialidades-box">
                        <i class="devicon-mysql-plain-wordmark"></i>
                        <h3>SQL</h3>
                        <p>Tenho experiência com bancos de dados relacionais, especialmente MySQL e SQL Server.
                            Sei modelar tabelas, criar relacionamentos e desenvolver consultas complexas. Nos projetos
                            que desenvolvo, aplico persistência de dados com Entity Framework e integração com APIs.</p>
                    </div>

                    <div class="especialidades-box">
                        <i class="devicon-javascript-plain"></i>
                        <h3>JavaScript</h3>
                        <p>Possuo boa base em JavaScript para desenvolvimento web, com domínio de manipulação do
                            DOM, funções, eventos e LocalStorage. Já implementei páginas interativas, sistemas simples
                            de cadastro e integrações com APIs, sempre focando em melhorar a experiência do usuário.</p>
                    </div>

                    <div class="especialidades-box">
                        <i class="fas fa-sitemap"></i>
                        <h3>Design de Sistemas</h3>
                        <p>Tenho experiência no design e modelagem de sistemas, aplicando boas práticas de arquitetura
                            de software. Utilizo diagramas de casos de uso, sequência, classes e atividades para estruturar
                            soluções escaláveis e organizadas. Essa abordagem garante clareza, manutenção facilitada e
                            maior qualidade nos projetos que desenvolvo.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="sobre" id="sobre">
            <div class="interface">
                <div class="flex">
                    <div class="img-sobre">
                        <img src="img/R-removebg-preview.png" alt="">
                    </div>

                    <div class="txt-sobre">
                        <h2>MUITO PRAZER, <span>SOU PEDRO JORGE</span></h2>
                        <p>Sou um jovem, técnico moçambicano em formação na área de programação pelo
                            Instituto de Transportes e Comunicações. Minha trajetória inclui formações em suporte
                            informático e eletricidade industrial, que me proporcionaram uma base sólida em tecnologias
                            e sistemas. Sou fluente em português e tenho conhecimentos básicos de inglês e changana.

                            Sou uma pessoa estudiosa e determinada, com uma forte vontade de crescimento contínuo,
                            sempre em busca de aprimorar minhas competências técnicas e pessoais. Tenho facilidade em
                            trabalhar sob pressão, prezo pela responsabilidade e pela confidencialidade no ambiente
                            profissional.

                            Além do foco no aprendizado, gosto de praticar esportes e atividades físicas, que considero
                            essenciais para manter um equilíbrio entre mente e corpo. Estou disponível imediatamente e
                            aberto a desafios que me permitam crescer e contribuir de forma significativa.
                        </p>

                        <div class="btn-social">
                            <a href="https://www.instagram.com"><button><i class="bi bi-instagram"></i></button></a>
                            <a href="https://x.com/guiamba_jo32503?t=lI6FvVkURLtKiMjmo5aktg&s=08"><button><i class="bi bi-twitter-x"></i></button></a>
                            <a href="https://www.linkedin.com/in/pedro-jorge-guiamba-930a142b2?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BJOMKzDXvS3GyyvySer248A%3D%3D"><button><i class="bi bi-linkedin"></i></i></button></a>
                            <a href="https://github.com/PedroJorgeGuiamba"><button><i class="bi bi-github"></i></button></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="portfolio" id="portfolio">
            <div class="interface">
                <h2 class="titulo">Meu <span>Portfolio</span></h2>
                <div class="flex">
                    <div class="img-port" style="background-image: url(img/itc.png);">
                        <div class="overlay">SGE</div>
                    </div>
                    <div class="img-port" style="background-image: url(img/marktour.png);">
                        <div class="overlay">MarkTour</div>
                    </div>
                    <div class="img-port" style="background-image: url(img/sistemaDeNotas.png);">
                        <div class="overlay">Sistema De Notas</div>
                    </div>
                    <div class="img-port" style="background-image: url(img/FUE.png);">
                        <div class="overlay">FUE</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="interface">
            <div class="line-footer">
                <div class="flex">
                    <div class="logo-footer">
                        <img src="img/Captura_de_ecrã_2025-01-16_111451-removebg-preview.png" alt="">
                    </div>
    
                    <div class="btn-social">
                        <a href="https://www.instagram.com"><button><i class="bi bi-instagram"></i></button></a>
                        <a href="https://x.com/guiamba_jo32503?t=lI6FvVkURLtKiMjmo5aktg&s=08"><button><i class="bi bi-twitter-x"></i></button></a>
                        <a href="https://www.linkedin.com/in/pedro-jorge-guiamba-930a142b2?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BJOMKzDXvS3GyyvySer248A%3D%3D"><button><i class="bi bi-linkedin"></i></i></button></a>
                        <a href="https://github.com/PedroJorgeGuiamba"><button><i class="bi bi-github"></i></button></i></a>
                    </div>
                </div>
            </div>
            
            <div class="line-footer border">
                <p><i class="bi bi-envelope-fill"></i><a href="mailto:pedrojorgeguiamba@gmail.com">pedrojorgeguiamba@gmail.com</a></p>
            </div>
        </div>
    </footer>

    <script src="scripts.js" defer></script>
</body>
</html>