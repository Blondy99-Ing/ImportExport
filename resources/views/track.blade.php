<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')
<!-- Extension de app.blade.php -->
 <style>
     * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            color: #333;
        }

        /* Header Styles */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #2c3e50;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .logo i {
            margin-right: 0.5rem;
            color: #007bff;
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links a:hover {
            color: #007bff;
        }

        .language-selector {
            position: relative;
        }

        .language-btn {
            background: none;
            border: 2px solid #007bff;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            color: #007bff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .language-btn:hover {
            background: #007bff;
            color: white;
        }

        .cta-button {
            background: #007bff;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .cta-button:hover {
            background: #0056b3;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #2c3e50;
            cursor: pointer;
        }

        /* Main Content */
        .main-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .tracking-container {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .tracking-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .tracking-header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .tracking-header p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Status Badge */
        .tracking-status {
            text-align: center;
            margin-bottom: 2rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-pending {
            background: #ffc107;
            color: #856404;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Tracking Number */
        .tracking-number {
            text-align: center;
            margin-bottom: 2rem;
            padding: 1rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
        }

        .tracking-number p {
            font-size: 1.2rem;
            color: #495057;
        }

        .tracking-number .number {
            font-weight: bold;
            color: #007bff;
            font-family: 'Courier New', monospace;
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: inline-block;
            margin-left: 1rem;
            border: 1px solid #dee2e6;
        }

        /* Barcode */
        .barcode-container {
            text-align: center;
            margin-bottom: 3rem;
            padding: 1rem;
            background: white;
            border-radius: 15px;
            border: 2px solid #e9ecef;
        }

        .barcode-placeholder {
            width: 300px;
            height: 80px;
            background: linear-gradient(90deg, #000 2px, transparent 2px),
                        linear-gradient(90deg, #000 1px, transparent 1px);
            background-size: 4px 100%, 2px 100%;
            margin: 0 auto;
            border-radius: 5px;
        }

        /* Progress Bar */
        .progress-container {
            margin-bottom: 3rem;
        }

        .progress-bar {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #e9ecef;
            z-index: 1;
            border-radius: 2px;
        }

        .progress-bar-fill {
            position: absolute;
            top: 50%;
            left: 0;
            height: 4px;
            background: #007bff;
            width: 40%;
            z-index: 2;
            border-radius: 2px;
            transition: width 0.5s ease;
        }

        .progress-step {
            position: relative;
            z-index: 3;
            text-align: center;
            flex: 1;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            transition: all 0.3s ease;
            border: 3px solid #e9ecef;
        }

        .progress-step.complete .step-icon {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border-color: #28a745;
        }

        .progress-step.active .step-icon {
            background: #007bff;
            color: white;
            border-color: #007bff;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .step-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .progress-step.complete .step-label,
        .progress-step.active .step-label {
            color: #333;
            font-weight: bold;
        }

        /* Info Sections */
        .info-section {
            margin-bottom: 3rem;
        }

        .info-header {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            border-bottom: 3px solid #667eea;
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-header::before {
            content: '';
            width: 4px;
            height: 1.5rem;
            background: #007bff;
            border-radius: 2px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .info-card {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .info-card h3 {
            color: #007bff;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-card h3::before {
            content: '📦';
            font-size: 1.5rem;
        }

        .info-card p {
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .info-card strong {
            color: #2c3e50;
        }

        /* Shipment Details */
        .shipment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .detail-item {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .detail-item:hover {
            border-color: #007bff;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.1);
        }

        .detail-label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .detail-value {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        /* Tables */
        .package-table, .history-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .package-table th, .history-table th {
            background: #007bff;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        .package-table td, .history-table td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .package-table tr:hover, .history-table tr:hover {
            background: #f8f9fa;
        }

        /* Map Container */
        .map-container {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            height: 300px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            border: 2px solid #2196f3;
            position: relative;
            overflow: hidden;
        }

        .map-container::before {
            content: '🗺️';
            font-size: 4rem;
            opacity: 0.5;
        }

        .map-container::after {
            content: 'Localisation: Virginia Tech, Blacksburg, VA, USA';
            position: absolute;
            bottom: 1rem;
            left: 1rem;
            background: rgba(255, 255, 255, 0.9);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            color: #2c3e50;
        }

        /* Action Buttons */
        .tracking-new-search {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .tracking-new-search p {
            margin-bottom: 1rem;
            font-size: 1.1rem;
            color: #495057;
        }

        .search-again-btn, .print-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 5px;
            margin: 0.5rem;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .search-again-btn:hover, .print-btn:hover {
            background: #0056b3;
        }

        .print-btn {
            background: #28a745;
        }

        .print-btn:hover {
            background: #1e7e34;
        }

        /* Footer */
        .tracking-footer {
            background: #2c3e50;
            color: white;
            padding: 2rem;
            border-radius: 5px;
            text-align: center;
            margin-top: 2rem;
        }

        .tracking-footer p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        /* Chat Button */
        .chat-button {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .chat-button:hover {
            transform: scale(1.1);
            background: #0056b3;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            nav {
                padding: 1rem;
            }

            .main-content {
                padding: 1rem;
            }

            .tracking-container {
                padding: 1rem;
            }

            .tracking-header h1 {
                font-size: 2rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .shipment-details {
                grid-template-columns: 1fr;
            }

            .progress-step {
                margin-bottom: 1rem;
            }

            .step-label {
                font-size: 0.8rem;
            }

            /* Tables en mode vertical sur mobile */
            .package-table, .history-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                border: none;
            }

            .package-table thead, .history-table thead {
                display: none;
            }

            .package-table tbody, .history-table tbody {
                display: block;
            }

            .package-table tr, .history-table tr {
                display: block;
                border: 1px solid #dee2e6;
                margin-bottom: 1rem;
                padding: 1rem;
                border-radius: 8px;
                background: white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                white-space: normal;
            }

            .package-table td, .history-table td {
                display: block;
                border: none;
                padding: 0.5rem 0;
                text-align: left;
                border-bottom: 1px solid #f8f9fa;
            }

            .package-table td:last-child, .history-table td:last-child {
                border-bottom: none;
            }

            .package-table td:before, .history-table td:before {
                content: attr(data-label);
                font-weight: bold;
                color: #007bff;
                display: inline-block;
                width: 120px;
                margin-right: 10px;
            }

            /* Labels pour les tableaux mobiles */
            .package-table tr td:nth-child(1):before { content: "Qté: "; }
            .package-table tr td:nth-child(2):before { content: "Type: "; }
            .package-table tr td:nth-child(3):before { content: "Description: "; }
            .package-table tr td:nth-child(4):before { content: "Longueur: "; }
            .package-table tr td:nth-child(5):before { content: "Largeur: "; }
            .package-table tr td:nth-child(6):before { content: "Hauteur: "; }
            .package-table tr td:nth-child(7):before { content: "Poids: "; }

            .history-table tr td:nth-child(1):before { content: "Date: "; }
            .history-table tr td:nth-child(2):before { content: "Heure: "; }
            .history-table tr td:nth-child(3):before { content: "Localisation: "; }
            .history-table tr td:nth-child(4):before { content: "Statut: "; }
            .history-table tr td:nth-child(5):before { content: "Mis à jour par: "; }
            .history-table tr td:nth-child(6):before { content: "Remarques: "; }
        }

        /* Additional animations */
        .tracking-container {
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
 </style>

@section('content')

<section class="tracking-section">
     <div class="tracking-container">
            <div class="tracking-header">
                <h1>Suivi de votre expédition</h1>
                <p>Restez informé de l'état de votre colis en temps réel</p>
            </div>

            <div class="tracking-status">
                <span class="status-badge status-pending">EN ATTENTE</span>
            </div>

            <div class="tracking-number">
                <p>Numéro de suivi: <span class="number">WPC05954199792-CARGO</span></p>
            </div>

            <div class="barcode-container">
                <div class="barcode-placeholder"></div>
            </div>

            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-bar-fill"></div>
                    <div class="progress-step complete">
                        <div class="step-icon"><i class="fas fa-check"></i></div>
                        <div class="step-label">Commande reçue</div>
                    </div>
                    <div class="progress-step active">
                        <div class="step-icon"><i class="fas fa-box"></i></div>
                        <div class="step-label">En préparation</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="step-label">En transit</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><i class="fas fa-truck"></i></div>
                        <div class="step-label">En livraison</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-icon"><i class="fas fa-home"></i></div>
                        <div class="step-label">Livré</div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h2 class="info-header">Informations d'expédition</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <h3>Expéditeur</h3>
                        <p><strong>Nom:</strong> Ti ti</p>
                        <p><strong>Adresse:</strong> Lows, 3556 San</p>
                        <p><strong>Téléphone:</strong> 77679888888</p>
                        <p><strong>Email:</strong> bigcoin32@gmail.com</p>
                    </div>
                    <div class="info-card">
                        <h3>Destinataire</h3>
                        <p><strong>Nom:</strong> Go back</p>
                        <p><strong>Adresse:</strong> 24768</p>
                        <p><strong>Téléphone:</strong> 5677788888</p>
                        <p><strong>Email:</strong> bigcoin011@gmail.com</p>
                    </div>
                </div>
                
                <div class="shipment-details">
                    <div class="detail-item">
                        <div class="detail-label">Origine</div>
                        <div class="detail-value">United States</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Destination</div>
                        <div class="detail-value">United States</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Type de colis</div>
                        <div class="detail-value">Money back</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Transporteur</div>
                        <div class="detail-value">USPS</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Mode d'expédition</div>
                        <div class="detail-value">Air Freight</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Référence transporteur</div>
                        <div class="detail-value">677778</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Produit</div>
                        <div class="detail-value">Cars</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Quantité</div>
                        <div class="detail-value">2</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Poids</div>
                        <div class="detail-value">1 kg</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Coût total</div>
                        <div class="detail-value">100$</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Mode de paiement</div>
                        <div class="detail-value">BACS</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Date prévue de livraison</div>
                        <div class="detail-value">21-10-2024</div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h2 class="info-header">Détails des colis</h2>
                <table class="package-table">
                    <thead>
                        <tr>
                            <th>Qté</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Longueur (cm)</th>
                            <th>Largeur (cm)</th>
                            <th>Hauteur (cm)</th>
                            <th>Poids (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2</td>
                            <td>Carton</td>
                            <td>Money</td>
                            <td>2</td>
                            <td>5</td>
                            <td>5</td>
                            <td>1</td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="margin-top: 15px; font-size: 0.9em; color: #666; background: #f8f9fa; padding: 1rem; border-radius: 10px;">
                    <p><strong>Poids volumétrique total:</strong> 0.02kg</p>
                    <p><strong>Volume total:</strong> 0.00010cu. m.</p>
                    <p><strong>Poids total réel:</strong> 2.00kg</p>
                </div>
            </div>

            <div class="info-section">
                <h2 class="info-header">Localisation actuelle</h2>
                <div class="map-container">
                    <!-- Carte interactive ou statique -->
                </div>
            </div>
                
            <div class="info-section">
                <h2 class="info-header">Historique d'expédition</h2>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Localisation</th>
                            <th>Statut</th>
                            <th>Mis à jour par</th>
                            <th>Remarques</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2024-11-21</td>
                            <td>18:42 pm</td>
                            <td>Virginia Tech, Blacksburg, VA, USA</td>
                            <td><span style="background: #ffc107; color: #856404; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">Pending</span></td>
                            <td>ThreeSistersShipper</td>
                            <td>Proceedings</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="tracking-new-search">
                <p>Souhaitez-vous suivre un autre colis?</p>
                <button class="search-again-btn" onclick="alert('Redirection vers la page de recherche...')">
                    <i class="fas fa-search"></i> Rechercher un autre colis
                </button>
                <button class="print-btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer les détails
                </button>
            </div>
            
            <div class="tracking-footer">
                <p>Pour toute question concernant votre expédition, veuillez contacter notre service client au +1(859) 468-1281 ou par email à info@threesistersshipping.com</p>
                <p>Veuillez noter que les informations de suivi sont mises à jour toutes les 2-4 heures. Merci de votre confiance.</p>
            </div>
        </div>
</section>

 <!-- Tracking Modal -->
 <div class="modal" id="trackingModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <form class="tracking-form" onsubmit="handleTracking(event)">
                <h2>Suivi de Colis</h2>
                <p>Entrez votre numéro de tracking pour suivre votre expédition</p>
                <input type="text" 
                       class="tracking-input" 
                       placeholder="Numéro de tracking"
                       required
                       pattern="[A-Za-z0-9]+"
                       title="Veuillez entrer un numéro de tracking valide">
                <button type="submit" class="tracking-submit">
                    <i class="fas fa-search"></i>
                    Suivre
                </button>
            </form>
        </div>
    </div>



@endsection