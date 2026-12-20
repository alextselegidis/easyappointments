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

$lang['db_invalid_connection_str'] = 'Det går inte att avgöra databasinställningarna utifrån den angivna anslutningssträngen.';
$lang['db_unable_to_connect'] = 'Det går inte att ansluta till databasservern med de angivna inställningarna.';
$lang['db_unable_to_select'] = 'Det går inte att välja den angivna databasen: %s';
$lang['db_unable_to_create'] = 'Det går inte att skapa den angivna databasen: %s';
$lang['db_invalid_query'] = 'Frågan du skickade är inte giltig.';
$lang['db_must_set_table'] = 'Du måste ange vilken databastabell som ska användas i frågan.';
$lang['db_must_use_set'] = 'Du måste använda "set"-metoden för att uppdatera en post.';
$lang['db_must_use_index'] = 'Du måste ange ett index att matcha mot vid batchuppdateringar.';
$lang['db_batch_missing_index'] = 'En eller flera rader som skickades för batchuppdatering saknar det angivna indexet.';
$lang['db_must_use_where'] = 'Uppdateringar är inte tillåtna om de inte innehåller en "where"-sats.';
$lang['db_del_must_use_where'] = 'Raderingar är inte tillåtna om de inte innehåller en "where"- eller "like"-sats.';
$lang['db_field_param_missing'] = 'För att hämta fält krävs namnet på tabellen som parameter.';
$lang['db_unsupported_function'] = 'Den här funktionen finns inte i den databas du använder.';
$lang['db_transaction_failure'] = 'Transaktionsfel: återställning utfördes.';
$lang['db_unable_to_drop'] = 'Det går inte att ta bort den angivna databasen.';
$lang['db_unsupported_feature'] = 'Funktionen stöds inte av den databasplattform du använder.';
$lang['db_unsupported_compression'] = 'Formatet för filkomprimering du valde stöds inte av din server.';
$lang['db_filepath_error'] = 'Det går inte att skriva data till den filsökväg du har angett.';
$lang['db_invalid_cache_path'] = 'Cachesökvägen du har angett är inte giltig eller inte skrivbar.';
$lang['db_table_name_required'] = 'Ett tabellnamn krävs för den här åtgärden.';
$lang['db_column_name_required'] = 'Ett kolumnnamn krävs för den här åtgärden.';
$lang['db_column_definition_required'] = 'En kolumndefinition krävs för den här åtgärden.';
$lang['db_unable_to_set_charset'] = 'Det går inte att ange teckenuppsättning för klientanslutningen: %s';
$lang['db_error_heading'] = 'Ett databasfel uppstod';
