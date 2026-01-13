<?php

namespace Modules\Locations\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('districts')->insert([
            [
              "id"=> 1,
              "province_id"=> 1,
              "district_name"=> "Bhojpur",
              "headquarter"=> "Bhojpur"
            ],
            [
              "id"=> 2,
              "province_id"=> 1,
              "district_name"=> "Dhankuta",
              "headquarter"=> "Dhankuta"
            ],
            [
              "id"=> 3,
              "province_id"=> 1,
              "district_name"=> "Ilam",
              "headquarter"=> "Ilam"
            ],
            [
              "id"=> 4,
              "province_id"=> 1,
              "district_name"=> "Jhapa",
              "headquarter"=> "Bhadrapur"
            ],
            [
              "id"=> 5,
              "province_id"=> 1,
              "district_name"=> "Khotang",
              "headquarter"=> "Diktel"
            ],
            [
              "id"=> 6,
              "province_id"=> 1,
              "district_name"=> "Morang",
              "headquarter"=> "Biratnagar"
            ],
            [
              "id"=> 7,
              "province_id"=> 1,
              "district_name"=> "Okhaldhunga",
              "headquarter"=> "Siddhicharan"
            ],
            [
              "id"=> 8,
              "province_id"=> 1,
              "district_name"=> "Pachthar",
              "headquarter"=> "Phidim"
            ],
            [
              "id"=> 9,
              "province_id"=> 1,
              "district_name"=> "Sankhuwasabha",
              "headquarter"=> "Khandbari"
            ],
            [
              "id"=> 10,
              "province_id"=> 1,
              "district_name"=> "Solukhumbu",
              "headquarter"=> "Salleri"
            ],
            [
              "id"=> 11,
              "province_id"=> 1,
              "district_name"=> "Sunsari",
              "headquarter"=> "Inaruwa"
            ],
            [
              "id"=> 12,
              "province_id"=> 1,
              "district_name"=> "Taplejung",
              "headquarter"=> "Taplejung"
            ],
            [
              "id"=> 13,
              "province_id"=> 1,
              "district_name"=> "Terhathum",
              "headquarter"=> "Myanglung"
            ],
            [
              "id"=> 14,
              "province_id"=> 1,
              "district_name"=> "Udayapur",
              "headquarter"=> "Gaighat"
            ],
            [
              "id"=> 15,
              "province_id"=> 2,
              "district_name"=> "Parsa",
              "headquarter"=> "Birgunj"
            ],
            [
              "id"=> 16,
              "province_id"=> 2,
              "district_name"=> "Bara",
              "headquarter"=> "Kalaiya"
            ],
            [
              "id"=> 17,
              "province_id"=> 2,
              "district_name"=> "Rautahat",
              "headquarter"=> "Gaur"
            ],
            [
              "id"=> 18,
              "province_id"=> 2,
              "district_name"=> "Sarlahi",
              "headquarter"=> "Malangawa"
            ],
            [
              "id"=> 19,
              "province_id"=> 2,
              "district_name"=> "Siraha",
              "headquarter"=> "Siraha"
            ],
            [
              "id"=> 20,
              "province_id"=> 2,
              "district_name"=> "Dhanusha",
              "headquarter"=> "Janakpur"
            ],
            [
              "id"=> 21,
              "province_id"=> 2,
              "district_name"=> "Saptari",
              "headquarter"=> "Rajbiraj"
            ],
            [
              "id"=> 22,
              "province_id"=> 2,
              "district_name"=> "Mahottari",
              "headquarter"=> "Jaleshwar"
            ],
            [
              "id"=> 23,
              "province_id"=> 3,
              "district_name"=> "Bhaktapur",
              "headquarter"=> "Bhaktapur"
            ],
            [
              "id"=> 24,
              "province_id"=> 3,
              "district_name"=> "Chitwan",
              "headquarter"=> "Bharatpur"
            ],
            [
              "id"=> 25,
              "province_id"=> 3,
              "district_name"=> "Dhading",
              "headquarter"=> "Nilkantha"
            ],
            [
              "id"=> 26,
              "province_id"=> 3,
              "district_name"=> "Dolakha",
              "headquarter"=> "Bhimeshwar"
            ],
            [
              "id"=> 27,
              "province_id"=> 3,
              "district_name"=> "Kathmandu",
              "headquarter"=> "Kathmandu"
            ],
            [
              "id"=> 28,
              "province_id"=> 3,
              "district_name"=> "Kavrepalanchok",
              "headquarter"=> "Dhulikhel"
            ],
            [
              "id"=> 29,
              "province_id"=> 3,
              "district_name"=> "Lalitpur",
              "headquarter"=> "Lalitpur"
            ],
            [
              "id"=> 30,
              "province_id"=> 3,
              "district_name"=> "Makwanpur",
              "headquarter"=> "Hetauda"
            ],
            [
              "id"=> 31,
              "province_id"=> 3,
              "district_name"=> "Nuwakot",
              "headquarter"=> "Bidur"
            ],
            [
              "id"=> 32,
              "province_id"=> 3,
              "district_name"=> "Ramechap",
              "headquarter"=> "Manthali"
            ],
            [
              "id"=> 33,
              "province_id"=> 3,
              "district_name"=> "Rasuwa",
              "headquarter"=> "Dhunche"
            ],
            [
              "id"=> 34,
              "province_id"=> 3,
              "district_name"=> "Sindhuli",
              "headquarter"=> "Kamalamai"
            ],
            [
              "id"=> 35,
              "province_id"=> 3,
              "district_name"=> "Sindhupalchok",
              "headquarter"=> "Chautara"
            ],
            [
              "id"=> 36,
              "province_id"=> 4,
              "district_name"=> "Baglung",
              "headquarter"=> "Baglung"
            ],
            [
              "id"=> 37,
              "province_id"=> 4,
              "district_name"=> "Gorkha",
              "headquarter"=> "Gorkha"
            ],
            [
              "id"=> 38,
              "province_id"=> 4,
              "district_name"=> "Kaski",
              "headquarter"=> "Pokhara"
            ],
            [
              "id"=> 39,
              "province_id"=> 4,
              "district_name"=> "Lamjung",
              "headquarter"=> "Besisahar"
            ],
            [
              "id"=> 40,
              "province_id"=> 4,
              "district_name"=> "Manang",
              "headquarter"=> "Chame"
            ],
            [
              "id"=> 41,
              "province_id"=> 4,
              "district_name"=> "Mustang",
              "headquarter"=> "Jomsom"
            ],
            [
              "id"=> 42,
              "province_id"=> 4,
              "district_name"=> "Myagdi",
              "headquarter"=> "Beni"
            ],
            [
              "id"=> 43,
              "province_id"=> 4,
              "district_name"=> "Nawalpur",
              "headquarter"=> "Kawasoti"
            ],
            [
              "id"=> 44,
              "province_id"=> 4,
              "district_name"=> "Parwat",
              "headquarter"=> "Kusma"
            ],
            [
              "id"=> 45,
              "province_id"=> 4,
              "district_name"=> "Syangja",
              "headquarter"=> "Putalibazar"
            ],
            [
              "id"=> 46,
              "province_id"=> 4,
              "district_name"=> "Tanahun",
              "headquarter"=> "Damauli"
            ],
            [
              "id"=> 47,
              "province_id"=> 5,
              "district_name"=> "Kapilvastu",
              "headquarter"=> "Taulihawa"
            ],
            [
              "id"=> 48,
              "province_id"=> 5,
              "district_name"=> "Parasi",
              "headquarter"=> "Ramgram"
            ],
            [
              "id"=> 49,
              "province_id"=> 5,
              "district_name"=> "Rupandehi",
              "headquarter"=> "Siddharthanagar"
            ],
            [
              "id"=> 50,
              "province_id"=> 5,
              "district_name"=> "Arghakhanchi",
              "headquarter"=> "Sandhikharka"
            ],
            [
              "id"=> 51,
              "province_id"=> 5,
              "district_name"=> "Gulmi",
              "headquarter"=> "Tamghas"
            ],
            [
              "id"=> 52,
              "province_id"=> 5,
              "district_name"=> "Palpa",
              "headquarter"=> "Tansen"
            ],
            [
              "id"=> 53,
              "province_id"=> 5,
              "district_name"=> "Dang",
              "headquarter"=> "Ghorahi"
            ],
            [
              "id"=> 54,
              "province_id"=> 5,
              "district_name"=> "Pyuthan",
              "headquarter"=> "Pyuthan"
            ],
            [
              "id"=> 55,
              "province_id"=> 5,
              "district_name"=> "Rolpa",
              "headquarter"=> "Liwang"
            ],
            [
              "id"=> 56,
              "province_id"=> 5,
              "district_name"=> "Eastern Rukum",
              "headquarter"=> "Rukumkot"
            ],
            [
              "id"=> 57,
              "province_id"=> 5,
              "district_name"=> "Banke",
              "headquarter"=> "Nepalganj"
            ],
            [
              "id"=> 58,
              "province_id"=> 5,
              "district_name"=> "Bardiya",
              "headquarter"=> "Gulariya"
            ],
            [
              "id"=> 59,
              "province_id"=> 6,
              "district_name"=> "Western Rukum",
              "headquarter"=> "Musikot"
            ],
            [
              "id"=> 60,
              "province_id"=> 6,
              "district_name"=> "Salyan",
              "headquarter"=> "Salyan"
            ],
            [
              "id"=> 61,
              "province_id"=> 6,
              "district_name"=> "Dolpa",
              "headquarter"=> "Dunai"
            ],
            [
              "id"=> 62,
              "province_id"=> 6,
              "district_name"=> "Humla",
              "headquarter"=> "Simikot"
            ],
            [
              "id"=> 63,
              "province_id"=> 6,
              "district_name"=> "Jumla",
              "headquarter"=> "Chandannath"
            ],
            [
              "id"=> 64,
              "province_id"=> 6,
              "district_name"=> "Kalikot",
              "headquarter"=> "Manma"
            ],
            [
              "id"=> 65,
              "province_id"=> 6,
              "district_name"=> "Mugu",
              "headquarter"=> "Gamgadhi"
            ],
            [
              "id"=> 66,
              "province_id"=> 6,
              "district_name"=> "Surkhet",
              "headquarter"=> "Birendranagar"
            ],
            [
              "id"=> 67,
              "province_id"=> 6,
              "district_name"=> "Dailekh",
              "headquarter"=> "Dailekh"
            ],
            [
              "id"=> 68,
              "province_id"=> 6,
              "district_name"=> "Jajarkot",
              "headquarter"=> "Khalanga"
            ],
            [
              "id"=> 69,
              "province_id"=> 7,
              "district_name"=> "Darchula",
              "headquarter"=> "Darchula"
            ],
            [
              "id"=> 70,
              "province_id"=> 7,
              "district_name"=> "Bajhang",
              "headquarter"=> "Jayaprithvi"
            ],
            [
              "id"=> 71,
              "province_id"=> 7,
              "district_name"=> "Bajura",
              "headquarter"=> "Badimalika"
            ],
            [
              "id"=> 72,
              "province_id"=> 7,
              "district_name"=> "Baitadi",
              "headquarter"=> "Dasharathchand"
            ],
            [
              "id"=> 73,
              "province_id"=> 7,
              "district_name"=> "Doti",
              "headquarter"=> "Dipayal Silgadhi"
            ],
            [
              "id"=> 74,
              "province_id"=> 7,
              "district_name"=> "Acham",
              "headquarter"=> "Mangalsen"
            ],
            [
              "id"=> 75,
              "province_id"=> 7,
              "district_name"=> "Dadeldhura",
              "headquarter"=> "Amargadhi"
            ],
            [
              "id"=> 76,
              "province_id"=> 7,
              "district_name"=> "Kanchanpur",
              "headquarter"=> "Bheemdatta"
            ],
            [
              "id"=> 77,
              "province_id"=> 7,
              "district_name"=> "Kailali",
              "headquarter"=> "Dhangadhi"
            ]
          ]);
    }
}
