<?php
/**
*
* This file is part of the phpBB Forum Software package.
*
* @copyright (c) phpBB Limited <https://www.phpbb.com>
* @translated 2014 phpBBArabia.com
* 2017 Updated and maintained by Saeed Hubaishan <https://phpbb-ar.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
* For full copyright and license information, please see
* the docs/CREDITS.txt file.
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

// Bot settings
$lang = array_merge($lang, array(
	'BOTS'				=> 'إدارة البوتات',
	'BOTS_EXPLAIN'		=> 'البوتات والعناكب  هم وكلاء يستخدمون غالبًا من قبل محركات البحث لتحديث قواعد بياناتهم. وهذه البوتات غالبًا ما تفشل في التعامل مع نظام الجلسات عند دخولها للمنتدى وهذا يخل بعمل عداد الزوار ويزيد من الحمل وأحيانًا لا تنجح بأرشفة المنتدى بالصورة المطلوبة، هنا يمكنك ضبط نوع معين من الأعضاء للتغلب على هذه المشاكل',
	'BOT_ACTIVATE'		=> 'تفعيل',
	'BOT_ACTIVE'		=> 'مفعل',
	'BOT_ADD'			=> 'إضافة بوت',
	'BOT_ADDED'			=> 'أضيف بوت جديد بنجاح',
	'BOT_AGENT'			=> 'Agent مطابق',
	'BOT_AGENT_EXPLAIN'	=> 'متغير يطابق عميل مستعرض العناكب، التطابقات الجزئية مسموح بها',
	'BOT_DEACTIVATE'	=> 'تعطيل',
	'BOT_DELETED'		=> 'حُذِف البوت بنجاح',
	'BOT_EDIT'			=> 'تعديل البوت',
	'BOT_EDIT_EXPLAIN'	=> 'هنا يمكنك إضافة أو تعديل البوت معين. يمكنك تعريف البوت بواسطة agent أو رقم IP (أو سلسلة من أرقام IP). كن حذرًا عند تعريف هذه البيانات، يمكنك أيضًا اختيار اللغة والاستايل الذي سيستعملهما البوت عن زيارة المنتدى. قد يساعدك هذا الخيار في تقليل الباندوث بتخصيص استايل خفيف البوت. لا تنس أن تقوم بضبط الصلاحيات لمجموعة محركات البحث',
	'BOT_GROUP'			=> 'مجموعة الروبوتات',
	'BOT_GROUP_EXPLAIN'	=> 'اختر المجموعة التي ينتمي إليها هذا البوت.',
	'BOT_LANG'			=> 'اللغة',
	'BOT_LANG_EXPLAIN'	=> 'اللغة المستخدمة للبوت كما هي في المتصفح',
	'BOT_LAST_VISIT'	=> 'آخر زيارة',
	'BOT_IP'			=> 'رقم IP الخاص بالبوت',
	'BOT_IP_EXPLAIN'	=> 'المطابقة الجزئية مسموح بها، ضع فواصل بين العنوانين',
	'BOT_NAME'			=> 'الاسم',
	'BOT_NAME_EXPLAIN'	=> 'يستخدم فقط لمعلوماتك الخاصة',
	'BOT_NAME_TAKEN'	=> 'الاسم تم استعاله من قبل في منتداك ولا تستطيع استعماله لهذا البوت',
	'BOT_NEVER'			=> 'أبدًا',
	'BOT_STYLE'			=> 'الاستايل',
	'BOT_STYLE_EXPLAIN'	=> 'استايل المنتدى المستخدم بواسطة البوت',
	'BOT_UPDATED'		=> 'تعدّل البوت بنجاح',

	'ERR_BOT_AGENT_MATCHES_UA'	=> 'agent الذي أدخلته هو نفسه المستخدم بواسطتك حاليًا، الرجاء إضافة agent خاص بالـ bot',
	'ERR_BOT_NO_IP'				=> 'الـ IP الذي أدخلته غير صالح أو الخادم لديه مشكلة',
	'ERR_BOT_NO_MATCHES'		=> 'لابد أن تدخل رقم IP أو agent لهذا البوت',
	'ERR_BOT_NO_NAME'			=> 'يجب أن تدخل اسم البوت.',

	'NO_BOT'		=> 'لا يوجد بوت بهذا الرقم',
	'NO_BOT_GROUP'	=> 'غير قادر على تحديد مجموعة محركات البحث',
));
