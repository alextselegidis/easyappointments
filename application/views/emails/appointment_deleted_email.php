<?php
/**
 * Local variables.
 *
 * @var array $appointment
 * @var array $service
 * @var array $provider
 * @var array $customer
 * @var array $settings
 * @var string|null $timezone
 * @var string $reason
 */

$this->load->view('emails/partials/email_head', [
    'email_title' => lang('appointment_cancelled_title'),
]);
?>

<h1 style="text-align: center;">
    <?= lang('appointment_cancelled_title') ?>
</h1>

<p style="text-align: center; margin-bottom: 40px">
    <?= lang('appointment_removed_from_schedule') ?>
</p>

<?php
$this->load->view('emails/partials/appointment_details', [
    'appointment' => $appointment,
    'service' => $service,
    'provider' => $provider,
    'customer' => $customer,
    'timezone' => $timezone,
]);
?>

<br>

<h2 style="text-align: center;">
    <?= lang('reason') ?>
</h2>

<p style="text-align: center;">
    <?= e($reason) ?>
</p>

<?php $this->load->view('emails/partials/email_footer', ['settings' => $settings]); ?>
