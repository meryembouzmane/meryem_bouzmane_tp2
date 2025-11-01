{% include 'layouts/header.php' with { title: 'Liste des inscriptions' } %}

    <h2>Liste des inscriptions</h2>
    <table>
        <tr>
            <th>Nom de l'étudiant</th>
            <th>Titre du cours</th>
            <th>Date d'inscription</th>
        </tr>
        {% for inscription in inscriptions %}
            <tr>
                <td>{{ inscription.etudiant.nom ?? 'Inconnu' }}</td>
                <td>{{ inscription.cours.titre ?? 'Inconnu' }}</td>
                <td>{{ inscription.date_inscription }}</td>
            </tr>
        {% endfor %}
    </table>

{% include 'layouts/footer.php' %}
