<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
    "NAME" => "Лента покупок в реальном времени",
    "DESCRIPTION" => "Отображает недавние покупки с обновлением в реальном времени через модуль pull",
    "ICON" => "/images/icon.gif",
    "CACHE_PATH" => "Y",
    "SORT" => 100,
    "PATH" => array(
        "ID" => "bxmax",
        "NAME" => "BXMAX",
        "CHILD" => array(
            "ID" => "recent-purchases",
            "NAME" => "Лента покупок"
        )
    )
);
