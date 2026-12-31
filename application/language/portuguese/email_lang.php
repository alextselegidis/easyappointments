<?php
/**
 * System messages translation for CodeIgniter(tm)
 *
 * @author    CodeIgniter community
 * @copyright    Copyright (c) 2014-2018, British Columbia Institute of Technology (http://bcit.ca/)
 * @license    http://opensource.org/licenses/MIT	MIT License
 * @link    https://codeigniter.com
 */
defined('BASEPATH') or exit('No direct script access allowed');

$lang['email_must_be_array'] = 'O método de validação de e-mail requer um array como argumento.';
$lang['email_invalid_address'] = 'Endereço de e-mail inválido: %s';
$lang['email_attachment_missing'] = 'Não foi possível localizar o seguinte anexo de e-mail: %s';
$lang['email_attachment_unreadable'] = 'Não foi possível abrir este anexo: %s';
$lang['email_no_from'] = 'Não é possível enviar um e-mail sem o cabeçalho "From".';
$lang['email_no_recipients'] = 'É necessário indicar os destinatários: To, Cc ou Bcc.';
$lang['email_send_failure_phpmail'] = 'Não foi possível enviar o e-mail através de PHP mail(). O servidor pode não estar configurado para utilizar este método.';
$lang['email_send_failure_sendmail'] = 'Não foi possível enviar o e-mail através de PHP Sendmail. O servidor pode não estar configurado para utilizar este método.';
$lang['email_send_failure_smtp'] = 'Não foi possível enviar o e-mail através de PHP SMTP. O servidor pode não estar configurado para utilizar este método.';
$lang['email_sent'] = 'A mensagem foi enviada com sucesso através do seguinte protocolo: %s';
$lang['email_no_socket'] = 'Não foi possível abrir um socket para o Sendmail. Verifique as definições.';
$lang['email_no_hostname'] = 'Não foi indicado o nome do servidor SMTP.';
$lang['email_smtp_error'] = 'Ocorreu o seguinte erro SMTP: %s';
$lang['email_no_smtp_unpw'] = 'Erro: é necessário definir um nome de utilizador e uma palavra-passe para o SMTP.';
$lang['email_failed_smtp_login'] = 'Falha no envio do comando AUTH LOGIN. Erro: %s';
$lang['email_smtp_auth_un'] = 'Falha na autenticação do nome de utilizador. Erro: %s';
$lang['email_smtp_auth_pw'] = 'Falha na autenticação da palavra-passe. Erro: %s';
$lang['email_smtp_data_failure'] = 'Não foi possível enviar os dados: %s';
$lang['email_exit_status'] = 'Código de estado de saída: %s';
