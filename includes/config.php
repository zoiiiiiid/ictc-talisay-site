<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Manila');

const SITE_SHORT = 'ICTC Talisay City';

const OFFICE_NAME = 'Information & Communication Technology Center (ICTC)';
const PARENT_OFFICE = 'Local Youth Development Office (LYDO)';
const MAIN_DEPARTMENT = 'City Social Welfare and Development Office (CSWDO)';
const INSTITUTION_TYPE = 'Local Government Unit (LGU) Office';

const OFFICE_ADDRESS = 'Talisay City Hall, Talisay City, Negros Occidental';
const CONTACT_PERSON = 'Ms. Katheryn L. Rebelica';
const DESIGNATION = 'Local Youth Development Officer & ICT Center Head';
const CONTACT_NUMBER = '(034) 447-6361';
const MOBILE_NUMBER = '+63 907-527-7435';
const EMAIL_ADDRESS = 'lydo6115@gmail.com';

const OFFICE_HOURS = 'Monday to Friday, 8:00 AM – 5:00 PM';
const MAP_EMBED_URL = 'https://www.google.com/maps?q=Talisay%20City%20Hall%20Negros%20Occidental&output=embed';

const NEWS_JSON_PATH = __DIR__ . '/../data/news.json';
const INQUIRIES_LOG_PATH = __DIR__ . '/../data/inquiries.log';

/**
 * IMPORTANT: Your uploads must be here:
 * PUBLIC_HTML/uploads/news
 */
const NEWS_UPLOAD_DIR = __DIR__ . '/../uploads/news';
const NEWS_UPLOAD_PUBLIC_PREFIX = 'uploads/news'; // store relative (no leading slash)

/**
 * Optional RSS feed
 */

const NEWS_FEED_URL = '';
const NEWS_FEED_CACHE_PATH = __DIR__ . '/../data/news_feed_cache.json';
const NEWS_FEED_CACHE_TTL_SECONDS = 1800;

/**
 * Admin credentials:
 * Generate a password hash locally:
 *   php -r "echo password_hash('YOUR_STRONG_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
 * Then paste the output below.
 */
const ADMIN_USER = 'admin';
const ADMIN_PASS_HASH = '$2y$10$N2O9L0lNmnaQP6RMSEMOzu/KFsu/d6hlFBf.RzjlG.0D2okQbudg6';