@php
    set_time_limit(300);
@endphp

<table>
    <thead>
    <tr>
        <th>Id</th>
        <th>AdStatus</th>
        <th>AvitoId</th>
        <th>ManagerName</th>
        <th>Email</th>
        <th>ContactPhone</th>
        <th>Address</th>
{{--        <th>SellerAddressID</th>--}}
        <th>Title</th>
        <th>Description</th>
        <th>Price</th>
        <th>ImageUrls</th>
        <th>VideoURL</th>
        <th>ContactMethod</th>
{{--        <th>Addresses</th>--}}
{{--        <th>DeliveryAddresses</th>--}}
        <th>Category</th>
        <th>PackagingType</th>
        <th>PackageQuantity</th>
{{--        <th>Delivery</th>--}}
        <th>WeightForDelivery</th>
        <th>LengthForDelivery</th>
        <th>HeightForDelivery</th>
        <th>WidthForDelivery</th>
        <th>GoodsType</th>
        <th>AdType</th>
        <th>Condition</th>
        <th>Availability</th>
        <th>GoodsSubType</th>
        <th>FinishingMaterialsType</th>
        <th>CeramicPorcelainTilesSubType</th>
        <th>FlooringMaterialsSubType</th>
        <th>Brand</th>
        <th>TileType</th>
        <th>Width</th>
        <th>Length</th>
        <th>Thickness</th>
        <th>SpaceType</th>
        <th>InstallationType</th>
        <th>Color</th>
        <th>Pattern</th>
        <th>Surface</th>
        <th>Texture</th>
        <th>EdgeType</th>
        <th>Shape</th>
        <th>ResistanceClass</th>
        <th>ProductType</th>
        <th>ProductSubType</th>
        <th>ColorName</th>
        <th>TargetAudience</th>
        <th>VideoFileURL</th>
        <th>Promo</th>
        <th>PromoManualOptions</th>
        <th>WholesaleType</th>
        <th>WholesaleMinOrderType</th>
        <th>WholesaleMinOrderCount</th>
        <th>WholesalePacking</th>
        <th>WholesalePackingCount</th>
        <th>WholesaleMeasureUnit</th>
        <th>WholesaleDiscountLadderType</th>
        <th>DiscountLadderList</th>
        <th>MultiItem</th>
        <th>MultiName</th>
    </tr>
    </thead>
    <tbody>

    @php
        $TargetAudience = 'Частные лица';
        $address_id = '';
    @endphp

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
    @endphp

    @include('exports.avito.kultura-granita.artkera') //READY
    @include('exports.avito.kultura-granita.laparets') //READY


    </tbody>
</table>
