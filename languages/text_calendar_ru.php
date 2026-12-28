<?php

$dictionary = array(
	'TEXT_CALENDAR_ADD' => 'Добавить календарь',
	'TEXT_CALENDAR_CALENDAR' => 'Календарь',
	'TEXT_CALENDAR_ALL' => 'Все',
	'TEXT_CALENDAR_WIDGET_TYPE' => 'Тип виджета',
	'TEXT_CALENDAR_SUMMARY_7' => 'Суммарный (7 дней)',
	'TEXT_CALENDAR_SUMMARY_14' => 'Суммарный (14 дней)',
	'TEXT_CALENDAR_SUMMARY_3' => 'Суммарный (3 дня)',
	'TEXT_CALENDAR_THIS_WEEK' => 'Эта неделя',
	'TEXT_CALENDAR_NEXT_WEEK' => 'Следующая неделя',
	'TEXT_CALENDAR_TODAY' => 'Сегодня',
	'TEXT_CALENDAR_TOMORROW' => 'Завтра',
	'TEXT_CALENDAR_CODE' => 'Код',
	'TEXT_CALENDAR_PREVIEW' => 'Просмотр',
	'TEXT_CALENDAR_EVENTS' => 'События',
	'TEXT_CALENDAR_FORMAT_TITLE' => 'Формат описания событий',
	'TEXT_CALENDAR_TODAY_SUFFIX' => '(сегодня)',
	'TEXT_CALENDAR_YESTERDAY_SUFFIX' => '(вчера)',
	'TEXT_CALENDAR_TOMORROW_SUFFIX' => '(завтра)',
	'TEXT_CALENDAR_WIDGET_TITLE' => 'Календарь',
	'TEXT_CALENDAR_WIDGET_DESC' => 'Добавить виджет календаря',
	'TEXT_CALENDAR_USE_BACKGROUND' => 'Использовать фон',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
