<?php

$dictionary = array(
	'TEXT_CALENDAR_ADD' => 'Додати календар',
	'TEXT_CALENDAR_CALENDAR' => 'Календар',
	'TEXT_CALENDAR_ALL' => 'Усі',
	'TEXT_CALENDAR_WIDGET_TYPE' => 'Тип віджета',
	'TEXT_CALENDAR_SUMMARY_7' => 'Сумарний (7 днів)',
	'TEXT_CALENDAR_SUMMARY_14' => 'Сумарний (14 днів)',
	'TEXT_CALENDAR_SUMMARY_3' => 'Сумарний (3 дні)',
	'TEXT_CALENDAR_THIS_WEEK' => 'Цей тиждень',
	'TEXT_CALENDAR_NEXT_WEEK' => 'Наступний тиждень',
	'TEXT_CALENDAR_TODAY' => 'Сьогодні',
	'TEXT_CALENDAR_TOMORROW' => 'Завтра',
	'TEXT_CALENDAR_CODE' => 'Код',
	'TEXT_CALENDAR_PREVIEW' => 'Перегляд',
	'TEXT_CALENDAR_EVENTS' => 'Події',
	'TEXT_CALENDAR_FORMAT_TITLE' => 'Формат опису подій',
	'TEXT_CALENDAR_TODAY_SUFFIX' => '(сьогодні)',
	'TEXT_CALENDAR_YESTERDAY_SUFFIX' => '(учора)',
	'TEXT_CALENDAR_TOMORROW_SUFFIX' => '(завтра)',
	'TEXT_CALENDAR_WIDGET_TITLE' => 'Календар',
	'TEXT_CALENDAR_WIDGET_DESC' => 'Додати віджет календаря',
	'TEXT_CALENDAR_USE_BACKGROUND' => 'Використовувати фон',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
