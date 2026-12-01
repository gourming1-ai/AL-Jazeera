<body>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="<?=ROOT?>">MVC Agence</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?=ROOT?>">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/about">A Propos</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Locations</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="<?=ROOT?>/annonces/getAllAnnonces">Nos appartements</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="#!">Annonces populaires</a></li>
                                <li><a class="dropdown-item" href="#!">Annonces récentes</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/connexion">Connexion</a></li>
                    </ul>
                    
                </div>
            </div>
        </nav>