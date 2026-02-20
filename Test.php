<?php
/* Template Name: Unsubscribe */

global $wpdb;
$table = $wpdb->prefix . 'email_unsubscribes';

/* Get email from URL (SAFE + VALIDATED) */
$email = '';

if (isset($_GET['email'])) {
    $email = sanitize_email($_GET['email']);

    if (!is_email($email)) {
        $email = '';
    }
}

/* Handle form submission */
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['unsubscribe_nonce']) ||
        !wp_verify_nonce($_POST['unsubscribe_nonce'], 'unsubscribe_action')
    ) {
        die('Invalid request');
    }

    $unsub_email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';

    if ($unsub_email && is_email($unsub_email)) {

        $wpdb->replace(
            $table,
            [
                'email' => $unsub_email,
                'unsubscribed_at' => current_time('mysql')
            ],
            ['%s', '%s']
        );

        $message = "You have successfully unsubscribed: " . esc_html($unsub_email);
    } else {
        $message = "Invalid email address.";
    }
}
?>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 0;
    background-color: #e9edf2;
    font-family: Helvetica, Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    background: #eff2f7;
    border: 1px solid #c0ccd9;
    max-width: 540px;
    width: 90%;
    padding: 17px;
    border-radius: 6px;
    box-shadow: 0 0 0 1px #dcdcdc;
    text-align: center;
}

h1 {
    font-size: 32px;
    font-weight: bold;
    color: #3C4858;
    margin: 0;
    padding: 16px;
    line-height: 1.5em;
    text-align: left;
}

p {
    font-size: 16px;
    color: #3C4858;
    margin: 0;
    padding: 16px;
    line-height: 1.5em;
    text-align: left;
}

.email {
    font-size: 16px;
    color: #3C4858;
    font-weight: 700;
    margin: 0;
    padding: 16px;
    line-height: 1.5em;
}

.main-btn {
    padding: 16px;
}

.main-btn form {
    margin: 0;
}

.btn {
    background-color: #3C4858;
    color: #ffffff;
    border: none;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 4px;
    cursor: pointer;
}

.btn:hover {
    opacity: 0.9;
}

.success-message {
    font-size: 16px;
    color: green;
    margin: 0;
    padding: 16px;
    line-height: 1.5em;
    text-align: left;
}
</style>

<div class="container">
<h1>Unsubscription</h1>

<?php if ($message == ''): ?>

    <?php if ($email): ?>
        <p>
            Click on 'Unsubscribe' to stop receiving emails from this sender on this email address.
        </p>

        <div class="email"><?php echo esc_html($email); ?></div>

        <div class="main-btn">
            <form method="POST">
                <?php wp_nonce_field('unsubscribe_action', 'unsubscribe_nonce'); ?>
                <input type="hidden" name="email" value="<?php echo esc_attr($email); ?>">
                <button type="submit" class="btn">Unsubscribe</button>
            </form>
        </div>

    <?php else: ?>
        <p>No valid email address detected.</p>
    <?php endif; ?>

<?php else: ?>

    <div class="success-message">
        <?php echo $message; ?>
    </div>

<?php endif; ?>

</div>