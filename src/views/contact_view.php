<?php
require(MASTER_ROOT . 'src/partials/head.php');
?>
<?php
require(MASTER_ROOT . 'src/partials/nav.php');
?>
<?php
require(MASTER_ROOT . 'src/partials/header.php');
?>
<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

require MASTER_ROOT .'vendor/autoload.php';

use MailerSend\MailerSend;
use MailerSend\Helpers\Builder\Recipient;
use MailerSend\Helpers\Builder\EmailParams;

$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form data
    $email   = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?: '';
    $subject = $_POST['subject'] ?? 'General';
    $message = $_POST['message'] ?? '';

    // Debug output to ensure the data is coming through correctly
    echo "Email: " . $email . "<br>";
    echo "Subject: " . $subject . "<br>";
    echo "Message: " . $message . "<br>";

    // Validation & fallback defaults
    if (!$email || !$subject || !$message) {
        die('Please make sure all fields are filled.');
    }

    try {
        // Initialize MailerSend
        $mailersend = new MailerSend([
            'api_key' => 'API_KEY'
        ]);

        // Set recipients
        $recipients = [
            new Recipient('valentinesday2025aemaia@gmail.com', 'All about trees')
        ];

        // Set email parameters
        $emailParams = (new EmailParams())
            
            ->setFrom('noreply@test-65qngkdk3zjlwr12.mlsender.net') // email ONLY
            ->setFromName('Website Contact')  // Use a verified sender email
            ->setReplyTo($email)
            ->setRecipients($recipients)
            ->setSubject((string)$subject)
            ->setText((string)$message)
            ->setHtml('<p>' . nl2br(htmlspecialchars($message)) . '</p>');

        // Send email
        $mailersend->email->send($emailParams);

        $statusMessage = 'Message sent successfully!';
    } catch (Throwable $e) {
        $statusMessage = 'Error: ' . $e->getMessage();
    }
}
?>

<!-- Display status message under the form -->
<?php //if ($statusMessage): ?>
<!--    <div class="alert --><?php //= str_contains($statusMessage, 'success') ? 'alert-success' : 'alert-danger' ?><!--">-->
<!--        --><?php //= htmlspecialchars($statusMessage) ?>
<!--    </div>-->
<?php //endif; ?>


    <main>
<!-- container to form -->
    <div class="d-flex justify-content-center">
        <!-- Contact form  -->
        <!-- https://getbootstrap.com/docs/5.3/forms/form-control/--> 
<!--don't forget to add the name attribute and the required option-->
        <!-- https://getbootstrap.com/docs/5.3/components/buttons/--> 
<!-- g -> gutter class -->
            <form class="row g-3 align-items-center" 
             method="post">
                <div class=" mb-3" >
                <label for="exampleFormControlInput1" class="col-form-label-sm  g-3">Email address</label>
                <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" name="email" required>
                </div>
                <div class="col-form-label-sm col-auto">
                <label for="autoSizingSelect" class="col-form-label-sm  g-3" >Subject</label>
                <select class="form-select form-select-sm" id="autoSizingSelect" name="subject">
                <option value="" disabled selected hidden>Choose...</option>
                <option value="general">General</option>
                <option value="support">Support</option>
                <option value="feedback">Feedback</option>
                <option value="others">Others</option>
    </select>
  </div>
<!-- class mb-3 margin bottom default  0-> no margin; 5 _extra large-->
                <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="col-form-label-sm  g-3">Message</label>
                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="message" required></textarea>
                </div>
                
                <div class="mb-3 text-center">
                <button type="submit" class="btn btn-light mb-3 btn-sm">Send Message</button>
                </div>
<!-- Status message -->
        <?php if ($statusMessage): ?>
    <div class="alert <?= str_contains($statusMessage, 'success') ? 'alert-success' : 'alert-danger' ?>">
        <?= htmlspecialchars($statusMessage) ?>
    </div>
<?php endif; ?>

            </form>
        </div>
    </main>
<?php
require(MASTER_ROOT . 'src/partials/footer.php');
?>