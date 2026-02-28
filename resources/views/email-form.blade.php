<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoyer un e-mail - NJIEZM.FR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            padding: 20px 0;
        }
        .container {
            max-width: 800px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 50px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .logo {
            font-family: 'Special Elite', cursive;
            font-size: 28px;
            color: #001F3F;
            text-decoration: none;
            letter-spacing: 5px;
            text-transform: uppercase;
        }
        .btn-primary {
            background-color: #D4AF37;
            border-color: #D4AF37;
            color: #001F3F;
        }
        .btn-primary:hover {
            background-color: #c4a027;
            border-color: #c4a027;
            color: #001F3F;
        }
        .form-label {
            font-weight: 600;
            color: #001F3F;
        }
        .alert-success {
            background-color: rgba(212, 175, 55, 0.1);
            border-color: #D4AF37;
            color: #001F3F;
        }
        .preview-btn {
            background-color: #001F3F;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        .preview-btn:hover {
            background-color: #001a35;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="https://njiezm.fr" class="logo">NJIEZM.FR</a>
            <h4 class="mt-3">Envoi d'e-mail - MG PLANNER</h4>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <form action="{{ route('send.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="subject" class="form-label">Objet de l'e-mail</label>
                <input type="text" class="form-control" id="subject" name="subject" value="Déploiement de MG PLANNER - Accès et Documentation" required>
            </div>
            
            <div class="mb-3">
                <label for="recipients" class="form-label">Destinataires</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="recipients" name="recipients" placeholder="michelle@example.com, contact@example.com" required>
                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#recipientsModal">
                        Ajouter
                    </button>
                </div>
                <div class="form-text">Séparez les adresses e-mail par des virgules.</div>
            </div>
            
            <div class="mb-3">
                <button type="button" class="preview-btn" data-bs-toggle="modal" data-bs-target="#previewModal">
                    Prévisualiser l'e-mail
                </button>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Envoyer l'e-mail</button>
            </div>
        </form>
    </div>

    <!-- Modal pour ajouter des destinataires -->
    <div class="modal fade" id="recipientsModal" tabindex="-1" aria-labelledby="recipientsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="recipientsModalLabel">Ajouter des destinataires</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipientInput" class="form-label">Adresse e-mail</label>
                        <input type="email" class="form-control" id="recipientInput" placeholder="exemple@domaine.com">
                    </div>
                    <div class="mb-3">
                        <label for="recipientsList" class="form-label">Liste des destinataires</label>
                        <textarea class="form-control" id="recipientsList" rows="3" placeholder="Les destinataires apparaîtront ici..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="addRecipientBtn">Ajouter</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour prévisualiser l'e-mail -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Prévisualisation de l'e-mail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe srcdoc="{{ file_get_contents(resource_path('views/email-template.blade.php')) }}" style="width: 100%; height: 500px; border: none;"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const recipientInput = document.getElementById('recipientInput');
            const recipientsList = document.getElementById('recipientsList');
            const recipientsField = document.getElementById('recipients');
            const addRecipientBtn = document.getElementById('addRecipientBtn');
            
            // Initialiser la liste des destinataires avec les valeurs existantes
            recipientsList.value = recipientsField.value;
            
            addRecipientBtn.addEventListener('click', function() {
                const email = recipientInput.value.trim();
                if (email && validateEmail(email)) {
                    if (recipientsList.value) {
                        recipientsList.value += ', ' + email;
                    } else {
                        recipientsList.value = email;
                    }
                    recipientsField.value = recipientsList.value;
                    recipientInput.value = '';
                } else {
                    alert('Veuillez entrer une adresse e-mail valide.');
                }
            });
            
            function validateEmail(email) {
                const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(String(email).toLowerCase());
            }
        });
    </script>
</body>
</html>