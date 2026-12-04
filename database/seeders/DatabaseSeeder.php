<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'Kriwil pedas', 'kriwil-pedas', 'snack', 83000,
                'Per ball Rp83.000. Tersedia juga kemasan eceran 150 gram Rp10.000.',
                '1 ball', 22, '/storage/products/v80yl5mrSyAuJ9m9YtcwxcgpUghzg7G6mE6pWlis.jpg', true, true,
            ],
            [
                'Kacang Thailand', 'kacang-thailand', 'snack', 171000,
                'Per ball Rp171.000. Tersedia eceran 250 gram Rp20.000 dan 500 gram Rp37.000.',
                '1 ball', 18, '/storage/products/u5yDGEJlXMHotJ1BOkuIejIkxGmzFVdinl1Hk9WP.jpg', true, true,
            ],
            [
                'Soes Micky', 'soes-micky', 'snack', 127000,
                'Kudapan soes favorit dengan tekstur renyah dan rasa yang ringan.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=900&q=85', false, true,
            ],
            [
                'Poken stik', 'poken-stik', 'snack', 97000,
                'Per ball Rp97.000. Tersedia eceran 150 gram Rp10.000.',
                '1 ball', 18, '/storage/products/MNtnLxWbyEOM4x9nXee99CeC5o2ePYmLrInPl7OD.jpg', true, true,
            ],
            [
                'Pilus sarinah', 'pilus-sarinah', 'snack', 48000,
                'Pilus renyah dengan rasa gurih yang pas untuk camilan harian.',
                '1 ball', 28, 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85', false, true,
            ],
            [
                'Telur gabus', 'telur-gabus', 'snack', 53000,
                'Per ball Rp53.000.',
                '1 ball', 24, '/storage/products/FLyaGkOHUaflCovYrTMGtTSJbpPKs0Zx2NtgZE9C.jpg', true, false,
            ],
            [
                'Lewo ori/pedas', 'lewo-oripedas', 'snack', 70000,
                'Per ball Rp70.000. Tersedia eceran 250 gram Rp15.000.',
                '1 ball', 20, '/storage/products/XBAvpSt3aIuPhcZmgoKqE97OX43zk5rIpVOlbfte.jpg', true, false,
            ],
            [
                'Basreng', 'basreng', 'snack', 74000,
                'Bakso goreng renyah berbumbu untuk pecinta camilan gurih.',
                '1 ball', 22, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Seblak campur', 'seblak-campur', 'snack', 92000,
                'Per ball Rp92.000. Tersedia eceran 250 gram Rp18.000.',
                '1 ball', 18, '/storage/products/ezw0tI6d8DgZp6lrcy59e44Gy2htfDVCmRlgHF7r.jpg', true, false,
            ],
            [
                'Makaroni bantet pedas daun jeruk/jagung manis', 'makaroni-bantet-pedas-daun-jerukjagung-manis', 'snack', 67000,
                'Per ball Rp67.000. Tersedia eceran pilihan rasa.',
                '1 ball', 20, '/storage/products/1GvOvaRvGEAN6Zed2pQFESoofSE6DcQlaAForDYL.jpg', true, false,
            ],
            [
                'Keripik pisang', 'keripik-pisang', 'snack', 72000,
                'Per ball Rp72.000. Tersedia juga kemasan eceran 250 gram Rp18.000.',
                '1 ball', 22, '/storage/products/5n2zLuHF2Mmg28rS0BfKH0eSmKtvvt0SMptZsOI0.jpg', true, true,
            ],
            [
                'Tahu baso', 'tahu-baso', 'frozen', 25000,
                'Tahu baso siap olah untuk camilan atau lauk praktis di rumah.',
                'per pack', 30, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Sosis Dehotel', 'sosis-dehotel', 'frozen', 33000,
                'Sosis pilihan yang praktis disajikan untuk berbagai menu.',
                'per pack', 26, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Nugget Champ richeese', 'nugget-champ-richeese', 'frozen', 38000,
                'Nugget ayam dengan balutan rasa keju yang disukai keluarga.',
                '400–500 gr', 24, 'https://images.unsplash.com/photo-1625220194771-7ebdea0b70b9?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Kentang', 'kentang', 'frozen', 38000,
                'Kentang beku praktis, siap digoreng untuk camilan favorit.',
                '1 kg', 28, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Mini pao', 'mini-pao', 'frozen', 20000,
                'Pao mungil yang lembut dan mudah disajikan kapan saja.',
                'per pack', 24, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Dori filet', 'dori-filet', 'frozen', 50000,
                'Filet dori beku yang praktis untuk aneka masakan rumahan.',
                '1 kg', 18, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Siomay ayam', 'siomay-ayam', 'frozen', 36000,
                'Siomay ayam lezat, praktis disajikan untuk keluarga.',
                '1 pack isi 10 pcs', 24, 'https://images.unsplash.com/photo-1625220194771-7ebdea0b70b9?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Siomay ayam jamur', 'siomay-ayam-jamur', 'frozen', 36000,
                'Paduan ayam dan jamur dalam siomay lembut penuh rasa.',
                'per pack', 20, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Siomay mercon', 'siomay-mercon', 'frozen', 36000,
                'Siomay dengan isian pedas untuk penikmat rasa berani.',
                'per pack', 18, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Siomay moza', 'siomay-moza', 'frozen', 36000,
                'Siomay dengan sentuhan keju mozzarella yang gurih.',
                'per pack', 20, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Siomay nori', 'siomay-nori', 'frozen', 38000,
                'Siomay ayam dibalut nori, nikmat untuk camilan atau lauk.',
                'per pack', 18, 'https://images.unsplash.com/photo-1625220194771-7ebdea0b70b9?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Lumpia kulit tahu', 'lumpia-kulit-tahu', 'frozen', 38000,
                'Lumpia kulit tahu gurih yang praktis digoreng saat dibutuhkan.',
                'per pack', 20, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Ekado', 'ekado', 'frozen', 38000,
                'Ekado gurih untuk melengkapi menu dan camilan keluarga.',
                'per pack', 18, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Kwotie', 'kwotie', 'frozen', 36000,
                'Kwotie praktis dengan rasa gurih untuk camilan hangat.',
                'per pack', 18, 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Soes Coklat', 'soes-coklat', 'snack', 142000,
                'Per ball Rp142.000. Tersedia eceran 250 gram Rp18.000.',
                '1 ball', 20, '/storage/products/C2oX9rc3h62V0pVAyoMUmmD9mSGwSxOVphtfNlcO.jpg', true, true,
            ],
            [
                'Pilus', 'pilus', 'snack', 56000,
                'Per ball Rp56.000. Tersedia eceran 150 gram Rp10.000.',
                '1 ball', 28, '/storage/products/Mr03zuvT8o2PrzOlrHvaFNnaza2f4dJ7128LtUt1.jpg', true, true,
            ],
            [
                'Basreng ori/pedas', 'basreng-oripedas', 'snack', 84000,
                'Per ball Rp84.000. Tersedia eceran 250 gram Rp18.000 dan 1 kg Rp80.000.',
                '1 ball', 22, '/storage/products/L27l13qss1zjql3wGDNquAerPGxk8BxX409on7HW.jpg', true, false,
            ],
            [
                'Bungek ori/pedas', 'bungek-oripedas', 'snack', 85000,
                'Per ball Rp85.000. Bungek pilihan rasa ori atau pedas.',
                '1 ball', 20, '/storage/products/MxInGHi5NjWbd75rKtjdPpJbintQ4Ldy4SC5pE1F.jpg', true, false,
            ],
            [
                'Tempe Sagu', 'tempe-sagu', 'snack', 110000,
                'Per ball Rp110.000. Tersedia eceran 200 gram Rp15.000.',
                '1 ball', 24, '/storage/products/n7zSf73683EITQ8it0evOcV6C5v4wZbH0Pu5A6rH.jpg', true, false,
            ],
            [
                'Keripik Singkong', 'keripik-singkong', 'snack', 120000,
                'Per ball Rp120.000. Tersedia eceran 200 gram Rp15.000.',
                '1 ball', 18, '/storage/products/P90l0kZOFBRPMiq6xtjBsQfcJy7F3p3WvId6a9Ot.jpg', true, false,
            ],
            [
                'Sale Lidah', 'sale-lidah', 'snack', 180000,
                'Per ball Rp180.000. Tersedia eceran 200 gram Rp15.000.',
                '1 ball', 20, '/storage/products/dmxtw2cOEyZRvWni0SISEmfa5R4kXANZLm40Ch7Q.jpg', true, false,
            ],
            [
                'Pisang aroma', 'pisang-aroma', 'snack', 50000,
                'Camilan pisang aroma renyah. Harga dapat diperbarui oleh admin.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Makaroni rujak', 'makaroni-rujak', 'snack', 50000,
                'Makaroni rasa rujak dengan sensasi gurih dan pedas.',
                '1 ball', 20, '/storage/products/zZMXZNv4GRRSxymzYKEVUBHrNa5J3inbiRTyw91w.jpg', true, false,
            ],
            [
                'Stik Kentang', 'stik-kentang', 'snack', 50000,
                'Stik kentang renyah untuk camilan harian.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Stik Keju Edam', 'stik-keju-edam', 'snack', 50000,
                'Stik gurih dengan rasa keju edam.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Kacang Mix', 'kacang-mix', 'snack', 50000,
                'Campuran kacang gurih untuk camilan dan stok usaha.',
                '1 ball', 11, '/storage/products/BDNtmAuMWNLqkofCQSVIqFRyThmucxBLno0vzew3.jpg', true, false,
            ],
            [
                'Kacang Koro', 'kacang-koro', 'snack', 50000,
                'Kacang koro renyah dan gurih.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85', false, false,
            ],
            [
                'Kacang polong', 'kacang-polong', 'snack', 50000,
                'Kacang polong renyah dan gurih.',
                '1 ball', 20, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=85', false, false,
            ],
        ];

        $catalogSlugs = [];

        foreach ($products as [$name, $slug, $category, $price, $description, $unit, $stock, $imageUrl, $isActive, $isFeatured]) {
            $catalogSlugs[] = $slug;

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => $category,
                    'price' => $price,
                    'description' => $description,
                    'unit' => $unit,
                    'stock' => $stock,
                    'image_url' => $imageUrl,
                    'is_active' => $isActive,
                    'is_featured' => $isFeatured,
                ],
            );
        }

        Product::query()
            ->whereNotIn('slug', $catalogSlugs)
            ->update(['is_active' => false]);
    }
}
