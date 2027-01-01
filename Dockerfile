FROM moodlehq/moodle-php-apache:8.4

ADD https://github.com/moodle/moodle.git#v5.3.2 /var/www/html

COPY config.php /var/www/html/config.php
