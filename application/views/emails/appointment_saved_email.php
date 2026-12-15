<?php
/**
 * Local variables.
 *
 * @var string $subject
 * @var string $message
 * @var array $appointment
 * @var array $service
 * @var array $provider
 * @var array $customer
 * @var array $settings
 * @var string|null $timezone
 * @var string $appointment_link
 */

$this->load->view('emails/partials/email_head', [
    'email_title' => lang('appointment_details_title'),
]);
?>

<h1 style="text-align: center;">
    <?= $subject ?>
</h1>

<p style="text-align: center;">
    <?= $message ?>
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
<br>

<?php
// Private services are not shown on the public booking page, so the
// customer reschedule/cancel link would error. Suppress it for them; the
// backend (calendar) link used by staff still works.
?>
<?php if (empty($service['is_private']) || !str_contains($appointment_link, '/booking/')): ?>
    <table class="btn btn-primary" role="presentation" border="0" cellpadding="0" cellspacing="0">
        <tbody>
            <tr>
                <td align="center">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                        <tbody>
                            <tr>
                                <td>
                                    <a href="<?= e($appointment_link) ?>" target="_blank">
                                        <?= lang('reschedule_or_cancel_appointment') ?>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>

<?php $this->load->view('emails/partials/email_footer', ['settings' => $settings]); ?>
