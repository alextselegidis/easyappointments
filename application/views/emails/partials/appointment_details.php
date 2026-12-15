<?php
/**
 * Shared appointment and customer details tables for appointment emails.
 *
 * @var array $appointment
 * @var array $service
 * @var array $provider
 * @var array $customer
 * @var string|null $timezone
 */

$customer_first_name = trim((string) ($customer['first_name'] ?? ''));
$customer_last_name = trim((string) ($customer['last_name'] ?? ''));
$customer_full_name = trim($customer_first_name . ' ' . $customer_last_name);
$customer_email = trim((string) ($customer['email'] ?? ''));
$customer_phone_number = trim((string) ($customer['phone_number'] ?? ''));
$customer_address = trim((string) ($customer['address'] ?? ''));
?>

<h2 style="text-align: center;">
    <?= lang('appointment_details_title') ?>
</h2>

<table id="appointment-details" class="details-table" align="center">
    <tr>
        <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
            <?= lang('service') ?>
        </th>
        <td style="padding: 3px;">
            <?= e($service['name']) ?>
        </td>
    </tr>
    <tr>
        <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
            <?= lang('provider') ?>
        </th>
        <td style="padding: 3px;">
            <?= e($provider['first_name'] . ' ' . $provider['last_name']) ?>
        </td>
    </tr>
    <tr>
        <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
            <?= lang('start') ?>
        </th>
        <td style="padding: 3px;">
            <?= format_date_time($appointment['start_datetime']) ?>
        </td>
    </tr>
    <tr>
        <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
            <?= lang('end') ?>
        </th>
        <td style="padding: 3px;">
            <?= format_date_time($appointment['end_datetime']) ?>
        </td>
    </tr>
    <tr>
        <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
            <?= lang('timezone') ?>
        </th>
        <td style="padding: 3px;">
            <?= format_timezone($timezone) ?>
        </td>
    </tr>

    <?php if (!empty($appointment['status'])): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('status') ?>
            </th>
            <td style="padding: 3px;">
                <?= e($appointment['status']) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if (!empty($service['description'])): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('description') ?>
            </th>
            <td style="padding: 3px;">
                <?= nl2br(e($service['description'])) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if (!empty($appointment['location'])): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('location') ?>
            </th>
            <td style="padding: 3px;">
                <?php if (str_starts_with($appointment['location'], 'http')): ?>
                    <a href="<?= e($appointment['location']) ?>" target="_blank">
                        <?= e($appointment['location']) ?>
                    </a>
                <?php else: ?>
                    <?= e($appointment['location']) ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if (!empty($appointment['meeting_link'])): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('meeting_link') ?>
            </th>
            <td style="padding: 3px;">
                <a href="<?= e($appointment['meeting_link']) ?>" target="_blank">
                    <?= e($appointment['meeting_link']) ?>
                </a>
            </td>
        </tr>
    <?php endif; ?>

    <?php if (!empty($appointment['notes'])): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('notes') ?>
            </th>
            <td style="padding: 3px;">
                <?= nl2br(e($appointment['notes'])) ?>
            </td>
        </tr>
    <?php endif; ?>
</table>

<br>

<h2 style="text-align: center;">
    <?= lang('customer_details_title') ?>
</h2>

<table id="customer-details" class="details-table" align="center">
    <?php if ($customer_full_name !== ''): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('name') ?>
            </th>
            <td style="padding: 3px;">
                <?= e($customer_full_name) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if ($customer_email !== ''): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('email') ?>
            </th>
            <td style="padding: 3px;">
                <?= e($customer_email) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if ($customer_phone_number !== ''): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('phone_number') ?>
            </th>
            <td style="padding: 3px;">
                <?= e($customer_phone_number) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if ($customer_address !== ''): ?>
        <tr>
            <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                <?= lang('address') ?>
            </th>
            <td style="padding: 3px;">
                <?= e($customer_address) ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php for ($i = 1; $i <= 5; $i++): ?>
        <?php if (setting('display_custom_field_' . $i) && !empty($customer['custom_field_' . $i])): ?>
            <tr>
                <th scope="row" class="label" style="padding: 3px;font-weight: bold;text-align: left;">
                    <?= e(setting('label_custom_field_' . $i) ?: lang('custom_field') . ' #' . $i) ?>
                </th>
                <td style="padding: 3px;">
                    <?= e($customer['custom_field_' . $i]) ?>
                </td>
            </tr>
        <?php endif; ?>
    <?php endfor; ?>
</table>
