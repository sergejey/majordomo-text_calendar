<?php

$text_calendar_lang = defined('SETTINGS_SITE_LANGUAGE') ? SETTINGS_SITE_LANGUAGE : '';
if ($text_calendar_lang && file_exists(ROOT . 'languages/text_calendar_' . $text_calendar_lang . '.php')) {
    include_once(ROOT . 'languages/text_calendar_' . $text_calendar_lang . '.php');
}
if (file_exists(ROOT . 'languages/text_calendar_default.php')) {
    include_once(ROOT . 'languages/text_calendar_default.php');
}
$text_calendar_text = function ($key, $default) {
    $name = 'LANG_' . $key;
    return defined($name) ? constant($name) : $default;
};
$this->widget_types['chart'] = array(
    'TITLE' => $text_calendar_text('TEXT_CALENDAR_WIDGET_TITLE', 'Calendar'),
    'DESCRIPTION' => $text_calendar_text('TEXT_CALENDAR_WIDGET_DESC', 'Add calendar widget'),
    'PROPERTIES' => array(
        'calendar_id'=> array('DESCRIPTION' => $text_calendar_text('TEXT_CALENDAR_CALENDAR', 'Calendar'),
            '_CONFIG_TYPE'=>'select',
            '_CONFIG_OPTIONS'=>function () use ($text_calendar_text) {
                $options = SQLSelect("SELECT ID as VALUE, TITLE FROM t_calendars ORDER BY TITLE");
                $options[] = array('VALUE' => 0, 'TITLE' => $text_calendar_text('TEXT_CALENDAR_ALL', 'All'));
                return $options;
            }),
        'type'=>array('DESCRIPTION' => $text_calendar_text('TEXT_CALENDAR_WIDGET_TYPE', 'Widget type'),
            '_CONFIG_TYPE'=>'select',
            '_CONFIG_OPTIONS' => array(
                array('VALUE' => 'summary', 'TITLE' => $text_calendar_text('TEXT_CALENDAR_SUMMARY_7', 'Summary (7 days)')),
                array('VALUE' => 'summary3', 'TITLE' => $text_calendar_text('TEXT_CALENDAR_SUMMARY_3', 'Summary (3 days)')),
                array('VALUE' => 'week', 'TITLE' => $text_calendar_text('TEXT_CALENDAR_THIS_WEEK', 'This week')),
                array('VALUE' => 'today', 'TITLE' => $text_calendar_text('TEXT_CALENDAR_TODAY', 'Today')),
                array('VALUE' => 'tomorrow', 'TITLE' => $text_calendar_text('TEXT_CALENDAR_TOMORROW', 'Tomorrow')),
             ),
            'DEFAULT_VALUE'=>'summary'),
        'use_background'=>array('DESCRIPTION' => $text_calendar_text('TEXT_CALENDAR_USE_BACKGROUND', 'Use background'),
            '_CONFIG_TYPE'=>'yesno',
            'DEFAULT_VALUE'=>0)
    ),
    'RESIZABLE' => true,
    'DEFAULT_WIDTH' => 300,
    'DEFAULT_HEIGHT' => 200,
    'TEMPLATE' => 'file:text_calendar_block.html'
);