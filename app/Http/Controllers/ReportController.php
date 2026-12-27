<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // GET: عرض جميع البلاغات
    // GET: عرض جميع البلاغات
    public function index()
    {
        return response()->json(Report::all(), 200, [], JSON_UNESCAPED_UNICODE);
    }
    // POST: إضافة بلاغ جديد مع فحص بسيط ومبدئي
   // POST: إضافة بلاغ جديد أو زيادة عداد البلاغات إذا كان موجوداً مسبقاً
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'nullable|string|in:link,message',
        ]);

        $content = trim($validated['content']);

        // 1. البحث عن البلاغ إذا كان مسجلاً مسبقاً
        $existingReport = Report::where('content', $content)->first();

        if ($existingReport) {
            // زيادة عدد البلاغات بمقدار 1
            $existingReport->increment('report_count');

            // ترقية الحالة تلقائياً إذا تكررت البلاغات
            if ($existingReport->report_count >= 5 && $existingReport->status !== 'Confirmed Scam') {
                $existingReport->status = 'Confirmed Scam';
                $existingReport->save();
            } elseif ($existingReport->report_count >= 2 && $existingReport->status === 'Under Review') {
                $existingReport->status = 'Suspicious';
                $existingReport->save();
            }

            return response()->json($existingReport, 200, [], JSON_UNESCAPED_UNICODE);
        }

        // 2. إذا كان البلاغ جديداً تماماً، ننشئ سجلاً جديداً مع الفحص المبدئي
        $status = 'Under Review';

        if (str_contains(strtolower($content), 'http://') || str_contains(strtolower($content), 'urgent')) {
            $status = 'Suspicious';
        }

        $report = Report::create([
            'content' => $content,
            'type' => $validated['type'] ?? 'link',
            'status' => $status,
            'report_count' => 1,
        ]);

        return response()->json($report, 201, [], JSON_UNESCAPED_UNICODE);
    }

    // GET: عرض بلاغ واحد محدد
    public function show(Report $report)
    {
        return response()->json($report, 200);
    }

    // PUT: تعديل حالة البلاغ أو بياناته
    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'sometimes|string|in:Under Review,Suspicious,Confirmed Scam',
            'report_count' => 'sometimes|integer|min:1',
        ]);

        $report->update($validated);

        return response()->json($report, 200);
    }

    // DELETE: حذف بلاغ
    public function destroy(Report $report)
    {
        $report->delete();

        return response()->json(['message' => 'Report deleted successfully'], 200);
    }
}
