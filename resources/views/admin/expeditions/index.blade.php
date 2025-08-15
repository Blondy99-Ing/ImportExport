<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Expéditions</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            padding: 2rem;
            margin: 0;
        }
        h1 {
            font-family: 'Orbitron', sans-serif;
            color: #1E3A8A;
            text-align: center;
            margin-bottom: 2rem;
        }
        .btn {
            background-color: #1E3A8A;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-bottom: 2rem;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #153079;
        }
        .form-container, .message {
            display: none;
            margin-bottom: 2rem;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-container.active, .message.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .section {
            margin-bottom: 2rem;
            border: 1px solid #ddd;
            padding: 1rem;
            border-radius: 8px;
            background-color: #ffffff;
        }
        .section h2 {
            color: #10B981;
            border-bottom: 2px solid #FACC15;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        .field-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .field-group label {
            flex: 1 1 45%;
            display: block;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .field-group input, .field-group textarea, .field-group select {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 0.8rem;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #1E3A8A;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .actions button, .actions a {
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-right: 5px;
            cursor: pointer;
            color: white;
            display: inline-block;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-edit { 
            background-color: #FACC15; 
            color: black; 
        }
        .btn-delete { 
            background-color: #EF4444; 
        }
        .success-message {
            background-color: #10B981;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1rem;
            animation: fadeOut 5s forwards;
        }
        .error-message {
            background-color: #EF4444;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1rem;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; }
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 4px;
            text-decoration: none;
            color: #1E3A8A;
            background-color: white;
            border: 1px solid #ccc;
        }
        .pagination a:hover {
            background-color: #f1f1f1;
        }
        .pagination .active {
            background-color: #1E3A8A;
            color: white;
        }
    </style>
</head>
<body>

    <h1>Gestion des Expéditions</h1>

    <!-- Bouton pour afficher le formulaire -->
    <div style="text-align: center;">
        <button id="toggleFormBtn" class="btn">Nouvelle Expédition</button>
    </div>

    <!-- Message de succès ou erreur -->
    @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="error-message">
        <ul style="list-style: none; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Formulaire d'ajout -->
    <div id="formContainer" class="form-container">
        <form method="POST" action="{{ route('expeditions.store') }}">
            @csrf
            
            <!-- Module Expéditeur -->
            <div class="section">
                <h2>Informations de l'Expéditeur</h2>
                <div class="field-group">
                    <label>Téléphone *</label>
                    <input type="text" id="expediteur_phone" name="expediteur_phone" required>

                    <label>Nom</label>
                    <input type="text" id="expediteur_nom" name="expediteur_nom">

                    <label>Prénom</label>
                    <input type="text" id="expediteur_prenom" name="expediteur_prenom">

                    <label>Adresse</label>
                    <input type="text" id="expediteur_adresse" name="expediteur_adresse">

                    <label>Email</label>
                    <input type="email" id="expediteur_email" name="expediteur_email">
                </div>
            </div>

            <!-- Module Destinataire -->
            <div class="section">
                <h2>Informations du Destinataire</h2>
                <div class="field-group">
                    <label>Téléphone *</label>
                    <input type="text" id="destinataire_phone" name="destinataire_phone" required>

                    <label>Nom</label>
                    <input type="text" id="destinataire_nom" name="destinataire_nom">

                    <label>Prénom</label>
                    <input type="text" id="destinataire_prenom" name="destinataire_prenom">

                    <label>Adresse</label>
                    <input type="text" id="destinataire_adresse" name="destinataire_adresse">

                    <label>Email</label>
                    <input type="email" id="destinataire_email" name="destinataire_email">
                </div>
            </div>

            <!-- Module Colis -->
            <div class="section">
                <h2>Informations du Colis</h2>
                <div class="field-group">
                    <label>Type *</label>
                    <input type="text" name="colis_type" required>

                    <label>Description</label>
                    <textarea name="colis_description"></textarea>

                    <label>Poids (kg)</label>
                    <input type="number" step="0.01" name="colis_poids">

                    <label>Quantité</label>
                    <input type="text" name="colis_quantite">

                    <label>Longitude</label>
                    <input type="text" name="colis_longitude">

                    <label>Latitude</label>
                    <input type="text" name="colis_latitude">
                </div>
            </div>

            <!-- Module Expédition -->
            <div class="section">
                <h2>Détails de l'Expédition</h2>
                <div class="field-group">
                    <label>Ville d'origine</label>
                    <input type="text" name="ville_origine">

                    <label>Pays d'origine</label>
                    <input type="text" name="pays_origine">

                    <label>Ville de destination</label>
                    <input type="text" name="ville_destination">

                    <label>Pays de destination</label>
                    <input type="text" name="pays_destination">

                    <label>Date de ramassage</label>
                    <input type="date" name="date_ramassage">

                    <label>Heure de ramassage</label>
                    <input type="time" name="heure_ramassage">

                    <label>Date de départ</label>
                    <input type="date" name="date_depart">

                    <label>Heure de départ</label>
                    <input type="time" name="heure_depart">

                    <label>Date de livraison prévue</label>
                    <input type="date" name="date_livraison_prevue">

                    <label>Délai livraison prévue</label>
                    <input type="text" name="delai_livraison_prevue">
                </div>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn">Expédier</button>
            </div>
        </form>
    </div>

    <!-- Tableau des expéditions -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Numéro suivi</th>
                    <th>Expéditeur</th>
                    <th>Destinataire</th>
                    <th>Type colis</th>
                    <th>Origine → Destination</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expeditions as $expedition)
                <tr>
                    <td>{{ $expedition->numero_suivi_colis }}</td>
                    <td>{{ $expedition->expediteur->nom ?? '' }} {{ $expedition->expediteur->prenom ?? '' }}</td>
                    <td>{{ $expedition->destinataire->nom ?? '' }} {{ $expedition->destinataire->prenom ?? '' }}</td>
                    <td>{{ $expedition->colis->type ?? '-' }}</td>
                    <td>{{ $expedition->ville_origine }} → {{ $expedition->ville_destination }}</td>
                    <td>{{ $expedition->statut ?? 'En attente' }}</td>
                    <td class="actions">
                        <a href="{{ route('expeditions.edit', $expedition->id) }}" class="actions btn-edit">Modifier</a>
                        <form method="POST" action="{{ route('expeditions.destroy', $expedition->id) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="actions btn-delete" onclick="return confirm('Supprimer cette expédition ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div class="pagination">
            {{ $expeditions->links() }}
        </div>
    </div>

<script>
    // Gestion de l'affichage du formulaire
    const toggleFormBtn = document.getElementById('toggleFormBtn');
    const formContainer = document.getElementById('formContainer');

    toggleFormBtn.addEventListener('click', () => {
        formContainer.classList.toggle('active');
        if (formContainer.classList.contains('active')) {
            toggleFormBtn.textContent = 'Masquer le formulaire';
            // Scroll vers le formulaire
            formContainer.scrollIntoView({ behavior: 'smooth' });
        } else {
            toggleFormBtn.textContent = 'Nouvelle Expédition';
        }
    });

    // Auto-remplissage des informations d'expéditeur et destinataire
    document.getElementById('expediteur_phone').addEventListener('blur', async function() {
        await findUser(this.value, 'expediteur');
    });

    document.getElementById('destinataire_phone').addEventListener('blur', async function() {
        await findUser(this.value, 'destinataire');
    });

    async function findUser(phone, type) {
        try {
            const response = await fetch('{{ route('expeditions.findUser') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone: phone })
            });

            const user = await response.json();
            if (user) {
                if (type === 'expediteur') {
                    document.getElementById('expediteur_nom').value = user.nom || '';
                    document.getElementById('expediteur_prenom').value = user.prenom || '';
                    document.getElementById('expediteur_adresse').value = user.adresse || '';
                    document.getElementById('expediteur_email').value = user.email || '';
                } else {
                    document.getElementById('destinataire_nom').value = user.nom || '';
                    document.getElementById('destinataire_prenom').value = user.prenom || '';
                    document.getElementById('destinataire_adresse').value = user.adresse || '';
                    document.getElementById('destinataire_email').value = user.email || '';
                }
            }
        } catch (error) {
            console.error('Erreur lors de la recherche utilisateur:', error);
        }
    }

    // Masquer automatiquement les messages de succès après 5 secondes
    document.addEventListener('DOMContentLoaded', () => {
        const successMessages = document.querySelectorAll('.success-message');
        successMessages.forEach(message => {
            setTimeout(() => {
                message.style.display = 'none';
            }, 5000);
        });
        
        // Si message de succès, on cache le formulaire automatiquement
        @if(session('success'))
            formContainer.classList.remove('active');
            toggleFormBtn.textContent = 'Nouvelle Expédition';
        @endif
    });
</script>

</body>
</html>