<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Attendance Sheets</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .attendance-card {
            width: 100%;
            height: 125mm;
            /* 2 fits on A4 comfortably */
            box-sizing: border-box;
            border: 2px dashed #000;
            padding: 10px;
            margin-bottom: 5mm;
            position: relative;
            page-break-inside: avoid;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
            padding-bottom: 5px;
        }

        .header-table td {
            vertical-align: top;
        }

        .school-name {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }

        .school-address {
            font-size: 10px;
            margin: 2px 0 0 0;
            color: #333;
        }

        .exam-title {
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-decoration: underline;
        }

        .exam-name {
            font-size: 11px;
            font-weight: bold;
            margin: 0;
        }

        .photo-box {
            display: inline-block;
            width: 50px;
            height: 60px;
            border: 1px solid #000;
            text-align: center;
            line-height: 60px;
            font-size: 10px;
            overflow: hidden;
            background-color: #f9f9f9;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .details {
            margin-bottom: 10px;
        }

        .details table {
            width: 100%;
            font-size: 12px;
        }

        .details table td {
            padding: 3px;
            vertical-align: top;
        }

        .label-col {
            font-weight: bold;
            width: 80px;
        }

        .papers-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .papers-table th,
        .papers-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        .papers-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .empty-cell {
            color: #ddd;
            text-align: center;
        }
    </style>
</head>

<body>
    @foreach ($studentExams as $index => $se)
        <div class="attendance-card">
            <table class="header-table" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td width="33%" style="text-align: left;">
                        <p class="school-name">{{ config('app.name', 'School Management') }}</p>
                        <p class="school-address">123 Education Street</p>
                        <p class="school-address">City, Country 12345</p>
                    </td>
                    <td width="34%" style="text-align: center;">
                        <p class="exam-title">ATTENDANCE SHEET</p>
                        <p class="exam-name">{{ $exam->name }}</p>
                    </td>
                    <td width="33%" style="text-align: right;">
                        <div class="photo-box" style="float: right;">
                            @if ($se->student->photo)
                                <img src="{{ storage_path('app/public/' . $se->student->photo) }}" alt="Photo">
                            @else
                                <span style="line-height: 60px;">Photo</span>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>

            <div class="details">
                <table border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td class="label-col">Name</td>
                        <td>: <strong>{{ strtoupper($se->student->full_name) }}</strong></td>
                        <td class="label-col">Student ID</td>
                        <td>: {{ $se->student->student_id }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Class</td>
                        <td>: {{ $se->schoolClass->name ?? '' }}</td>
                        <td class="label-col">Roll No</td>
                        <td>: <strong>{{ $se->student_roll }}</strong></td>
                    </tr>
                </table>
            </div>

            <table class="papers-table">
                <thead>
                    <tr>
                        <th width="12%">Date</th>
                        <th width="15%">Subject Code</th>
                        <th width="33%">Subject Name</th>
                        <th width="20%">Student Signature</th>
                        <th width="20%">Invigilator Sig.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($se->papers as $paper)
                        <tr>
                            <td class="empty-cell">DD/MM/YYYY</td>
                            <td style="text-align: center;">{{ $paper->subject->subject_code }}</td>
                            <td>{{ $paper->subject->subject_name }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (($index + 1) % 2 == 0 && !$loop->last)
            <!-- Page break after every 2nd card except the last one -->
            <div style="page-break-after: always;"></div>
        @endif
    @endforeach
</body>

</html>
