{% include 'layouts/header.php' with { title: 'Liste des cours' } %}


    <h2>Liste des cours</h2>
    <table>
        <tr>
            <th>Titre</th>
            <th>Description</th>
            <th>Durée</th>
            <th>Formateur</th>
        </tr>
        {% for c in cours %}
            <tr>
                <td>{{ c.titre }}</a></td>
                <td>{{ c.description }}</td>
                <td>{{ c.duree }}</td>
                <td>
                    {% if c.formateur %}
                        {{ c.formateur.nom }}
                    {% else %}
                        Inconnu
                    {% endif %}
                </td>
            </tr>
        {% endfor %}
    </table>


{% include 'layouts/footer.php' %}
