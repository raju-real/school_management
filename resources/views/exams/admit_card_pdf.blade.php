<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admit Cards</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .admit-card {
            width: 100%;
            height: 80mm;
            /* 3 cards fit on 297mm A4 with some margin */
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


        .papers {
            margin-top: 10px;
            border-top: 1px dotted #ccc;
            padding-top: 5px;
            font-size: 10px;
        }

        .papers h4 {
            margin: 0 0 5px 0;
            font-size: 11px;
        }

        .paper-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
        }

        .paper-list li {
            margin-right: 15px;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    @foreach ($studentExams as $index => $se)
        <div class="admit-card">
            <table class="header-table" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td width="33%" style="text-align: left;">
                        <p class="school-name">{{ config('app.name', 'School Management') }}</p>
                        <p class="school-address">123 Education Street</p>
                        <p class="school-address">City, Country 12345</p>
                    </td>
                    <td width="34%" style="text-align: center;">
                        <p class="exam-title">ADMIT CARD</p>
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
                        <td>: {{ $se->student_roll }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Father</td>
                        <td>: {{ $se->student->father_name }}</td>
                        @if (!empty($se->section) && !empty($se->section->name))
                            <td class="label-col">Section</td>
                            <td>: {{ $se->section->name }}</td>
                        @else
                            <td class="label-col"></td>
                            <td></td>
                        @endif
                    </tr>
                    <tr>
                        <td class="label-col">Mother</td>
                        <td>: {{ $se->student->mother_name }}</td>
                        <td class="label-col">Mobile</td>
                        <td>: {{ $se->student->father_mobile ?? $se->student->mother_mobile }}</td>
                    </tr>
                </table>
            </div>

            <div class="papers">
                <h4>Registered Papers / Subjects:</h4>
                <table width="100%" border="0" cellspacing="0" cellpadding="2">
                    @php $chunks = $se->papers->chunk(2); @endphp
                    @foreach ($chunks as $chunk)
                        <tr>
                            @foreach ($chunk as $paper)
                                <td width="50%" style="font-size: 11px;">
                                    [&nbsp;&nbsp;&nbsp;&nbsp;] {{ $paper->subject->subject_name }}
                                    ({{ $paper->subject->subject_code }})
                                </td>
                            @endforeach
                            @if ($chunk->count() == 1)
                                <td width="50%"></td>
                            @endif
                        </tr>
                    @endforeach
                </table>
            </div>

            <div style="border-top: 1px dotted #ccc; margin-top: 10px; padding-top: 5px; font-size: 10px;">
                <strong>Note:</strong> <span style="color: #666;">Candidates must bring this Admit Card to the
                    examination hall. Electronic devices are strictly prohibited.</span>
            </div>
            <div style="position: absolute; bottom: 10px; right: 10px; text-align: center; font-size: 10px;">
                <br><br><br>
                <div style="border-top: 1px solid #000; padding-top: 2px;">Principal Signature</div>
            </div>
        </div>

        @if (($index + 1) % 3 == 0 && !$loop->last)
            <!-- Page break after every 3rd card except the last one -->
            <div style="page-break-after: always;"></div>
        @endif
    @endforeach
</body>

</html>
