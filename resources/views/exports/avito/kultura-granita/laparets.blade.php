{{---------------------BAUSERVICE--------------------------}}
@foreach($laparets as $product)

    @php
//        if (isset($product->originals->Name)) {
//            $use_name = $product->originals->Name;
//        } else {
//            $use_name = $product->Name;
//        }

        $use_name = $product->Name;

        $product_type = avito_type($use_name);

        switch ($product_type) {
            case 'Керамогранит':
                $GoodsSubType = 'Отделка';
                $FinishingMaterialsType = 'Керамическая плитка и керамогранит';
                $CeramicPorcelainTilesSubType = 'Керамогранит';
                $Brand = $product->Producer_Brand;
                $TileType = '';
                $SpaceType = '';
                $InstallationType = avito_bauservice_for($product->Architectural_surface);
                $Width = avito_bauservice_size($product->Height, 5, 200, $use_name, 'W');
                $Length = avito_bauservice_size($product->Lenght, 5, 400, $use_name, 'L');
                $Thickness = avito_bauservice_height($product->Thickness, 2, 30);
                $Pattern = avito_bauservice_pattern($use_name, $product->DesignValue);
                $Color = avito_bauservice_color($product->Color);
                $ColorName = $Color;
                break;
            case 'Керамическая плитка':
                $GoodsSubType = 'Отделка';
                $FinishingMaterialsType = 'Керамическая плитка и керамогранит';
                $CeramicPorcelainTilesSubType = 'Керамическая плитка';
                $Brand = $product->Producer_Brand;
                $TileType = avito_tile_type($use_name);
                $SpaceType = avito_bauservice_space_type($product->Field_of_Application);
                $InstallationType = avito_bauservice_for($product->Architectural_surface);
                $Width = avito_bauservice_size($product->Height, 0, 150, $use_name, 'W');
                $Length = avito_bauservice_size($product->Lenght, 1, 400, $use_name, 'L');
                $Thickness = '';
                $Pattern = avito_bauservice_pattern($use_name, $product->DesignValue);
                $Color = avito_bauservice_color($product->Color);
                $ColorName = $Color;
                break;
            case 'Другое':
                $GoodsSubType = 'Другое';
                $FinishingMaterialsType = '';
                $CeramicPorcelainTilesSubType = '';
                $Brand = '';
                $TileType = '';
                $SpaceType = '';
                $InstallationType = '';
                $Width = '';
                $Length = '';
                $Thickness = '';
                $Pattern = '';
                $Color = '';
                $ColorName = '';
                break;
        }

        $FlooringMaterialsSubType = '';
        $ExteriorFinishingDecorativeStoneSubType = '';
        $WallPanelsSlatsDecorativeElementsSubType = '';
        $MixesType = '';
        $Material = '';
        $OutsideUsage = '';
    @endphp

    @php
        $price_rrc = $product->RMPrice;
        $price_old = $product->RMPriceOld;
        $brand = $product->Producer_Brand;
        $price = avito_price($price_rrc, $brand, $discounts, $price_old);

        $show_discount = avito_show_discount($price_rrc, $brand, $discounts, $price_old);
    @endphp

    @php
        if ($CeramicPorcelainTilesSubType == 'Керамогранит' || $CeramicPorcelainTilesSubType == 'Керамическая плитка') {

            $PackagingType = avito_packaging_type($product->MainUnit);
//                $PackagingType = 'Штучно';

            if ($PackagingType == 'Упаковка') {
                $PackageQuantity = '1';
            } else {
                $square_in_pack = $product->Package_Value;
                if ($product->Package_Value == $product->PCS_in_Package) {
                    $square_in_pack = ((float)$Length / 100) * ((float)$Width / 100) * (int)$product->PCS_in_Package;
                }
                $PackageQuantity = avito_package_quantity(round((float)$square_in_pack, 2));
            }

//            if ($PackagingType == 'Упаковка') {
//                $price = round($price * (float)$PackageQuantity, -1);
//            }

//                    if (avito_packaging_type($product->MainUnit) == 'Упаковка') {
//                        $square_one_tile = ((float)$Length / 100) * ((float)$Width / 100);
//                        $price = round($price * $square_one_tile, -1);
//                    }

        } else {
            $PackagingType = '';
            $PackageQuantity = '';
        }
    @endphp

    @php
        $description = '';

        if($add_description_first != '') {
        $description .= '<p>'.nl2br($add_description_first).'</p>';
        }




//        if ($product->Novinka == 1) {
//            $novinka = '&#9889;Новинка&#9889; ';
//        } else {
//            $novinka = '';
//        }

        $novinka = '';

//        if($product->Name != $use_name) {
//            $brand_name = $product->Producer_Brand;
//            if ($brand_name == 'Laparet') {
//                $brand_name = 'Лапарет';
//            } elseif ($brand_name == 'Ceradim') {
//                $brand_name = 'Керадим';
//            }
//        }
        $brand_name = $product->Producer_Brand;

        if (isset($product->originals->Name)) {
            $description .= '<p>'.$novinka.'<strong>' . $brand_name . ' ' . $product->originals->Name . '</strong></p>';
        } else {
            $description .= '<p>'.$novinka.'<strong>' . $brand_name . ' ' . $product->Name . '</strong></p>';
        }


//        $description .= '<p>'.$novinka.'<strong>' . $brand_name . ' ' . $product->Name .  ' ('
//                . $product->Country_of_manufacture . ')</strong></p>';

//        $description .= '<p>'.$novinka.'<strong>' . $brand_name . ' ' . $product->Name . '</strong></p>';

//        if($product->Name != $use_name) {
//            $description .= '<p>' . $product->Producer_Brand . ' ' .$use_name. '</p>';
//        }


        $description .= '<p>&#128165;  Керамогранит в розницу по оптовым ценам — прямые поставки, честная цена  &#128165;</p>';
        $description .= '<p>&#127873;  Акция: при заказе от 100 м² — эпоксидная затирка DEMEX в подарок!</p>';

        $description .= '<p>--------------------</p>';

        $description .= '<p>&#127912; Ассортимент:</br>';
        $description .= 'Поверхности: матовая, глянцевая, лаппатированная.</br>';
        $description .= 'Текстуры: мрамор, бетон, дерево, камень — актуальные коллекции под любой интерьер.</br>';
        $description .= 'Форматы: 60×60, 80×80, 60×120, 20×120 см и другие.</br>';
        $description .= '</p>';

        $description .= '<p>--------------------</p>';

        $description .= '<p>Характеристики объявления:</br>';
        if ($product->Height != 0 && $product->Lenght != 0) {
            $description .= 'Размер: ' . $product->Height .'x' . $product->Lenght . ' см</br>';
        }
        if ($product->Surface != null) {
            $description .= 'Поверхность: '  . $product->Surface .  '</br>';
        }
        if ($product->PCS_in_Package != null && ($product->Package_Value != null && $product->Package_Value != $product->PCS_in_Package)) {
            $description .= 'В упаковке: '  . $product->PCS_in_Package . ' шт ( ' .$product->Package_Value.  ' м²)</br>';
        }
        $description .= '</p>';

        $description .= '<p>--------------------</p>';

        $description .= '<p>&#10071; Отгрузка кратно упаковкам, минимальный заказ — 1 упаковка.</p>';

        $description .= '<p>️️&#10071;&#10071; Почему выгодно работать с нами:</br>';
        $description .= 'Весь ассортимент в наличии на складе — без ожидания поставок.</br>';
        $description .= 'Прямые поставки без посредников — оптовые цены без наценок.</br>';
        $description .= 'Самовывоз со склада (поможем с погрузкой) или доставка до вашего адреса.</br>';
        $description .= 'Индивидуальные условия и скидки от объёма под каждый проект.</br>';
        $description .= '</p>';

        $description .= '<p>Укажите нужную площадь — рассчитаем количество и точную стоимость.</p>';

        $description .= '<p>&#128345; Часы работы шоурума: пн–пт 11:00–20:00, сб–вс — по предварительной заявке.</p>';
        $description .= '<p>&#128233; Напишите в чат Авито слово «ОПТ» — подготовим расчёт в течение дня.</p>';
        $description .= '<p>&#10084;&#65039; Добавьте объявление в Избранное, чтобы не потерять предложение.</p>';




//        if ($product->Height != 0 && $product->Lenght != 0) {
//           $description .= '<li><strong>Размер: </strong>' . $product->Height .'x' . $product->Lenght . ' см</li>';
//        }
//        if ($product->Thickness != null && $product->Thickness != 0) {
//           $description .= '<li><strong>Толщина: </strong>' . $product->Thickness . ' см</li>';
//        }
//        if ($product->Surface != null) {
//           $description .= '<li><strong>Поверхность: </strong>' . $product->Surface . '</li>';
//        }
//        if ($product->DesignValue != null) {
//           $description .= '<li><strong>Рисунок: </strong>' . $product->DesignValue . '</li>';
//        }
//        if ($product->Color != null) {
//           $description .= '<li><strong>Цвет: </strong>' . $product->Color . '</li>';
//        }
//        if ($product->Cover != null) {
//           $description .= '<li><strong>Покрытие: </strong>' . $product->Cover . '</li>';
//        }

//        if ($product->MainUnit != null) {
//           $description .= '<li><strong>Единица измерения товара: </strong>' . $product->MainUnit . '</li>';
//        }
//        if ($product->PCS_in_Package != null) {
//           $description .= '<li><strong>В упаковке: </strong>' . $product->PCS_in_Package . ' шт</li>';
//        }
//        if ($product->Package_Value != null && $product->Package_Value != $product->PCS_in_Package) {
//           $description .= '<li><strong>В упаковке: </strong>' . $product->Package_Value . ' м2</li>';
//        }
//        if ($product->PCS_in_Package != null && ($product->Package_Value != null && $product->Package_Value != $product->PCS_in_Package)) {
//           $description .= '<li><strong>В упаковке: </strong>' . $product->PCS_in_Package . ' шт ( ' .$product->Package_Value. ' м2 )</li>';
//        }

//        if ($product->Producer_Brand != null) {
//           $description .= '<li><strong>Производитель: </strong>' . $product->Producer_Brand .' ('. $product->Country_of_manufacture .') </li>';
//        }
//        if ($product->Country_of_manufacture != null) {
//           $description .= '<li><strong>Страна производства: </strong>' . $product->Country_of_manufacture . '</li>';
//        }

//        $description .= '</ul>';



        if ($add_description != '') {
            $description .= '<p>'.nl2br($add_description).'</p>';
        }

    @endphp


    @php
        $img1 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture);

        if (isset($product->Picture2) && $product->Picture2 != null) {
            $img2 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture2);
        } else {
            $img2 = null;
        }

        if (isset($product->Picture3) && $product->Picture3 != null) {
            $img3 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture3);
        } else {
            $img3 = null;
        }

        if (isset($product->Picture4) && $product->Picture4 != null) {
            $img4 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture4);
        } else {
            $img4 = null;
        }

        if (isset($product->Picture5) && $product->Picture5 != null) {
            $img5 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture5);
        } else {
            $img5 = null;
        }

        if (isset($product->Picture6) && $product->Picture6 != null) {
            $img6 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/products/', $product->Picture6);
        } else {
            $img6 = null;
        }

        if (isset($product->collections[0])) {
            $img_coll_all = $product->collections[0]->Interior_Pic;
            $img_coll_all = explode(', ', $img_coll_all);
            $img_coll = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/collections/', $img_coll_all[0]);
        } else {
            $img_coll = null;
        }

        if (isset($img_coll_all[1])) {
            $img_coll_2 = str_replace('ftp://ftp_drive_d_r:zP3CxVm4O8kg5UWkG5D@cloud.datastrg.ru:21/', config('app.url').'/storage/images/bauservice/collections/', $img_coll_all[1]);
        } else {
            $img_coll_2 = null;
        }

        $img_arr = [];
        if ($img_coll != null) {
            $img_arr[] = $img_coll;
        }
        $img_arr[] = $img1;
        if ($img_coll_2 != null) {
            $img_arr[] = $img_coll_2;
        }
        if ($img2 != null) {
            $img_arr[] = $img2;
        }
        if ($img3 != null) {
            $img_arr[] = $img3;
        }
        if ($img4 != null) {
            $img_arr[] = $img4;
        }
        if ($img5 != null) {
            $img_arr[] = $img5;
        }
        if ($img6 != null) {
            $img_arr[] = $img6;
        }

        $image_urls = avito_images_urls($img_arr, true);

    @endphp

    @php
        $title = $use_name;
        $title = $product->Producer_Brand . ' ' . $title;

        $title = str_replace('Laparet ', 'Лапарет ', $title);
        $title = str_replace('Ceradim ', 'Керадим ', $title);
        $title = str_replace('Керамогранит ', '', $title);
        $title = str_replace(' R11/A Бархат КР', '', $title);
        $title = str_replace(' R11/A Бархат', '', $title);
        $title = str_replace(' R10/A Бархат КР', '', $title);
        $title = str_replace(' R10/A Бархат', '', $title);
        $title = str_replace(' R10/B КР', '', $title);
        $title = str_replace(' R10/A КР', '', $title);
        $title = str_replace(' R10/B', '', $title);
        $title = str_replace(' R10/A', '', $title);
        $title = 'Керамогранит ' . $title;

        if (stripos($title, 'Плитка настенная') !== false) {
            $title = $product->Producer_Brand . ' ' . $use_name;
        }

//        if (mb_strlen($title) > 100) {
//            $title = str_replace('Полированный', 'полир.', $title);
//            $title = str_replace('полированный', 'полир.', $title);
//            $title = str_replace('ректифицированный', 'ректиф.', $title);
//            $title = preg_replace('/\d+-\d+-\d+-\d+/', '', $title);
//            $title = preg_replace('/\d\d\d\d-\d\d\d\d/', '', $title);
//            $title = preg_replace('/SG\d+R/', '', $title);
//            $title = preg_replace('/K\w+P/', '', $title);
//            $title = preg_replace('/MM\d+/', '', $title);
//        }
//
//        $title = preg_replace('/\d+-\d+-\d+-\d+/', '', $title);
//        $title = preg_replace('/\d\d\d\d-\d\d\d\d/', '', $title);
//        if (mb_strlen($title) < 92) {
//            $title = $product->Producer_Brand . ' ' . $title;
//        }

    @endphp



    @php

        $code = $product->Element_Code . '_kultura_granita';
        $video = '';

    @endphp



    @php
        $AdStatus = 'Free';
        $Delivery = 'Выключена';

        $WeightForDelivery = round((float)$product->Package_Weight, 2);
        $LengthForDelivery = round((float)$Length + 1);
        $HeightForDelivery = 5;
        $WidthForDelivery = round((float)$Width + 1);
    @endphp

    @php
        $Surface = avito_surface_leedo($product->Surface);
        $Texture = avito_texture_leedo($product->Surface);
        $EdgeType = '';
        $Shape = '';
        $ResistanceClass = '';
    @endphp

    @php
        $description .= $show_discount;
    @endphp

    @php
        $MultiItem = 'Нет';
        $MultiName = '';
    @endphp

    @php
//        $Promo = 'Manual';
//        $PromoManualOptions = '|6|500';

//        $PromoBidcorrectionsPlacement = '';

        $Promo = '';
        $PromoManualOptions = '';
    @endphp

    @php
        $WholesaleType = 'Нет';
//        $WholesaleType = '';
        $WholesaleMinOrderType = '';
        $WholesaleMinOrderCount = '';
        $WholesalePacking = '';
        $WholesalePackingCount = '';
        $WholesaleMeasureUnit = '';
        $WholesaleDiscountLadderType = '';
        $DiscountLadderList = '';
    @endphp

{{--    @php--}}
{{--        if ($product->Element_Code == 'х9999275882') {--}}
{{--            $WholesaleType = 'Да';--}}
{{--            $WholesaleMinOrderType = 'От суммы';--}}
{{--            $WholesaleMinOrderCount = '1000';--}}
{{--            $WholesalePacking = '';--}}
{{--            $WholesalePackingCount = '';--}}
{{--            $WholesaleMeasureUnit = 'Метр квадратный';--}}
{{--            $WholesaleDiscountLadderType = 'Зависит от суммы';--}}
{{--            $DiscountLadderList = '1000|10<br>5000|15';--}}
{{--        }--}}
{{--    @endphp--}}

{{--    @php--}}
{{--        if ($price_old == 0 || $price_old == $price) {--}}
{{--            $WholesaleType = 'Да';--}}
{{--            $WholesaleMinOrderType = 'От суммы';--}}
{{--            $WholesaleMinOrderCount = '10000';--}}
{{--            $WholesalePacking = 'Упаковка';--}}
{{--            $WholesalePackingCount = '';--}}
{{--            $WholesaleMeasureUnit = 'Метр квадратный';--}}
{{--            $WholesaleDiscountLadderType = 'Зависит от суммы';--}}
{{--            $DiscountLadderList = '10000|10<br>50000|15<br>100000|20';--}}
{{--        }--}}
{{--    @endphp--}}

    @php
        $VideoFileURL = '';

//        if ($product->Element_Code == 'х9999322735') {
//            $VideoFileURL = 'https://service-plitka.ru/storage/media/laparet/calacatta_viola/calacatta_viola_1.mp4';
//        }
    @endphp

{{--    @php--}}
{{--        $TNVED = '6907 21 900 9';--}}
{{--        $OKPD2 = '23.31.10.122';--}}
{{--    @endphp--}}

{{--    @php--}}
{{--        if ($product->Element_Code == 'х9999316107') {--}}
{{--            $WholesaleType = 'Да';--}}
{{--            $WholesaleMinOrderType = 'От количества';--}}
{{--            $WholesaleMinOrderCount = '2';--}}
{{--            $WholesalePacking = '';--}}
{{--            $WholesalePackingCount = '';--}}
{{--            $WholesaleMeasureUnit = 'Метр квадратный';--}}
{{--            $WholesaleDiscountLadderType = 'Зависит от количества';--}}
{{--            $DiscountLadderList = '3|10<br>10|15';--}}
{{--        }--}}
{{--    @endphp--}}

    @php

        $address_list = [
            'Московская область, Пушкино, улица Александра Меня, 3',
            'Москва, Каширское шоссе, 19к1',
            'Московская область, Мытищи, Коммунистическая улица, 25Г7',
            'Московская область, Мытищи, Осташковское шоссе, 4с2',
            'Москва, улица Менжинского, 32',
            'Москва, Щёлковское шоссе, 61',
            'Москва, Дмитровское шоссе, 107к1',
        ];

//        $address_use = $address_list[array_rand($address_list)];

        $adId = $product->Element_Code; // ID объявления из вашего источника

        $address_use = $address_list[crc32($adId) % count($address_list)];

    @endphp

    <tr>
        <td>{{ $code }}</td>                                    {{-- Id --}}
        <td>{{ $AdStatus }}</td>                                {{-- AdStatus --}}
        <td></td>                                               {{-- AvitoId --}}
        <td>{{ $name }}</td>                                    {{-- ManagerName --}}
        <td></td>                                               {{-- Email --}}
        <td>{{ $phone }}</td>                                   {{-- ContactPhone --}}
        <td>{{ $address_use }}</td>                             {{-- Address --}}
        {{--        <td>{{ $address_id }}</td>                              --}}{{-- SellerAddressID --}}
        <td>{{ $title }}</td>                                   {{-- Title --}}
        <td>{{ $description }}</td>                             {{-- Description --}}
        <td>{{ $price }}</td>                                   {{-- Price --}}
        <td>{{ $image_urls }}</td>                              {{-- ImageUrls --}}
        <td>{{ $video }}</td>                                   {{-- VideoURL --}}
        <td>{{ $contact_method }}</td>                          {{-- ContactMethod --}}
        {{--        <td></td>                                               --}}{{-- Addresses --}}
        {{--        <td></td>                                               --}}{{-- DeliveryAddresses --}}
        <td>Ремонт и строительство</td>                         {{-- Category --}}
        <td>{{ $PackagingType }}</td>                           {{-- PackagingType --}}
        <td>{{ $PackageQuantity }}</td>                         {{-- PackageQuantity --}}
        {{--        <td>{{ $Delivery }}</td>                                --}}{{-- Delivery --}}
        <td>{{ $WeightForDelivery }}</td>                       {{-- WeightForDelivery --}}
        <td>{{ $LengthForDelivery }}</td>                       {{-- LengthForDelivery --}}
        <td>{{ $HeightForDelivery }}</td>                       {{-- HeightForDelivery --}}
        <td>{{ $WidthForDelivery }}</td>                        {{-- WidthForDelivery --}}
        <td>Стройматериалы</td>                                 {{-- GoodsType --}}
        <td>Товар от производителя</td>                         {{-- AdType --}}
        <td>Новое</td>                                          {{-- Condition --}}
        <td>В наличии</td>                                      {{-- Availability --}}
        <td>{{ $GoodsSubType }}</td>                            {{-- GoodsSubType --}}
        <td>{{ $FinishingMaterialsType }}</td>                  {{-- FinishingMaterialsType --}}
        <td>{{ $CeramicPorcelainTilesSubType }}</td>            {{-- CeramicPorcelainTilesSubType --}}
        <td>{{ $FlooringMaterialsSubType }}</td>                {{-- FlooringMaterialsSubType --}}
        <td>{{ $Brand }}</td>                                   {{-- Brand --}}
        <td>{{ $TileType }}</td>                                {{-- TileType --}}
        <td>{{ $Width }}</td>                                   {{-- Width --}}
        <td>{{ $Length }}</td>                                  {{-- Length --}}
        <td>{{ $Thickness }}</td>                               {{-- Thickness --}}
        <td>{{ $SpaceType }}</td>                               {{-- SpaceType --}}
        <td>{{ $InstallationType }}</td>                        {{-- InstallationType --}}
        <td>{{ $Color }}</td>                                   {{-- Color --}}
        <td>{{ $Pattern }}</td>                                 {{-- Pattern --}}
        <td>{{ $Surface }}</td>                                 {{-- Surface --}}
        <td>{{ $Texture }}</td>                                 {{-- Texture --}}
        <td>{{ $EdgeType }}</td>                                {{-- EdgeType --}}
        <td>{{ $Shape }}</td>                                   {{-- Shape --}}
        <td>{{ $ResistanceClass }}</td>                         {{-- ResistanceClass --}}
        <td></td>                                               {{-- ProductType --}}
        <td></td>                                               {{-- ProductSubType --}}
        <td>{{ $ColorName }}</td>                               {{-- ColorName --}}
        <td>{{ $TargetAudience }}</td>                          {{-- TargetAudience --}}
        <td>{{ $VideoFileURL }}</td>                            {{-- VideoFileURL --}}
        <td>{{ $Promo }}</td>                                   {{-- Promo --}}
        <td>{{ $PromoManualOptions }}</td>                      {{-- PromoManualOptions --}}
        <td>{{ $WholesaleType }}</td>                           {{-- WholesaleType --}}
        <td>{{ $WholesaleMinOrderType }}</td>                   {{-- WholesaleMinOrderType --}}
        <td>{{ $WholesaleMinOrderCount }}</td>                  {{-- WholesaleMinOrderCount --}}
        <td>{{ $WholesalePacking }}</td>                        {{-- WholesalePacking --}}
        <td>{{ $WholesalePackingCount }}</td>                   {{-- WholesalePackingCount --}}
        <td>{{ $WholesaleMeasureUnit }}</td>                    {{-- WholesaleMeasureUnit --}}
        <td>{{ $WholesaleDiscountLadderType }}</td>             {{-- WholesaleDiscountLadderType --}}
        <td>{{ $DiscountLadderList }}</td>                      {{-- DiscountLadderList --}}
        <td>{{ $MultiItem }}</td>                               {{-- MultiItem --}}
        <td>{{ $MultiName }}</td>                               {{-- MultiName --}}
    </tr>
@endforeach
{{------------------END-BAUSERVICE--------------------}}
