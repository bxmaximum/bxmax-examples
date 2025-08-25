<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
/** @var CBitrixComponent $component */

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>

<div class="recent-purchases" id="<?= $arResult['COMPONENT_ID'] ?>">
    <div class="recent-purchases__header">
        <h4 class="recent-purchases__title">
            <i class="fa fa-shopping-cart"></i>
            <?= Loc::getMessage('RECENT_PURCHASES_TITLE') ?: 'Недавние покупки' ?>
        </h4>
        <div class="recent-purchases__live-indicator">
            <span class="live-dot"></span>
            Live
        </div>
    </div>
    
    <div class="recent-purchases__list" id="purchases-list">
        <?php if (!empty($arResult['ITEMS'])): ?>
            <?php foreach ($arResult['ITEMS'] as $item): ?>
                <div class="purchase-item" data-product-id="<?= $item['id'] ?>">
                    <div class="purchase-item__content">
                        <div class="purchase-item__text">
                            <a href="<?= $item['url'] ?>" class="purchase-item__link">
                                <?= htmlspecialchars($item['name']) ?>
                            </a>
                            <span class="purchase-item__time">
                                приобретён <?= $item['time'] ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="recent-purchases__empty">
                <i class="fa fa-info-circle"></i>
                <?= Loc::getMessage('RECENT_PURCHASES_EMPTY') ?: 'Пока нет покупок' ?>
            </div>
        <?php endif; ?>
    </div>
</div>