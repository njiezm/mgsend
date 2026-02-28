<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Special+Elite&family=Inter:wght@400;600;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #001F3F;
            color: #ffffff;
            border: 1px solid #D4AF37;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header {
            padding: 35px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            background-color: #001a35;
        }

        .logo {
            font-family: 'Special Elite', 'Courier New', monospace;
            font-size: 28px;
            color: #D4AF37;
            text-decoration: none;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .content {
            padding: 40px 30px;
            line-height: 1.7;
            color: #e0e0e0;
        }

        .greeting {
            font-size: 19px;
            color: #ffffff;
            margin-bottom: 25px;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .accent-box {
            background-color: rgba(212, 175, 55, 0.08);
            border-left: 3px solid #D4AF37;
            padding: 20px;
            margin: 25px 0;
        }

        .btn-main {
            display: inline-block;
            background-color: #D4AF37;
            color: #001F3F !important;
            padding: 14px 28px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 2px;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            margin-top: 15px;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .doc-section {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px dashed rgba(212, 175, 55, 0.4);
            padding: 20px;
            margin-top: 30px;
        }

        .doc-title {
            color: #D4AF37;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            margin-bottom: 15px;
            display: block;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .credentials-table {
            width: 100%;
            margin: 15px 0;
            font-size: 13px;
            border-collapse: collapse;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .credentials-table td {
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .label { 
            color: #D4AF37; 
            width: 110px; 
            font-weight: 600;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .list-item {
            margin-bottom: 12px;
            padding-left: 20px;
            position: relative;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .list-item::before {
            content: "→";
            position: absolute;
            left: 0;
            color: #D4AF37;
        }

        .signature {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sig-name {
            font-family: 'Special Elite', 'Courier New', monospace;
            color: #D4AF37;
            font-size: 20px;
            margin-bottom: 4px;
        }

        .sig-info {
            font-size: 12px;
            color: #a0a0a0;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .footer {
            padding: 20px;
            text-align: center;
            font-size: 11px;
            color: #666;
            background: #00152b;
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        a { color: #D4AF37; text-decoration: underline; }
        
        /* Styles pour les paragraphes */
        p {
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin-bottom: 15px;
        }
        
        /* Styles pour les éléments strong */
        strong {
            font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <a href="https://njiezm.fr" class="logo">NJIEZM.FR</a>
        </div>

        <div class="content">
            <div class="greeting" style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 19px; color: #ffffff; margin-bottom: 25px;">Bonjour Michelle,</div>
            
            <p style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">J'espère que tu vas bien.</p>
            
            <p style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Je me permets de revenir vers toi concernant le déploiement test de <strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">MG PLANNER</strong>, désormais accessible sur mon serveur de production :</p>

            <div class="accent-box" style="text-align: center;">
                <strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">Plateforme MG PLANNER</strong><br>
                <a href="https://mgplanner.njiezm.fr" class="btn-main">Accéder au déploiement</a>
            </div>

            <p style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;"><strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">Identifiants de connexion :</strong></p>
            <table class="credentials-table">
                <tr>
                    <td class="label">Utilisateur :</td>
                    <td>mgi@mgexpertise.fr</td>
                </tr>
                <tr>
                    <td class="label">Mot de passe :</td>
                    <td><code>ieHexQeepVQ#</code></td>
                </tr>
            </table>

            <!-- Nouvelle Section Documentation -->
            <div class="doc-section">
                <span class="doc-title">📚 Documentation & Fichiers</span>
                <div class="list-item">
                    <strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">Guide complet :</strong> <a href="https://mgplanner.njiezm.fr/notice_import.html" target="_blank">Comment importer les données annuelles ?</a>
                </div>
                <div class="list-item">
                    <strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">Dépôt annuel :</strong> Directement via l'interface après connexion admin.
                </div>
            </div>

            <p style="margin-top: 30px; font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Comme la nouvelle période fiscale vient de débuter, je propose que nous planifiions un rendez-vous afin de vous accompagner dans l'utilisation de la plateforme. Je peux me rendre disponible pour :</p>

            <div style="margin-bottom: 30px;">
                <div class="list-item">Configuration des comptes utilisateurs</div>
                <div class="list-item">Affinage de la répartition des dossiers</div>
                <div class="list-item">Session de formation (Présentiel ou Distanciel)</div>
            </div>

            <p style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Merci de me dire quels créneaux te conviendraient pour organiser cette séance.</p>
            
            <p style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Bien à toi,</p>

            <div class="signature">
                <div class="sig-name">N'jie ZAMON</div>
                <div class="sig-info">
                    <strong style="font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight: 600;">Développeuse Fullstack</strong><br>
                    📧 njiezamon10@gmail.com | 📞 +596 696 70 39 22<br>
                    <a href="https://njiezm.fr" style="text-decoration:none; letter-spacing: 1px;">WWW.NJIEZM.FR</a>
                </div>
            </div>
        </div>

        <div class="footer">
            © 2024 NJIEZM.FR - Solutions Digitales pour Experts-Comptables.
        </div>
    </div>
</body>
</html>