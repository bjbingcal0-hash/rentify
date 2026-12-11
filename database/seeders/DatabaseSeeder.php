<?php
namespace Database\Seeders;

use App\Models\{Car, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account: set ADMIN_EMAIL / ADMIN_PASSWORD in .env before seeding.
        $password = env('ADMIN_PASSWORD') ?: Str::random(14);
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        User::updateOrCreate(['email' => $email], ['name' => 'Administrator', 'password' => $password, 'is_admin' => true, 'role' => 'admin']);
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin login: {$email} / {$password}  (save this now; it is not shown again)");
        }

        // Real models sold in the Philippines. Daily rates (PHP, self-drive) are typical market estimates: edit to your own pricing.
        // Plate numbers are placeholders: replace with your fleet's actual plates.
        $fleet = [
            ['Toyota','Wigo 1.0 G',2023,'Hatchback','Automatic','Gasoline',5,'White','NAA 1001',1300],
            ['Toyota','Vios 1.3 XLE',2023,'Sedan','Automatic','Gasoline',5,'Silver','NAA 1002',1800],
            ['Honda','City 1.5 RS',2023,'Sedan','Automatic','Gasoline',5,'Black','NAA 1003',2200],
            ['Hyundai','Accent 1.4 GL',2022,'Sedan','Manual','Gasoline',5,'White','NAA 1004',1600],
            ['Honda','Civic RS Turbo',2023,'Sedan','Automatic','Gasoline',5,'Gray','NAA 1005',3200],
            ['Toyota','Camry 2.5 V',2023,'Sedan','Automatic','Gasoline',5,'Black','NAA 1006',4000],
            ['Suzuki','Ertiga GLX',2023,'MPV','Automatic','Gasoline',7,'Silver','NAA 1007',2500],
            ['Mitsubishi','Xpander GLS',2023,'MPV','Automatic','Gasoline',7,'White','NAA 1008',2800],
            ['Toyota','Innova 2.8 E',2023,'MPV','Manual','Diesel',8,'Gray','NAA 1009',3200],
            ['Mazda','CX-5 2.0 Pro',2023,'SUV','Automatic','Gasoline',5,'Red','NAA 1010',3800],
            ['Toyota','Fortuner 2.4 LTD 4x2',2023,'SUV','Automatic','Diesel',7,'Black','NAA 1011',4500],
            ['Mitsubishi','Montero Sport GT 4x2',2023,'SUV','Automatic','Diesel',7,'White','NAA 1012',4600],
            ['Ford','Everest Titanium 4x2',2023,'SUV','Automatic','Diesel',7,'Gray','NAA 1013',5000],
            ['BYD','Atto 3 Premium',2023,'EV','Automatic','Electric',5,'Blue','NAA 1014',4200],
            ['Toyota','Hilux Conquest 4x2',2023,'Pickup','Automatic','Diesel',5,'White','NAA 1015',4400],
            ['Ford','Ranger Wildtrak 4x2',2023,'Pickup','Automatic','Diesel',5,'Orange','NAA 1016',4800],
            ['Nissan','Urvan NV350',2022,'Van','Manual','Diesel',15,'White','NAA 1017',4500],
            ['Toyota','Hiace Grandia GL',2023,'Van','Manual','Diesel',15,'White','NAA 1018',5500],
            ['BMW','320i Sport',2023,'Luxury','Automatic','Gasoline',5,'Black','NAA 1019',8500],
            ['Mercedes-Benz','C200 AMG Line',2023,'Luxury','Automatic','Gasoline',5,'Silver','NAA 1020',9000],
        ];

        foreach ($fleet as [$make,$model,$year,$cat,$trans,$fuel,$seats,$color,$plate,$rate]) {
            Car::updateOrCreate(['plate_number' => $plate], [
                'make'=>$make,'model'=>$model,'year'=>$year,'category'=>$cat,'transmission'=>$trans,'fuel'=>$fuel,
                'seats'=>$seats,'color'=>$color,'daily_rate'=>$rate,'status'=>'available',
                'description'=>"{$year} {$make} {$model}. {$trans}, {$fuel}, seats {$seats}. Clean, serviced, and insured.",
            ]);
        }
    }
}
