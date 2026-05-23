<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::create([
            'name' => 'Tokopedia',
            'is_verified' => true,
            'description' => 'E-commerce technology leader shaping the future of digital economy in Indonesia.',
            'about' => 'Tokopedia adalah salah satu platform perdagangan elektronik (e-commerce) terbesar di Indonesia yang didirikan pada tahun 2009 oleh William Tanuwijaya dan Leontinus Alpha Edison. Sebagai super ekosistem digital, Tokopedia bertujuan untuk mencapai pemerataan ekonomi dengan memberikan kesempatan bagi siapa saja untuk memulai dan menemukan apa pun secara daring.',
            'mission' => 'To democratize access to high-performance computing through intuitive cloud interfaces and sustainable engineering practices.',
            'culture' => 'We foster a culture of radical transparency and iterative learning. Failure is just a data point on our journey to perfection.',
            'size' => '1000+',
            'industry' => 'tech',
            'hq' => 'Jakarta, Indonesia',
            'address' => 'Millenium Centennial Center, Jl. Jenderal Sudirman No.Kav. 25 Lantai 28, Kuningan, Karet, Kecamatan Setiabudi, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12920',
            'website' => 'www.tokopedia.com',
            'logo_path' => null,
            'banner_path' => null,
        ]);

        $company->perks()->createMany([
            ['perk_name' => 'Flexible Remote Work'],
            ['perk_name' => 'Private Health Insurance'],
            ['perk_name' => 'Annual Learning Stipend'],
        ]);
        
        // We can add some empty galleries or placeholder paths later if needed.
    }
}
