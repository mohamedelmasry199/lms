<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>التقرير الشهري</title>
    <style>
        body {
            font-family: 'dejavusans', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
            direction: rtl;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #6c63ff;
        }
        .header h1 {
            color: #6c63ff;
            font-size: 22pt;
            margin: 0 0 8px 0;
        }
        .header p {
            color: #666;
            font-size: 11pt;
            margin: 0;
        }
        .info-section {
            margin-bottom: 20px;
            padding: 12px;
            background: #f8f9fa;
            border-right: 4px solid #6c63ff;
        }
        .info-row {
            padding: 6px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            color: #555;
            font-weight: bold;
            display: inline-block;
            width: 40%;
        }
        .value {
            color: #222;
            font-weight: normal;
        }
        .stats-grid {
            margin: 20px 0;
            text-align: center;
        }
        .stat-box {
            display: inline-block;
            width: 30%;
            padding: 15px;
            margin: 0 1%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            vertical-align: top;
        }
        .stat-value {
            font-size: 28pt;
            font-weight: bold;
            margin: 8px 0;
        }
        .stat-label {
            font-size: 10pt;
        }
        .section-title {
            font-size: 15pt;
            font-weight: bold;
            color: #333;
            margin: 25px 0 12px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #6c63ff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }
        table th {
            background: #6c63ff;
            color: white;
            padding: 10px;
            text-align: right;
            font-size: 11pt;
        }
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 10pt;
            text-align: right;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 9pt;
            font-weight: bold;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 9pt;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>التقرير الشهري</h1>
        <p>{{ now()->translatedFormat('F Y') }}</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="label">اسم الطالب:</span>
            <span class="value">{{ $child->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">البريد الإلكتروني:</span>
            <span class="value">{{ $child->email }}</span>
        </div>
        <div class="info-row">
            <span class="label">الدفعة:</span>
            <span class="value">{{ $child->profile?->batch?->name ?? 'غير محدد' }}</span>
        </div>
        <div class="info-row">
            <span class="label">تاريخ التقرير:</span>
            <span class="value">{{ now()->format('Y-m-d') }}</span>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value">{{ $avgScore }}%</div>
            <div class="stat-label">متوسط الدرجات</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $attendanceRate }}%</div>
            <div class="stat-label">نسبة الحضور</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $examsCompleted }}</div>
            <div class="stat-label">الامتحانات</div>
        </div>
    </div>

    <h2 class="section-title">إحصائيات الحضور</h2>
    <div class="info-section">
        <div class="info-row">
            <span class="label">أيام الحضور:</span>
            <span class="value">{{ $presentCount }} يوم</span>
        </div>
        <div class="info-row">
            <span class="label">أيام الغياب:</span>
            <span class="value">{{ $absentCount }} يوم</span>
        </div>
        <div class="info-row">
            <span class="label">إجمالي الأيام:</span>
            <span class="value">{{ $totalDays }} يوم</span>
        </div>
    </div>

    <h2 class="section-title">الامتحانات الأخيرة</h2>
    <table>
        <thead>
            <tr>
                <th>الامتحان</th>
                <th>التاريخ</th>
                <th>الدرجة</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentExams as $attempt)
            <tr>
                <td>{{ $attempt->exam?->title ?? 'غير محدد' }}</td>
                <td>{{ $attempt->submitted_at?->format('Y-m-d') ?? '-' }}</td>
                <td>{{ round($attempt->percentage ?? 0) }}%</td>
                <td>
                    @if($attempt->percentage >= 50)
                        <span class="badge badge-success">ناجح</span>
                    @else
                        <span class="badge badge-danger">راسب</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;padding:20px;color:#999;">
                    لا توجد امتحانات
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-title">ملخص الأداء</h2>
    <div class="info-section">
        <div class="info-row">
            <span class="label">عدد الامتحانات المكتملة:</span>
            <span class="value">{{ $examsCompleted }}</span>
        </div>
        <div class="info-row">
            <span class="label">عدد الواجبات المسلمة:</span>
            <span class="value">{{ $homeworksSubmitted }}</span>
        </div>
        <div class="info-row">
            <span class="label">متوسط الدرجات:</span>
            <span class="value">{{ $avgScore }}%</span>
        </div>
        <div class="info-row">
            <span class="label">نسبة الحضور:</span>
            <span class="value">{{ $attendanceRate }}%</span>
        </div>
    </div>

    <div class="footer">
        <p>تم إنشاؤه تلقائياً بواسطة نظام إدارة التعلم</p>
        <p>{{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
