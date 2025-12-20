<?php
// Définir le titre de la page
$page_title = "Contact";

// Inclure l'en-tête
include 'includes/header.php';

// Traitement du formulaire de contact
$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données du formulaire
    $name = clean_input($_POST['name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $subject = clean_input($_POST['subject'] ?? '');
    $message = clean_input($_POST['message'] ?? '');
    
    // Validation des données
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide.';
    } else {
        // Envoi de l'email (à remplacer par votre logique d'envoi d'email)
        $to = ADMIN_EMAIL;
        $email_subject = "Nouveau message de contact: " . htmlspecialchars($subject);
        $email_body = "Vous avez reçu un nouveau message de contact.\n\n" .
                     "Nom: " . htmlspecialchars($name) . "\n" .
                     "Email: " . htmlspecialchars($email) . "\n" .
                     "Sujet: " . htmlspecialchars($subject) . "\n" .
                     "Message:\n" . htmlspecialchars($message);
        $headers = "From: " . $email . "\r\n" .
                  "Reply-To: " . $email . "\r\n" .
                  "X-Mailer: PHP/" . phpversion();
        
        // Décommenter la ligne ci-dessous pour activer l'envoi d'email
        // mail($to, $email_subject, $email_body, $headers);
        
        $message_sent = true;
        
        // Réinitialiser les champs du formulaire
        $_POST = array();
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-6">
            <h1 class="mb-4">Contactez-nous</h1>
            <p class="lead">Une question ? Besoin d'aide ? Notre équipe est là pour vous !</p>
            
            <div class="contact-methods mt-5">
                <div class="d-flex mb-4">
                    <div class="me-4 text-primary">
                        <i class="fas fa-envelope fa-2x"></i>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p class="mb-1"><?php echo htmlspecialchars(ADMIN_EMAIL); ?></p>
                        <p class="mb-0">support@<?php echo parse_url(SITE_URL, PHP_URL_HOST); ?></p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-4 text-primary">
                        <i class="fas fa-phone fa-2x"></i>
                    </div>
                    <div>
                        <h4>Téléphone</h4>
                        <p class="mb-1">+212 657 92 63 94</p>
                        <p class="mb-0">Lun-Ven: 9h-18h</p>
                    </div>
                </div>
                
                <div class="d-flex">
                    <div class="me-4 text-primary">
                        <i class="fas fa-map-marker-alt fa-2x"></i>
                    </div>
                    <div>
                        <h4>Adresse</h4>
                        <p class="mb-1">564 Avenue Mohamed 5</p>
                        <p class="mb-0">Casablanca, Maroc</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mt-5 mt-lg-0">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <?php if ($message_sent): ?>
                        <div class="alert alert-success">
                            <h4 class="alert-heading">Message envoyé avec succès !</h4>
                            <p class="mb-0">Nous avons bien reçu votre message et nous vous répondrons dans les plus brefs délais.</p>
                        </div>
                    <?php elseif (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h3 class="mb-4">Envoyez-nous un message</h3>
                    
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="">Sélectionnez un sujet</option>
                                <option value="question" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'question') ? 'selected' : ''; ?>>Question générale</option>
                                <option value="support" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'support') ? 'selected' : ''; ?>>Support technique</option>
                                <option value="commande" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'commande') ? 'selected' : ''; ?>>Suivi de commande</option>
                                <option value="retour" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'retour') ? 'selected' : ''; ?>>Retour/Échange</option>
                                <option value="autre" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'autre') ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i> Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
