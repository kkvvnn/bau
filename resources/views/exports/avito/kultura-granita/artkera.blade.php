{{-----ARTKERA-----}}
@foreach($altacera as $product)

    @php
//        dd($discounts['Altacera']);
    @endphp

    @php
        $product_type = avito_type($product->collection_item);

        $wid_artkera_temp = $product->width/10;
        $len_artkera_temp = $product->height/10;
        if ($wid_artkera_temp > $len_artkera_temp) {
            $wid_artkera = $len_artkera_temp;
            $len_artkera = $wid_artkera_temp;
        } else {
            $wid_artkera = $wid_artkera_temp;
            $len_artkera = $len_artkera_temp;
        }

        switch ($product_type) {
            case 'Керамогранит':
                $GoodsSubType = 'Отделка';
                $FinishingMaterialsType = 'Керамическая плитка и керамогранит';
                $CeramicPorcelainTilesSubType = 'Керамогранит';
                $Brand = $product->category_r->parent;
                if ($Brand == 'Artkera Group') {
                    $Brand = 'AltaCera';
                }
                $TileType = '';
                $SpaceType = '';
                $InstallationType = avito_bauservice_for('На пол | На стену');
                $Width = avito_bauservice_size($wid_artkera, 5, 200, $product->tovar??'', 'W');
                $Length = avito_bauservice_size($len_artkera, 5, 400, $product->tovar??'', 'L');
                $Thickness = avito_artkera_height($product->thickness, 2, 30);
                $Pattern = avito_bauservice_pattern($product->tovar, '');
                $Color = avito_bauservice_color('');
                $ColorName = $Color;
                break;
            case 'Керамическая плитка':
                $GoodsSubType = 'Отделка';
                $FinishingMaterialsType = 'Керамическая плитка и керамогранит';
                $CeramicPorcelainTilesSubType = 'Керамическая плитка';
                $Brand = $product->category_r->parent;
                if ($Brand == 'Artkera Group') {
                    $Brand = 'AltaCera';
                }
                $TileType = avito_tile_type($product->collection_item);
                $SpaceType = avito_bauservice_space_type('default');
                $InstallationType = avito_bauservice_for($product->collection_item??'');
                $Width = avito_bauservice_size($wid_artkera, 0, 150, $product->title??'', 'W');
                $Length = avito_bauservice_size($len_artkera, 1, 400, $product->title??'', 'L');
                $Thickness = '';
                $Pattern = avito_bauservice_pattern($product->tovar, '');
                $Color = avito_bauservice_color('');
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
        $price_rrc = $product->price->price;
        $price_old = intval($product->sale || $product->is_action);


        $price = avito_price($price_rrc, $Brand, $discounts, $price_old);

        $show_discount = avito_show_discount($price_rrc, $Brand, $discounts, $price_old);
    @endphp

    @php
        if ($CeramicPorcelainTilesSubType == 'Керамогранит' || $CeramicPorcelainTilesSubType == 'Керамическая плитка') {

            $PackagingType = avito_packaging_type($product->unit);

//            $is_big_format = false;
//
//            if ($Width >=59 && $Length >= 59) {
//                $PackagingType = 'Штучно';
//                $is_big_format = true;
//            }




            if ($PackagingType == 'Упаковка') {
                $PackageQuantity = '1';
            } else {
                $PackageQuantity = avito_package_quantity(round($product->square_in_pack, 2));
            }

//            if ($product->artikul == '60120MIT15' || $product->artikul == '60120GRY11') {
//                $PackageQuantity = avito_package_quantity(round($product->square_in_pack, 2));
//            }

//            if ($is_big_format && (avito_packaging_type($product->unit) == 'Упаковка')) {
//                    $square_one_tile = ((float)$Length / 100) * ((float)$Width / 100);
//                    $price = round($price * $square_one_tile, -1);
//            }

        } else {
            $PackagingType = '';
            $PackageQuantity = '';
        }
    @endphp

    @php

//                    $title = $product->category_r->parent.' '.$product->collection_item.' '.$product->name_for_site.' '.$product->artikul;
                    $title = str_replace(' Керамогранит', '', $product->title);
                    $title = str_replace('Архив', '', $title);

                    $color_add = [
                        'GFU60120URL04L' => 'светло-бежевый',
                        'GFU60120URL14L' => 'бежевый',
                        'GFU60120URL44L' => 'коричневый',
                        'GFU60120URL77L' => 'серый',
                        'GFU60120URL70L' => 'светло-серый',
                        'GFU60120URL72L' => 'темно-серый',

                        'GFU60120SBR44L' => 'коричневый',
                        'GFU60120SBR77L' => 'черный',
                        'GFU60120SBR04L' => 'бежевый',
                        'GFU60120SBR07L' => 'светло-серый',
                        'GFU60120SBR70L' => 'серый',

                        'GFU60120MUR04R' => 'бежевый',
                        'GFU60120MUR07R' => 'светло-серый',
                        'GFU60120MUR70R' => 'серый',
                        'GFU60120MUR47R' => 'темно-серый',
                    ];

                    $artikul = trim((string)($product->artikul ?? ''));

                    if (isset($color_add[$artikul])) {
                        $_color = $color_add[$artikul];

                        if (mb_strpos($title, $artikul) !== false) {
                            // было: ... 600x1200 GFU60120URL04L
                            // станет: ... 600x1200, светло-бежевый, арт. GFU60120URL04L
                            $title = str_replace($artikul, $_color . ' ' . $artikul, $title);
                        } else {
                            $title .= ', ' . $_color . ' ' . $artikul;
                        }
                    }

        //              ------------------------------------------FOTO-------------------------------------
                    $images = [];
                    if (isset($product->images->images)) {
                        foreach ($product->images->images as $img) {
                            $images[] = Storage::disk('artkera')->url($img);
                        }
                    }

                    $images_collection = [];
                    if (isset($product->images_collection->images)) {
                        foreach ($product->images_collection->images as $img) {
                            $images_collection[] = Storage::disk('artkera')->url($img);
                        }
                    }

                    if (count($images_collection)) {
                        $images = array_merge(array_slice( $images, 0, 1 ),
                            [ $images_collection[0] ],
                            array_slice( $images, 1 )
                        );
                        $images = array_merge($images, $images_collection);
                    }


                    $image_urls = avito_images_urls($images, true);

        $description = '';

        if($add_description_first != '') {
            $description .= '<p>'.nl2br($add_description_first).'</p>';
        }

                    $description .= '<p><strong>' . $product->title . '</strong></p>';
//                    $description .= '<p><strong>Коллекция: </strong>'.$product->category_r->parent.' / '.$product->category. '</p>';



//                    $date = date('d.m.Y');
//                    $description .= '<p>--------------------</p>';
//                    $description .= '<p>&#9989; На утро '.$date.' остаток: </p><ul>';
//
//                    $description .= '<li>Москва: ' . ($product->moscow + $product->moscow_sale + $product->moscow_depot_reserve) . ' ' . $product->unit . '</li>';

//                    if($product->moscow_way) {
//                        $description .= '<li>Москва (в пути): ' . $product->moscow_way . ' ' . $product->unit . '</li>';
//                    }
//
//                    $description .= '<li>Казань: ' . $product->kazan + $product->kazan_sale . ' ' . $product->unit . '</li>';
//                    if($product->kazan_way) {
//                        $description .= '<li>Казань (в пути): ' . $product->kazan_way . ' ' . $product->unit . '</li>';
//                    }
//
//                    $description .= '<li>СПб: ' . $product->spb + $product->spb_sale . ' ' . $product->unit . '</li>';
//                    if($product->spb_way) {
//                        $description .= '<li>СПб (в пути): ' . $product->spb_way . ' ' . $product->unit . '</li>';
//                    }



//                    $description .= '</ul><p><em>(информация приблизительная, точную информацию о наличии спрашивайте у менеджера)</em></p>';

//                    $description .= '<p><strong>Индивидуальная скидка</strong> — укажите объем, рассчитаем цену.</p>';

//                    $description .= '<p>--------------</p>';
//                    $date = date('d.m.Y');

//                        $description .= '<p>&#9989; '.$date.' в Москве '.round($product->moscow + $product->moscow_sale + $product->moscow_depot_reserve).' '.$product->unit.' <em>(уточняйте)</em></p>';

//                    $description .= '<p>--------------------</p>';
//                    $description .= '<p><strong>Отгрузка с нашего склада осуществляется кратно упаковкам. Минимальный заказ - от 10 тысяч рублей.</strong></p>';
//                    $description .= '<p>--------------------</p>';
//
//                    $description .= '<p><em>Цена указана за 1 '.$product->unit.'.</em></p>';
//                    $description .= '<p><em>Цена зависит от количества, формы оплаты, даты доставки (срочности), адреса доставки и подъема. Более детально по вашему заказу можем ответить после получения всех вводных данных.</em></p><ul>';


//                    $description .= '<p>--------------</p>';

//                    if ($is_big_format) {
//                        $description .= '<p><strong>&#9889; Цена в объявлении указана за 1 шт &#9889;</strong></p>';
//                    } else {
//                        $description .= '<p><strong> Цена указана за 1 '.$product->unit.' (есть доп скидки)</strong></p>';
//                    }

//                    $description .= '<p><strong>&#128165; Скидки от объема &#128165;</strong></p>';
//                    $description .= '<p>Сделаем индивидуальную скидку, обращайтесь в чат</p>';
//                    $description .= '<p>Отгружаем кратно упаковкам. Минимальный заказ - от 1 упаковки</p>';
//                    $description .= '<p>Доставка или Самовывоз</p>';
//                    $description .= '<p>Оплата при получении</p>';
//                    $description .= '<p>--------------</p>';

                    $description .= '<p>Пepcонaльная скидкa — пишите объем, рaсcчитаем цену.</p>';
                    $description .= '<p>--------------------</p>';
                    $description .= '<p>&#127912; В асcoртимeнте:</br>Mатoвый, глянцeвый, лaппатировaнный кepaмoгpaнит.</br>Трeндовыe тeкcтуры: пoд мpамoр, бетoн, дeрeво, камeнь.</br>Пoпулярныe фopматы: 60x60, 80x80, 60x120, 20х120, и другиe!</p>';
                    $description .= '<p>--------------------</p>';
                    $description .= '<p>&#128165; Cкидки oт oбъемa &#128165;</p>';
                    $description .= '<p>Пoд кaждый пpoект действуют индивидуальные условия</p>';
                    $description .= '<p>Кратно упаковкам. Минимальный заказ - от 1 упаковки.</p>';
                    $description .= '<p>Не откладывайте на потом — цены на материал растут!</p>';
                    $description .= '<p>--------------------</p>';

                    $description .= '<p>&#128203; ОСНОВНЫЕ ХАРАКТЕРИСТИКИ:</p>';

                    $description .= '<ul>';

                        if($product->width != 0 && $product->height != 0) {
                        $description .= '<li>Размер: ' . $product->height/10 .' * ' . $product->width/10 . ' см</li>';
                        }
//                        if($product->thickness != null) {
//                        $description .= '<li><strong>Толщина: </strong>' . $product->thickness . ' мм</li>';
//                        }
                        if($product->surface_type != null) {
                        $description .= '<li>Поверхность: ' . $product->surface_type . '</li>';
                        }
//                        if($product->Рельеф != null) {
//                        $description .= '<li><strong>Рельеф: </strong>' . $product->Рельеф . '</li>';
//                        }
                        if($product->packing && $product->square_in_pack) {
                        $description .= '<li>В упаковке: ' . $product->packing . ' шт (' .$product->square_in_pack. ' м2)</li>';
                        }
//                        if($product->square_in_pack) {
//                        $description .= '<li><strong>В упаковке: </strong>' . $product->square_in_pack . ' м2</li>';
//                        }
//                        if($product->massa_pack) {
//                        $description .= '<li><strong>Вес упаковки: </strong>' . $product->massa_pack . '</li>';
//                        }
//                        if($product->country != null) {
//                        $description .= '<li><strong>Страна: </strong>' . $product->country . '</li>';
//                        }
//                        if($product->artikul != null) {
//                        $description .= '<li><strong>Артикул: </strong>' . $product->artikul . '</li>';
//                        }

                        $description .= '</ul><br>';


                    $description .= '<p>Всегда в наличии: Вам не нужно ждать поставки неделями. Весь ассортимент, уже лежит на нашем складе.</p>';
                    $description .= '<p>Прямые поставки: Никаких лишних посредников. Вы получаете честную оптовую цену.</p>';
                    $description .= '<p>Есть пункт самовывоза - поможем с погрузкой. Или доставим до адреса.</p>';

                    $description .= '<p>&#128345; Часы работы шоурума: пн-пт 11:00-20:00, сб-вс по заявке</p>';
                    $description .= '<p>&#128073; НАПИШИТЕ СЕЙЧАС В ЧАТ Авито "ОПТ"! Укажите нужную площадь — рассчитаем количество и стоимость</p>';
                    $description .= '<p>&#10084;&#65039; Добавьте это объявление в Избранное, чтобы не потерять выгодное предложение!</p>';
//                    $description .= '<p>Скидки от розничной цены. Доставка по Москве, cамовывоз на западе Москвы.</p>';

//                    $description .= '<p>В наших шоурумах представлены коллекции многих других известных производителей керамогранита, керамической плитки, мозаики и других напольных покрытий (ламинат, паркет, кварцвинил, инженерная доска и др.)</p>';

//                    $description .= '<p><em>Так же в наличии другие бренды: Kerama Marazzi Керама Марацци , Italon Италон , Primavera Примавера , ENNFACE энфэйс , NT CERAMIC НТ КЕРАМИК , Gravita Гравита, Realistik Реалистик и многие другие</em></p>';
//                    $description .= '<br>А ещё у нас можно приобрести кварцвинил, ламинат, инженерную доску, SPC по очень выгодным ценам</em></p>';

//                    $description .= '<p>Можно приехать и вживую посмотреть - выбор огромный (4 шоурума в одном месте)! Керамогранит, керамическая плитка, мозаика, ламинат, кварцвинил, инженерная доска и др.</p>';
//                    $description .= '<p>Работаем с розничными и оптовыми покупателями. Предлагаем сотрудничество дизайнерам и строительным компаниям.</p>';
//                    $description .= '<p>Отправляем через ТК по всей России.</p>';

                    if($add_description != '') {
                    $description .= '<p>'.nl2br($add_description).'</p>';
                    }


                    $keywords = '';
                    $keywords_arr = [];


                    if(stripos($product->collection_item, 'екор') !== false) {
                        $type = 'декор';
                        }
                        elseif(stripos($product->collection_item, 'анно') !== false) {
                        $type = 'панно';
                        }
                        elseif(stripos($product->collection_item, 'ордюр') !== false) {
                        $type = 'бордюр';
                        }
                        elseif(stripos($product->collection_item, 'озаика') !== false) {
                        $type = 'мозаика';
                        }
                        elseif(stripos($product->collection_item, 'литка') !== false) {
                        $type = 'керамическая плитка';
                        }
                        elseif(stripos($product->collection_item, 'ерамогранит') !== false) {
                        $type = 'керамогранит';
                        }
                        else {
                            $type = '';
                    }

                    //-----------SIZE----------
                    $length = $product->height;
                    $height = $product->width;

                    if($product->width != 0 && $product->height != 0) {
                        $keywords_arr[] = $type . ' ' . $length . 'х' . $height;
                        $keywords_arr[] = $type . ' ' . $length . '*' . $height;
                    }
                    //-----------SIZE-END----------

                    //-----------SURFACE----------
                    $surface = $product->surface_type;
                    $surf = '';

                    if ($surface != null) {

                        if ($type == 'мозаика' || $type == 'керамическая плитка') {
                            $surf = $surface;
                        }

                        if ($type == 'керамогранит' || $type == 'декор' || $type == 'бордюр') {
                            $surf = str_replace('ая', 'ый', $surface);
                        }

                        if ($type == 'панно') {
                            $surf = str_replace('ая', 'ое', $surface);
                        }
                    }

                    $keywords_arr[] = $type . ' ' .mb_strtolower($surf);

                    $keywords_arr[] = $product->category_r->parent . ' ' . $type;


                    $owner_code = $product->artikul;

                    if ($owner_code != null) {
                        $keywords_arr[] = $type . ' ' . $owner_code;
                    }

                    $country = $product->country;

                    if ($country != null) {
                        $keywords_arr[] = $type . ' ' . $country;
                    }

                    shuffle($keywords_arr);
                    $keywords = implode(' ', $keywords_arr);

        //---
//                    if ($type != 'декор') {
//                        $description .= '<p>--------------</p>';
//                        $description .= '<p><em>' . $keywords . '</em></p>';
//                    }

                    $description = str_replace('Архив', '', $description);

                    $code = $product->artikul . '_kultura_granita';
                    $video = $custom_video;
    @endphp



    @php
        $AdStatus = 'Free';
        $Delivery = '';

        $WeightForDelivery = round((float)$product->massa_pack, 2);
        $LengthForDelivery = round((float)$Length + 2);
        $HeightForDelivery = 5;
        $WidthForDelivery = round((float)$Width + 2);
    @endphp

    @php
        $Surface = avito_surface_leedo($product->surface_type);
        $Texture = avito_texture_leedo($product->Рельеф);
        $EdgeType = '';
        $Shape = '';
        $ResistanceClass = '';
    @endphp

    @php
        $description .= $show_discount;
    @endphp

    @php
        $VideoFileURL = '';
    @endphp

    @php
        $MultiItem = 'Нет';
        $MultiName = '';
    @endphp

    @php

//        if ($product->square_in_pack) {
//            $meters_in_pack = $product->square_in_pack;
//        } else {
//            $meters_in_pack = '1.44';
//        }

        $WholesaleType = 'Нет';
        $WholesaleMinOrderType = '';
        $WholesaleMinOrderCount = '';
        $WholesalePacking = '';
        $WholesalePackingCount = '';
        $WholesaleMeasureUnit = '';
        $WholesaleDiscountLadderType = '';
        $DiscountLadderList = '';

//        $WholesaleType = 'Да';
//        $WholesaleMinOrderType = 'От количества';
//        $WholesaleMinOrderCount = '2';
//        $WholesalePacking = 'Упаковка';
//        $WholesalePackingCount = '';
//        $WholesaleMeasureUnit = 'Штука';
//        $WholesaleDiscountLadderType = 'Зависит от количества';
//        $DiscountLadderList = '100|10';

//        $WholesaleType = 'Да';
//        $WholesaleMinOrderType = 'От количества';
//        $WholesaleMinOrderCount = '2';
//        $WholesalePacking = 'Упаковка';
//        $WholesalePackingCount = '';
//        $WholesaleMeasureUnit = 'Метр квадратный';
//        $WholesaleDiscountLadderType = 'Зависит от количества';
//        $DiscountLadderList = '100|10';
    @endphp

    @php
        $adId = $product->artikul; // ID объявления из вашего источника

        $address_use = $address_list[crc32($adId) % count($address_list)];
    @endphp

{{--    @php--}}
{{--        $Promo = 'Manual';--}}

{{--        if (str_contains($address_use, 'Москва') !== false) {--}}
{{--            $PromoManualOptions = '|7|500<br>Московская область|7|500';--}}
{{--        } else if (str_contains($address_use, 'Пушкино') !== false) {--}}
{{--            $PromoManualOptions = '|7|500<br>Москва|7|500<br>Московская область|7|500';--}}
{{--        } else {--}}
{{--            $PromoManualOptions = '|7|500<br>Москва|7|500<br>Московская область|7|500';--}}
{{--        }--}}
{{--    @endphp--}}

    @php
        $Promo = 'Manual';
//        $PromoManualOptions = '|7|500<br>|7|500';

        if (str_contains($address_use, 'Москва') !== false) {
            $PromoManualOptions = '|7|500<br>Московская область|7|500';
        } else {
            $PromoManualOptions = '|7|500<br>Москва|7|500';
        }

//        $Promo = '';
//        $PromoManualOptions = '';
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
        <td>{{ 'Керамогранит '.$title }}</td>                   {{-- Title --}}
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
        <td>{!! nl2br($PromoManualOptions) !!}</td>             {{-- PromoManualOptions --}}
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
{{-----ARTKERA-END----}}
