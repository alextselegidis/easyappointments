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

$lang['db_invalid_connection_str'] = 'Não foi possível determinar as definições da base de dados a partir da cadeia de ligação indicada.';
$lang['db_unable_to_connect'] = 'Não foi possível estabelecer uma ligação ao servidor da base de dados com as definições fornecidas.';
$lang['db_unable_to_select'] = 'Não foi possível selecionar a base de dados indicada: %s';
$lang['db_unable_to_create'] = 'Não foi possível criar a base de dados indicada: %s';
$lang['db_invalid_query'] = 'A consulta SQL indicada não é válida.';
$lang['db_must_set_table'] = 'É necessário indicar a tabela da base de dados a utilizar na consulta.';
$lang['db_must_use_set'] = 'É necessário utilizar o método "set" para atualizar um registo.';
$lang['db_must_use_index'] = 'É necessário indicar o índice de correspondência para as atualizações em lote.';
$lang['db_batch_missing_index'] = 'Falta o índice indicado numa ou mais linhas submetidas para atualização em lote.';
$lang['db_must_use_where'] = 'Não são permitidas atualizações sem uma cláusula "where".';
$lang['db_del_must_use_where'] = 'Não são permitidas eliminações sem uma cláusula "where" ou "like".';
$lang['db_field_param_missing'] = 'Para obter os campos, é necessário indicar o nome da tabela como parâmetro.';
$lang['db_unsupported_function'] = 'Esta funcionalidade não está disponível na base de dados utilizada.';
$lang['db_transaction_failure'] = 'Falha na transação: foi reposto o estado anterior (rollback).';
$lang['db_unable_to_drop'] = 'Não foi possível eliminar a base de dados indicada.';
$lang['db_unsupported_feature'] = 'A plataforma de base de dados utilizada não suporta esta funcionalidade.';
$lang['db_unsupported_compression'] = 'O servidor não suporta o formato de compressão de ficheiros selecionado.';
$lang['db_filepath_error'] = 'Não foi possível escrever dados no caminho de ficheiro indicado.';
$lang['db_invalid_cache_path'] = 'O caminho indicado para a cache é inválido ou não tem permissões de escrita.';
$lang['db_table_name_required'] = 'É necessário um nome de tabela para esta operação.';
$lang['db_column_name_required'] = 'É necessário um nome de coluna para esta operação.';
$lang['db_column_definition_required'] = 'É necessária uma definição de coluna para esta operação.';
$lang['db_unable_to_set_charset'] = 'Não foi possível definir o conjunto de caracteres da ligação ao cliente: %s';
$lang['db_error_heading'] = 'Ocorreu um erro na base de dados';
