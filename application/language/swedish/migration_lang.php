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

$lang['migration_none_found'] = 'Inga migrationer hittades.';
$lang['migration_not_found'] = 'Ingen migration hittades med versionsnummer: %s.';
$lang['migration_sequence_gap'] = 'Det finns en lucka i migrationssekvensen nära versionsnummer: %s.';
$lang['migration_multiple_version'] = 'Det finns flera migrationer med samma versionsnummer: %s.';
$lang['migration_class_doesnt_exist'] = 'Migrationsklassen "%s" hittades inte.';
$lang['migration_missing_up_method'] = 'Migrationsklassen "%s" saknar en "up"-metod.';
$lang['migration_missing_down_method'] = 'Migrationsklassen "%s" saknar en "down"-metod.';
$lang['migration_invalid_filename'] = 'Migrationen "%s" har ett ogiltigt filnamn.';
