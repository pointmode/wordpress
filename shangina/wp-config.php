<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'shangina' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'hK[np2e3LY>ml*[%oo(5n&4R;Q#/=GZVH|IPVna)m~9f$JMM2sFY/SJWtIAhp^nF' );
define( 'SECURE_AUTH_KEY',  '|1u(`/c3efS>$=EMPwzkyE<z0V9YO;nSF*r6]f$$2U$.f~4,J5M%4y!V<1/`t};x' );
define( 'LOGGED_IN_KEY',    '3<{DuayFCJlDd][33LDpviWI;,+G$*]hhmin*IvEG]@s8Qi{av%AJ{+>c3@%3k{D' );
define( 'NONCE_KEY',        '!S_~s/-Lg,h:3~^W0<DB_H%S4{Q@w6.uhQisa[WeUipoKgzKWP*xGD|M?qvkpnL@' );
define( 'AUTH_SALT',        'zU6Dj8I/vyzmI9P<=%J~Dh{A6bMBH9bE}X^$Pxk-?0)pB7N^VeKq~}VK--G>H}&)' );
define( 'SECURE_AUTH_SALT', ']6H=n9_qI.WHW&w5;7on$yjdT-}}_Ek]FlP9h{4u?EV(KPlFi&}OR-8[;WZf8&T;' );
define( 'LOGGED_IN_SALT',   ')I/rz6a3e/S9`+#rmir!TQ#Mgt3<5~fJ{+b1oDDkYY[D%S!*xGD mt;NV^^cL2pl' );
define( 'NONCE_SALT',       '0VRx(16$%nYI<he(*y#|2JA_jM%6:Wz7Z$fxa8.[.n7C[&??$jLQ9r<IJ$OczptS' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
