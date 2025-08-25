<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\Response\Json;
use Bitrix\Main\UI\Extension;


if (!Loader::includeModule('sale') || !Loader::includeModule('iblock')) {
    return;
}

class RecentPurchasesComponent extends \CBitrixComponent implements Controllerable
{
    private const MAX_ITEMS = 10;

    public function configureActions()
    {
        return [
            'getRecentPurchases' => [
                'prefilters' => [],
                'postfilters' => []
            ]
        ];
    }

    public function executeComponent()
    {
        if (!Loader::includeModule('pull')) {
            $this->arResult['ERROR'] = 'Модуль pull не установлен';
            $this->includeComponentTemplate();
            return;
        }

        $this->arResult['ITEMS'] = $this->getRecentPurchases();
        $this->arResult['COMPONENT_ID'] = 'recent-purchases-' . uniqid();

        Extension::load(['pull.client']);

        $this->includeComponentTemplate();
    }

    public function getRecentPurchasesAction()
    {
        return new Json([
            'items' => $this->getRecentPurchases()
        ]);
    }

    private function getRecentPurchases(): array
    {
        $items = [];

        $products = \Bitrix\Sale\Basket::getList(
            [
                'select' => ['PRODUCT_ID', 'DATE_INSERT'],
                'order' => ['DATE_INSERT' => 'DESC'],
                'limit' => self::MAX_ITEMS,
            ]
        )->fetchAll();

        $productsId = array_column($products, 'PRODUCT_ID');
        $productsDate = array_column($products, 'DATE_INSERT');

        $elements = CIBlockElement::GetList(
            arOrder: ['ID' => $productsId],
            arFilter: ['ID' => $productsId],
            arSelectFields: ['ID', 'NAME', 'DETAIL_PAGE_URL'],
        );

        $counter = 0;
        while ($product = $elements->GetNext()) {
            $items[] = [
                'id' => $product['ID'],
                'name' => $product['NAME'],
                'url' => $product['DETAIL_PAGE_URL'],
                'time' => FormatDate('x', MakeTimeStamp($productsDate[$counter]))
            ];
            $counter++;
        }
        

        return $items;
    }
}
