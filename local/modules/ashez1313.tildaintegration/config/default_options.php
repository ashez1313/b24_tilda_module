<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/********************************************************************************************
 ****************************** Module default options **************************************
 ********************************************************************************************/

$arDefaultOptions = [

    /**
     * Main options
     */

    // enable / disable module globally
    "ashez1313_tildaintegration_option_module_enabled" => "N",

    /**
     * CRM options
     */

    // Defauld assigned by ID
    "ashez1313_tildaintegration_option_crm_default_assigned_by_id" => "1",
    // CRM entity to create on form submission
    "ashez1313_tildaintegration_option_crm_entity_type" => "LEAD",
    // CRM deal category id
    "ashez1313_tildaintegration_option_crm_deal_category_id" => "0",
    // Source ID for CRM entities
    "ashez1313_tildaintegration_option_crm_source_id" => "WEB",
    // Create contact entity or not
    "ashez1313_tildaintegration_option_crm_needs_create_contact" => "N",

    /**
     * Yandex REST API options
     */
    // Enable Yandex Integration
    "ashez1313_tildaintegration_option_yandex_integration_enabled" => "N",
    // Yandex client ID
    "ashez1313_tildaintegration_option_yandex_client_id" => "",
    // Yandex client secret
    "ashez1313_tildaintegration_option_yandex_client_secret" => "",
    // Yandex OAuth token
    "ashez1313_tildaintegration_option_yandex_oauth_token" => "",

    /**
     * Logging options
     */

    // enable file logging
    "ashez1313_tildaintegration_option_enable_file_logging" => "N",
    // logs directory
    "ashez1313_tildaintegration_option_log_dir" => "/local/log/ashez1313/tildaintegration/",
    // enable journal logging
    "ashez1313_tildaintegration_option_enable_journal_logging" => "N",
    // enable error alerts via im
    "ashez1313_tildaintegration_option_enable_error_alerts" => "N",

];
