<?php
unset($CFG);
global $CFG;
$CFG = new stdClass();

// Database connection. Values come from the environment, never from this file.
$CFG->dbtype    = 'mysqli';
$CFG->dblibrary = 'native';
$CFG->dbhost    = getenv('MOODLE_DB_HOST');
$CFG->dbname    = getenv('MYSQL_DATABASE');
$CFG->dbuser    = getenv('MYSQL_USER');
$CFG->dbpass    = getenv('MYSQL_PASSWORD');
$CFG->prefix    = 'mdl_';
$CFG->dboptions = ['dbcollation' => 'utf8mb4_unicode_ci'];

// Site address and shared file storage.
$CFG->wwwroot   = getenv('MOODLE_URL');
$CFG->dataroot  = '/var/www/moodledata';
$CFG->admin     = 'admin';
$CFG->directorypermissions = 02770;

// Sessions live in the database so any web server can serve a logged-in user.
$CFG->session_handler_class = '\core\session\database';

require_once(__DIR__ . '/lib/setup.php');
