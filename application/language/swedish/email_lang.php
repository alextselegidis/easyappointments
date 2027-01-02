<?php
/**
 * System messages translation for CodeIgniter(tm)
 *
 * @author    CodeIgniter community
 * @copyright    Copyright (c) 2014-2018, British Columbia Institute of Technology (http://bcit.ca/)
 * @license    http://opensource.org/licenses/MIT	MIT License
 * @link    https://codeigniter.com
 */
defined('BASEPATH') or exit('Direktaccess till skriptet är inte tillåtet');

$lang['email_must_be_array'] = 'Valideringsmetoden för e-post måste få en array.';
$lang['email_invalid_address'] = 'Ogiltig e-postadress: %s';
$lang['email_attachment_missing'] = 'Det gick inte att hitta följande bifogade fil: %s';
$lang['email_attachment_unreadable'] = 'Det gick inte att öppna den här bifogade filen: %s';
$lang['email_no_from'] = 'Det går inte att skicka e-post utan ett "From"-huvud.';
$lang['email_no_recipients'] = 'Du måste ange mottagare: To, Cc eller Bcc';
$lang['email_send_failure_phpmail'] = 'Det gick inte att skicka e-post med PHP mail(). Din server är kanske inte konfigurerad för att skicka e-post med den här metoden.';
$lang['email_send_failure_sendmail'] = 'Det gick inte att skicka e-post med PHP Sendmail. Din server är kanske inte konfigurerad för att skicka e-post med den här metoden.';
$lang['email_send_failure_smtp'] = 'Det gick inte att skicka e-post med PHP SMTP. Din server är kanske inte konfigurerad för att skicka e-post med den här metoden.';
$lang['email_sent'] = 'Ditt meddelande har skickats med följande protokoll: %s';
$lang['email_no_socket'] = 'Det gick inte att öppna en socket till Sendmail. Kontrollera inställningarna.';
$lang['email_no_hostname'] = 'Du har inte angett något värdnamn för SMTP.';
$lang['email_smtp_error'] = 'Följande SMTP-fel uppstod: %s';
$lang['email_no_smtp_unpw'] = 'Fel: Du måste ange ett SMTP-användarnamn och lösenord.';
$lang['email_failed_smtp_login'] = 'Det gick inte att skicka kommandot AUTH LOGIN. Fel: %s';
$lang['email_smtp_auth_un'] = 'Det gick inte att autentisera användarnamnet. Fel: %s';
$lang['email_smtp_auth_pw'] = 'Det gick inte att autentisera lösenordet. Fel: %s';
$lang['email_smtp_data_failure'] = 'Det gick inte att skicka data: %s';
$lang['email_exit_status'] = 'Statuskod vid avslut: %s';
