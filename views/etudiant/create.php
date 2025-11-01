{{ include('layouts/header.php', { title: 'Création d\'un étudiant' }) }}

    <div class="container">
        <form action="{{ base }}/etudiant/store" method="post">
            <h2>Création d'un étudiant</h2>

            <label>Nom
                <input type="text" name="nom" required>
            </label>

            <label>Email
                <input type="email" name="email" required>
            </label>

            <label>Niveau
                <input type="text" name="niveau" required>
            </label>

            <input type="submit" class="btn" value="Sauvegarder">
        </form>
    </div>


{{ include('layouts/footer.php') }}
