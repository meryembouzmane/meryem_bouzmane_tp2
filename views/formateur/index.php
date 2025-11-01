{% include 'layouts/header.php' with { title: 'Liste des formateurs' } %}

<main>
    <h2>Liste des formateurs</h2>
    <table>
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Spécialité</th>
        </tr>
        {% for formateur in formateurs %}
            <tr>
                <td>{{ formateur.id }}</td>
                <td>{{ formateur.nom }}</td>
                <td>{{ formateur.email }}</td>
                <td>{{ formateur.specialite }}</td>
            </tr>
        {% endfor %}
    </table>
</main>

{% include 'layouts/footer.php' %}
