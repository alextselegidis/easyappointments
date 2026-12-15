<?php
/**
 * Local variables.
 *
 * @var string $subject
 * @var string $message
 * @var array $settings
 */

$this->load->view('emails/partials/email_head', [
    'email_title' => $subject,
    'logo_max_width' => '80px',
]);
?>

<h2>
    <?= $subject ?>
</h2>
<p>
    <?= $message ?>
</p>

<?php $this->load->view('emails/partials/email_footer', ['settings' => $settings]); ?>
