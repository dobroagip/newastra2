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
define( 'DB_NAME', 'shop_database' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'Valul212Mk#' );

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
define( 'AUTH_KEY',         '4~*Lvkf!IAHxd+ke/~K35/vm)@7$~[di4R9q0I{Lp68`uQFs3U}9P#EXnj=F{RtU' );
define( 'SECURE_AUTH_KEY',  'S{,Fp4M7!S$eZ:oZ y$9MSYaDoD]W[@/Wp8Khc&(33o})q,N>23)[=rC`iBw-*>z' );
define( 'LOGGED_IN_KEY',    'B<&6VMAgP>EDOg+in=bkT_a]@zKwTU3j|oA~17%i<E4Q@Fthl9ifP+-zv+2B-dJT' );
define( 'NONCE_KEY',        '_8>4,;mR*.BO[W<TxptNHGdO/>[,$:Q|?DJ0gQCx*f59f{Eco+&h~Oe%6)h7Al[f' );
define( 'AUTH_SALT',        ')^i%_8LvI4w 5}^VbK?Wqkc}?HbGlmV9|Cfr`[QK}-+wY<>!7vQ49M;b+^zASb!l' );
define( 'SECURE_AUTH_SALT', 'Lys6^g+a2r;5XJ>Wxk3k~!-F=TuUp99JahZ#yYtqhPs[qG>({]Yti+!&ht91u%@e' );
define( 'LOGGED_IN_SALT',   '~6%hU`[.z7|nT7nTkAYcY=0_4A~X9iys>8BYFPJ0/cxprP6Yj.X{H[wDT.{@d7K-' );
define( 'NONCE_SALT',       'Zi@UNO[5LUunj<hZ;`20AL+%Bw_U;S5nz3u#u&efmF(V+4i{5V@*Z|UXsD$cT}u1' );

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
define('WP_ALLOW_REPAIR', true);

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
