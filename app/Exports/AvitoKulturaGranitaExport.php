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



//        dd($discounts_all);

//        $custom_video_url = 'https://rutube.ru/shorts/fc71bd4ee9531199d7cbce7c4a4accd7/';
        $custom_video_url = '';

        return view('exports.avito.kultura-granita.kultura-granita', [

            'altacera' => $altacera,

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
