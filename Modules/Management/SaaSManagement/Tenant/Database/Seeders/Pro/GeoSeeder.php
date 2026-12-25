<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro;

use Illuminate\Database\Seeder;
use Modules\Management\ConfigurationManagement\District\Database\Models\Model as District;
use Modules\Management\ConfigurationManagement\Division\Database\Models\Model as Division;
use Modules\Management\ConfigurationManagement\Upazila\Database\Models\Model as Station;

/**
 * Bangladesh divisions and districts, plus the main stations (thanas) of Dhaka and Chattogram, for a Professional shop.
 * Checkout asks Division > District > Station, and delivery areas are set per place. The owner adds the rest of
 * their stations under Configuration > Station (or imports them). Safe to run again: it only adds what is missing.
 *
 *   php artisan db:seed --class="Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro\GeoSeeder"
 */
class GeoSeeder extends Seeder
{
    /** Decides whether a shop that changes package still needs this (PackageContent::fillEmpty) */
    static $model = Division::class;

    /** division => [bn, [district => bn, …]] */
    public const DATA = [
        'Dhaka' => ['ঢাকা', ['Dhaka' => 'ঢাকা', 'Faridpur' => 'ফরিদপুর', 'Gazipur' => 'গাজীপুর', 'Gopalganj' => 'গোপালগঞ্জ', 'Kishoreganj' => 'কিশোরগঞ্জ', 'Madaripur' => 'মাদারীপুর', 'Manikganj' => 'মানিকগঞ্জ', 'Munshiganj' => 'মুন্সিগঞ্জ', 'Narayanganj' => 'নারায়ণগঞ্জ', 'Narsingdi' => 'নরসিংদী', 'Rajbari' => 'রাজবাড়ী', 'Shariatpur' => 'শরীয়তপুর', 'Tangail' => 'টাঙ্গাইল']],
        'Chattogram' => ['চট্টগ্রাম', ['Bandarban' => 'বান্দরবান', 'Brahmanbaria' => 'ব্রাহ্মণবাড়িয়া', 'Chandpur' => 'চাঁদপুর', 'Chattogram' => 'চট্টগ্রাম', 'Cumilla' => 'কুমিল্লা', "Cox's Bazar" => 'কক্সবাজার', 'Feni' => 'ফেনী', 'Khagrachhari' => 'খাগড়াছড়ি', 'Lakshmipur' => 'লক্ষ্মীপুর', 'Noakhali' => 'নোয়াখালী', 'Rangamati' => 'রাঙ্গামাটি']],
        'Rajshahi' => ['রাজশাহী', ['Bogura' => 'বগুড়া', 'Joypurhat' => 'জয়পুরহাট', 'Naogaon' => 'নওগাঁ', 'Natore' => 'নাটোর', 'Chapainawabganj' => 'চাঁপাইনবাবগঞ্জ', 'Pabna' => 'পাবনা', 'Rajshahi' => 'রাজশাহী', 'Sirajganj' => 'সিরাজগঞ্জ']],
        'Khulna' => ['খুলনা', ['Bagerhat' => 'বাগেরহাট', 'Chuadanga' => 'চুয়াডাঙ্গা', 'Jashore' => 'যশোর', 'Jhenaidah' => 'ঝিনাইদহ', 'Khulna' => 'খুলনা', 'Kushtia' => 'কুষ্টিয়া', 'Magura' => 'মাগুরা', 'Meherpur' => 'মেহেরপুর', 'Narail' => 'নড়াইল', 'Satkhira' => 'সাতক্ষীরা']],
        'Barishal' => ['বরিশাল', ['Barguna' => 'বরগুনা', 'Barishal' => 'বরিশাল', 'Bhola' => 'ভোলা', 'Jhalokati' => 'ঝালকাঠি', 'Patuakhali' => 'পটুয়াখালী', 'Pirojpur' => 'পিরোজপুর']],
        'Sylhet' => ['সিলেট', ['Habiganj' => 'হবিগঞ্জ', 'Moulvibazar' => 'মৌলভীবাজার', 'Sunamganj' => 'সুনামগঞ্জ', 'Sylhet' => 'সিলেট']],
        'Rangpur' => ['রংপুর', ['Dinajpur' => 'দিনাজপুর', 'Gaibandha' => 'গাইবান্ধা', 'Kurigram' => 'কুড়িগ্রাম', 'Lalmonirhat' => 'লালমনিরহাট', 'Nilphamari' => 'নীলফামারী', 'Panchagarh' => 'পঞ্চগড়', 'Rangpur' => 'রংপুর', 'Thakurgaon' => 'ঠাকুরগাঁও']],
        'Mymensingh' => ['ময়মনসিংহ', ['Jamalpur' => 'জামালপুর', 'Mymensingh' => 'ময়মনসিংহ', 'Netrokona' => 'নেত্রকোণা', 'Sherpur' => 'শেরপুর']],
    ];

    /** district => [station => bn, …] (a starter list, the owner adds more) */
    public const STATIONS = [
        'Dhaka' => ['Dhanmondi' => 'ধানমন্ডি', 'Gulshan' => 'গুলশান', 'Banani' => 'বনানী', 'Uttara' => 'উত্তরা', 'Mirpur' => 'মিরপুর', 'Mohammadpur' => 'মোহাম্মদপুর', 'Motijheel' => 'মতিঝিল', 'Badda' => 'বাড্ডা', 'Rampura' => 'রামপুরা', 'Tejgaon' => 'তেজগাঁও', 'Khilgaon' => 'খিলগাঁও', 'Jatrabari' => 'যাত্রাবাড়ী', 'Demra' => 'ডেমরা', 'Lalbagh' => 'লালবাগ', 'Kotwali' => 'কোতোয়ালী', 'Sutrapur' => 'সূত্রাপুর', 'Pallabi' => 'পল্লবী', 'Kafrul' => 'কাফরুল', 'Cantonment' => 'ক্যান্টনমেন্ট', 'Khilkhet' => 'খিলক্ষেত', 'Savar' => 'সাভার', 'Keraniganj' => 'কেরানীগঞ্জ', 'Dhamrai' => 'ধামরাই', 'Dohar' => 'দোহার', 'Nawabganj' => 'নবাবগঞ্জ'],
        'Gazipur' => ['Gazipur Sadar' => 'গাজীপুর সদর', 'Tongi' => 'টঙ্গী', 'Kaliakair' => 'কালিয়াকৈর', 'Kapasia' => 'কাপাসিয়া', 'Sreepur' => 'শ্রীপুর', 'Kaliganj' => 'কালীগঞ্জ'],
        'Narayanganj' => ['Narayanganj Sadar' => 'নারায়ণগঞ্জ সদর', 'Fatullah' => 'ফতুল্লা', 'Siddhirganj' => 'সিদ্ধিরগঞ্জ', 'Bandar' => 'বন্দর', 'Rupganj' => 'রূপগঞ্জ', 'Sonargaon' => 'সোনারগাঁও', 'Araihazar' => 'আড়াইহাজার'],
        'Chattogram' => ['Kotwali' => 'কোতোয়ালী', 'Pahartali' => 'পাহাড়তলী', 'Panchlaish' => 'পাঁচলাইশ', 'Khulshi' => 'খুলশী', 'Halishahar' => 'হালিশহর', 'Bakalia' => 'বাকলিয়া', 'Double Mooring' => 'ডবলমুরিং', 'Chandgaon' => 'চান্দগাঁও', 'Patenga' => 'পতেঙ্গা', 'Bayazid' => 'বায়েজিদ', 'Sitakunda' => 'সীতাকুণ্ড', 'Hathazari' => 'হাটহাজারী'],
        'Sylhet' => ['Kotwali' => 'কোতোয়ালী', 'Jalalabad' => 'জালালাবাদ', 'Moglabazar' => 'মোগলাবাজার', 'South Surma' => 'দক্ষিণ সুরমা'],
        'Rajshahi' => ['Boalia' => 'বোয়ালিয়া', 'Rajpara' => 'রাজপাড়া', 'Motihar' => 'মতিহার', 'Shah Makhdum' => 'শাহ মখদুম'],
        'Khulna' => ['Khulna Sadar' => 'খুলনা সদর', 'Sonadanga' => 'সোনাডাঙ্গা', 'Khalishpur' => 'খালিশপুর', 'Daulatpur' => 'দৌলতপুর'],
        'Barishal' => ['Kotwali' => 'কোতোয়ালী', 'Bakerganj' => 'বাকেরগঞ্জ'],
        'Rangpur' => ['Kotwali' => 'কোতোয়ালী', 'Mahiganj' => 'মাহীগঞ্জ'],
        'Mymensingh' => ['Kotwali' => 'কোতোয়ালী', 'Muktagacha' => 'মুক্তাগাছা'],
    ];

    /** The public demo shop only: hide places that are not in the lists above (random rows from the generic demo seeder) */
    public bool $tidy = false;

    public function run(): void
    {
        foreach (self::DATA as $divisionName => [$divisionBn, $districts]) {
            $division = Division::query()->firstOrCreate(['name' => $divisionName], ['bn_name' => $divisionBn]);

            foreach ($districts as $districtName => $districtBn) {
                $district = District::query()->firstOrCreate(
                    ['name' => $districtName],
                    ['bn_name' => $districtBn, 'division_id' => $division->id]
                );
                if ((int) $district->division_id !== (int) $division->id) {
                    $district->update(['division_id' => $division->id]);
                }

                foreach (self::STATIONS[$districtName] ?? [] as $stationName => $stationBn) {
                    Station::query()->firstOrCreate(
                        ['district_id' => $district->id, 'name' => $stationName],
                        ['bn_name' => $stationBn]
                    );
                }
            }
        }
        if ($this->tidy) {
            $this->tidy();
        }
    }

    /** Soft delete (never a hard delete) every division, district and station that is not a real place from the lists above. */
    private function tidy(): void
    {
        $divisions = array_keys(self::DATA);
        $districts = array_merge(...array_map(fn ($d) => array_keys($d[1]), array_values(self::DATA)));

        Division::query()->whereNotIn('name', $divisions)->get()->each->delete();
        District::query()->whereNotIn('name', $districts)->get()->each->delete();

        $byName = District::query()->pluck('name', 'id');
        Station::query()->get()->each(function ($station) use ($byName) {
            $district = $byName[$station->district_id] ?? null;
            if (!$district || !isset(self::STATIONS[$district][$station->name])) {
                $station->delete();
            }
        });
    }
}
