<?php

$dictionary = array(
	'TEXT_CALENDAR_ADD' => 'Add calendar',
	'TEXT_CALENDAR_CALENDAR' => 'Calendar',
	'TEXT_CALENDAR_ALL' => 'All',
	'TEXT_CALENDAR_WIDGET_TYPE' => 'Widget type',
	'TEXT_CALENDAR_SUMMARY_7' => 'Summary (7 days)',
	'TEXT_CALENDAR_SUMMARY_14' => 'Summary (14 days)',
	'TEXT_CALENDAR_SUMMARY_3' => 'Summary (3 days)',
	'TEXT_CALENDAR_THIS_WEEK' => 'This week',
	'TEXT_CALENDAR_NEXT_WEEK' => 'Next week',
	'TEXT_CALENDAR_TODAY' => 'Today',
	'TEXT_CALENDAR_TOMORROW' => 'Tomorrow',
	'TEXT_CALENDAR_CODE' => 'Code',
	'TEXT_CALENDAR_PREVIEW' => 'Preview',
	'TEXT_CALENDAR_EVENTS' => 'Events',
	'TEXT_CALENDAR_FORMAT_TITLE' => 'Event description format',
	'TEXT_CALENDAR_TODAY_SUFFIX' => '(today)',
	'TEXT_CALENDAR_YESTERDAY_SUFFIX' => '(yesterday)',
	'TEXT_CALENDAR_TOMORROW_SUFFIX' => '(tomorrow)',
	'TEXT_CALENDAR_WIDGET_TITLE' => 'Calendar',
	'TEXT_CALENDAR_WIDGET_DESC' => 'Add calendar widget',
	'TEXT_CALENDAR_USE_BACKGROUND' => 'Use background',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
