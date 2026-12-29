<?php

namespace App\Exports;

use App\Models\Altacera\AltaceraTovarAvailable;
use App\Models\Aqua\AquaCollection;
use App\Models\ArtCentreNew;
use App\Models\Artkera\ArtkeraTovarAvailable;
use App\Models\AquaFloor;
use App\Models\Artcenter;
use App\Models\Azario;
use App\Models\Belleza;
use App\Models\Discount;
use App\Models\GlobalTileNew;
use App\Models\Kerabellezza2;
use App\Models\Keramopro;
use App\Models\Kerranova;
use App\Models\Kevis;
use App\Models\PixmosaicNew;
use App\Models\PrimaveraNew;
use App\Models\Rusplitka\Product as RusplitkaProduct;
use App\Models\Skalla;
use App\Models\Technotile\Product as TechnotileProduct;
use App\Models\LeedoProduct;
use App\Models\NTCeramic\NtCeramicNoImgs;
use App\Models\Product;
use App\Traits\Avito\ExportConstruct;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class AvitoKulturaGranitaExport extends DefaultValueBinder implements FromView, WithCustomValueBinder
{
    use ExportConstruct;

    public function view(): View
    {
        set_time_limit(300);

        $laparets = Product::where([
            ['GroupProduct', '01 Плитка'],
            ['Element_code', '!=', 'х9999282648'],
            ['Name', 'not like', '%ставк%'],
            ['Name', 'not like', '%ступен%'],
            ['Name', 'not like', '%пецэлем%'],
            ['Name', 'not like', '%Панно%'],
            ['balanceCount', '>=', 5],
            ['RMPrice', '>=', 1500],
            ['RMPrice', '!=', ''],
            ['Picture', '!=', ''],
        ])
            ->where(function (Builder $query) {
                $query->where('Producer_Brand', 'Laparet');
                $query->orWhere('Producer_Brand', 'Ceradim');
            })
            ->whereColumn('RMPrice', '>', 'Price')
            ->orWhereIn('Element_Code', ['х9999311038', 'х9999311034', 'х9999311432', 'х9999311036'])
//            ->limit(10)
            ->get()
            ->filter(function (Product $product) {
                $length = (int)$product->Lenght;
                $height = (int)$product->Height;
                return ($length >= 119 && $length <= 121 && $height >= 59 && $height <= 61)         //60x120
                    || ($length >= 59 && $length <= 61 && $height >= 59 && $height <= 61)           //60x60
                    || ($length >= 79 && $length <= 81 && $height >= 79 && $height <= 81)           //80x80
                    || ($length >= 159 && $length <= 161 && $height >= 79 && $height <= 81)         //80x160
                    || ($length >= 119 && $length <= 121 && $height >= 119 && $height <= 121)       //120x120
                    || ($length >= 119 && $length <= 121 && $height >= 19 && $height <= 21)         //20x120
                    || ($length >= 59 && $length <= 61 && $height >= 14 && $height <= 16);          //15x60
            });


//      ====================ARTKERA===================
        $altacera = ArtkeraTovarAvailable::whereHas('price', function($price) {
                $price->where('price', '>=', 1300);  //NEW YEAR!!!!!!!!!!!
            })
            ->where(function (Builder $query) {
                $stock_min = 10;
                $query->where('moscow', '>=', $stock_min);
                $query->orWhere('moscow_way', '>=', $stock_min);
//                $query->orWhere('moscow_reserve', '>=', $stock_min);
//                $query->orWhere('moscow_depot_reserve', '>=', $stock_min);
//                $query->orWhere('moscow_sale', '>=', $stock_min);
            })
            ->where(function (Builder $query) {
                $query->where('height', '>=', 570);
                $query->where('width', '>=', 570);
            })
//            ->whereIn('artikul', ['GFU04RLT07R', 'GP40AMD13L', '60120TLN01P', 'D120256LG', '60120PFC15M'])
            ->where([
                ['title', 'not like', '%анно%'],
                ['artikul', '!=', 'GFU60120SPR08R'],
                ['artikul', '!=', 'GFU60120SPR10R'],
                ['artikul', '!=', 'GFU6060BTP07R'],
                ['artikul', '!=', 'GFU6060SPR20R'],
                ['artikul', '!=', 'GFU6060TTM00R'],
                ['artikul', '!=', 'GFU6060TTM07R'],
                ['artikul', '!=', 'TWA11BTQ007'],

                ['artikul', '!=', 'GFU60120SPR14R'],
                ['artikul', '!=', 'GFU6060APL40L'],
                ['artikul', '!=', 'GFU60120SPR04R'],
                ['artikul', '!=', 'GFU6060SPR70R'],
                ['artikul', '!=', 'GFU6060TTM20R'],
                ['artikul', '!=', 'GFU60120DRV70R'],
                ['artikul', '!=', 'GFU6060DRV70R'],
                ['artikul', '!=', 'GFU60120BTP07R'],
                ['artikul', '!=', 'GFU60120SPR70R'],
                ['artikul', '!=', 'GFU6060SPR04R'],
            ])
//            ->limit(10)
            ->get();

//        dd($altacera);


//      ===================DISCOUNTS==================

//        $discounts = Discount::whereAccount('Напольные решения')->get();
//        $discounts_all = [];
//        foreach ($discounts as $discount) {
//            $discounts_all[$discount->name] = ['discount' => $discount->discount, 'additional' => $discount->additional];
//        }

        $discounts_all['Alma Ceramica'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['AltaCera'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['Artkera'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['Delacora'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['LCM'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['New Trend'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['Laparet'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];

        $discounts_all['Ceradim'] = [
            'discount' => 0,
            'additional' => 'По умолчанию',
        ];



//        dd($discounts_all);

//        $custom_video_url = 'https://rutube.ru/shorts/fc71bd4ee9531199d7cbce7c4a4accd7/';
        $custom_video_url = '';

        return view('exports.avito.kultura-granita.kultura-granita', [

            'altacera' => $altacera,
//            'altacera' => [],
            'laparets' => $laparets,

            'phone' => $this->phone,
            'name' => $this->name,
            'contact_method' => $this->contact_method,
            'address' => $this->address,
            'add_description_first' => $this->add_description_first,
            'add_description' => $this->add_description_last,
            'discounts' => $discounts_all,
            'custom_video' => $custom_video_url,
        ]);
    }
}
