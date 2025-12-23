<?php

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

$GLOBALS['APPLICATION']->IncludeComponent(
    "ashez1313:tilda.form.webhook.handler",
    ".default",
    []
);

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
