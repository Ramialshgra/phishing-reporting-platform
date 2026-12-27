<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $reports = [
            ['content' => 'http://urgent-aid-gaza.test/register', 'type' => 'link', 'status' => 'Confirmed Scam', 'report_count' => 14],
            ['content' => 'http://free-food-parcel-2026.test', 'type' => 'link', 'status' => 'Suspicious', 'report_count' => 5],
            ['content' => 'مبروك ربحت مساعدة مالية عاجلة، أرسل بيانات حسابك البنكي لتأكيد الاستلام', 'type' => 'message', 'status' => 'Confirmed Scam', 'report_count' => 22],
            ['content' => 'https://bit.ly/fake-bank-update-demo', 'type' => 'link', 'status' => 'Suspicious', 'report_count' => 3],
            ['content' => 'تنبيه أمني: سيتم إغلاق حسابك خلال 24 ساعة، يرجى تحديث كلمة المرور فوراً', 'type' => 'message', 'status' => 'Under Review', 'report_count' => 2],
            ['content' => 'http://job-offer-remote-urgent.test/apply', 'type' => 'link', 'status' => 'Under Review', 'report_count' => 1],
            ['content' => 'http://cash-grant-claim.test/verify', 'type' => 'link', 'status' => 'Confirmed Scam', 'report_count' => 9],
            ['content' => 'رسالة من رقم مجهول تطلب رمز التحقق (OTP) بحجة تحديث بيانات المحفظة', 'type' => 'message', 'status' => 'Confirmed Scam', 'report_count' => 18],
            ['content' => 'http://short-url-demo.test/x92a', 'type' => 'link', 'status' => 'Suspicious', 'report_count' => 4],
            ['content' => 'فرصة عمل عن بعد براتب يومي مرتفع، اضغط على الرابط للتسجيل', 'type' => 'message', 'status' => 'Under Review', 'report_count' => 1],
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }
    }
}
