<header>
        <a href="/">
            <img src="img/Booki.png" alt="Logo Booki">
        </a>

        <nav>
            <ul>
                <li><a href="#hebergementAndPopulaire">Hébergements</a></li>
                <li><a href="#activites">Activités</a></li>
                <li><a href="#connexion">Se connecter</a></li>
            </ul>
            <dialog id="connexion" class="modal">
                <div class="modal-content">
                    <h2>Connexion</h2>
                    <form action="bienvenue.php" method="post">
                        <ul>
                            <li>
                                <label for="username">Nom d'utilisateur :</label>
                                <input type="text" id="username" name="username" placeholder="Votre nom d'utilisateur" required>
                            </li>
                            <li>
                                <label for="pass">Mot de passe :</label>
                                <input type="password" id="pass" name="password" minlength="8" required>
                            </li>
                        </ul>
                        <button type="submit" name="valider">Se connecter</button>
                    </form>
                    <a href="#" class="modal-close">x</a>
                </div>
            </dialog>
        </nav>
    </header>