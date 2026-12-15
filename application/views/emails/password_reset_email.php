<?php
/**
 * Local variables.
 *
 * @var string $subject
 * @var string $message
 * @var string $reset_link
 * @var array $settings
 */

$this->load->view('emails/partials/email_head', [
    'email_title' => $subject,
    'logo_max_width' => '80px',
    'content_td_attrs' => ' align="center" style="text-align: center;"',
]);
?>

<h2 style="text-align: center;">
    <?= $subject ?>
</h2>
<p style="text-align: center;">
    <?= $message ?>
</p>

<!-- Reset Password Button -->
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
    <tbody>
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <td>
                                <a href="<?= e($reset_link) ?>" target="_blank">
                                    <?= lang('reset_password') ?>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>

<p class="warning-text">
    <?= lang('password_reset_link_expires') ?>
</p>
<p class="warning-text">
    <?= lang('password_reset_ignore_message') ?>
</p>

<?php $this->load->view('emails/partials/email_footer', ['settings' => $settings]); ?>
