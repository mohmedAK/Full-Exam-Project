<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <title>الاختبار</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            padding: 25px 30px; 
            direction: ltr;
            text-align: right;
            font-size: 14px;
            color: #000000;
        }

        /* Header */
        .header {
            border: 2px solid #000;
            padding: 15px;
            margin-bottom: 20px;
        }
        .header-top {
            text-align: center;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header-top h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        .header-top h2 {
            font-size: 15px;
            margin-bottom: 3px;
        }
        .header-top h3 {
            font-size: 13px;
            font-weight: normal;
        }
        .header-info {
            width: 100%;
        }
        .header-info td {
            padding: 4px 8px;
            font-size: 12px;
        }
        .header-info .label {
            /* font-weight: bold; removed due to dompdf bug */
            white-space: nowrap;
            padding-right: 10px;
        }
        .header-info .value {
            border-bottom: 1px dotted #666;
            width: 33%;
        }

        /* Student Info */
        .student-info {
            border: 1px solid #333;
            padding: 10px 15px;
            margin-bottom: 20px;
        }
        .student-info table {
            width: 100%;
        }
        .student-info td {
            padding: 5px 8px;
            font-size: 12px;
        }
        .student-info .label {
            /* font-weight: bold; */
            width: 100px;
        }
        .student-info .line {
            border-bottom: 1px solid #999;
            min-width: 200px;
        }

        /* Instructions */
        .instructions-box {
            border: 1px solid #666;
            padding: 10px 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .instructions-box .title {
            /* font-weight: bold; */
            font-size: 13px;
            margin-bottom: 5px;
            text-decoration: underline;
        }
        .instructions-box p {
            font-size: 11px;
            line-height: 1.6;
        }

        /* Sections */
        .section-title {
            font-size: 14px;
            /* font-weight: bold; */
            background-color: #e8e8e8;
            border: 1px solid #333;
            padding: 6px 12px;
            margin: 20px 0 12px 0;
            text-align: right;
        }

        /* Questions */
        .question {
            margin-bottom: 14px;
            padding: 0 10px;
            page-break-inside: avoid;
        }
        .question-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .question-header td {
            vertical-align: top;
            padding: 2px 0;
        }
        .question-text {
            /* font-weight: bold; */
            font-size: 14px;
        }
        .question-marks {
            width: 100px;
            font-size: 11px;
            color: #444;
        }
        .options {
            margin-right: 25px;
            margin-top: 5px;
        }
        .option {
            margin-bottom: 4px;
            font-size: 11px;
            padding: 2px 0;
        }
        .option-circle {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 1px solid #333;
            border-radius: 50%;
            margin-left: 5px;
            vertical-align: middle;
        }

        /* Answer lines for essay questions */
        .answer-lines {
            margin-top: 8px;
            margin-right: 10px;
        }
        .answer-line {
            border-bottom: 1px solid #ccc;
            height: 28px;
            margin-bottom: 2px;
        }

        /* Footer */
        .footer {
            text-align: center;
            font-size: 10px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <h1>{{ $data['department_name'] }}</h1>
            <h2>{{ $data['exam_title'] }}</h2>
            <h3>{{ $data['subject_name'] }}</h3>
        </div>
        <table class="header-info">
            <tr>
                @if(!empty($data['academic_info']))
                <td class="label" style="text-align: right;">{{ $data['academic_info_label'] }}</td>
                <td class="value" style="text-align: right;">{{ $data['academic_info'] }}</td>
                @endif
                <td class="label" style="text-align: right;">{{ $data['total_marks_label'] }}</td>
                <td class="value" style="text-align: right;">{{ $data['total_marks'] }}</td>
                <td class="label" style="text-align: right;">{{ $data['duration_label'] }}</td>
                <td class="value" style="text-align: right;">{{ $data['duration'] }}</td>
            </tr>
        </table>
    </div>

    {{-- Student Info --}}
    <div class="student-info">
        <table>
            <tr>
                <td class="label" style="text-align: right;">{{ $data['student_name_label'] }}</td>
                <td class="line">&nbsp;</td>
                <td class="label" style="text-align: right;">{{ $data['student_id_label'] }}</td>
                <td class="line">&nbsp;</td>
                <td class="label" style="text-align: right;">{{ $data['date_label'] }}</td>
                <td class="line">&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
            </tr>
        </table>
    </div>

    {{-- Instructions --}}
    @if(!empty($data['instructions']))
    <div class="instructions-box" style="text-align: center;">
        <div class="title" style="text-align: center;">{{ $data['instructions_label'] }}</div>
        <p>{{ $data['instructions'] }}</p>
    </div>
    @endif

    {{-- Questions grouped by type --}}
    @foreach($data['sections'] as $section)
        @foreach($section['questions'] as $question)
            @php
                $alignClass = $question['is_arabic'] ? 'text-right' : 'text-left';
                $textAlign = $question['is_arabic'] ? 'text-align: right;' : 'text-align: left;';
            @endphp
            <div class="question" style="{{ $textAlign }}">
                <table class="question-header">
                    <tr>
                        @if($question['is_arabic'])
                            <td style="text-align: right;" class="question-text">{{ $question['text_shaped'] }}</td>
                            <td style="text-align: left;" class="question-marks">{{ $question['marks_shaped'] }}</td>
                        @else
                            <td style="text-align: left;" class="question-text">{{ $question['text_shaped'] }}</td>
                            <td style="text-align: right;" class="question-marks">{{ $question['marks_shaped'] }}</td>
                        @endif
                    </tr>
                </table>
                
                @if(in_array($question['type'], ['mcq', 'true_false']))
                    <div class="options">
                        @foreach($question['options'] as $option)
                            <div class="option" style="{{ $textAlign }}">
                                <span class="option-circle"></span>
                                {{ $option['text'] }}
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(in_array($question['type'], ['essay', 'fill_blank']))
                    <div class="answer-lines">
                        @for($i = 0; $i < 4; $i++)
                            <div class="answer-line"></div>
                        @endfor
                    </div>
                @endif
            </div>
        @endforeach
    @endforeach

    <div class="footer">
        {{ $data['footer_text'] ?? '' }}
    </div>
</body>
</html>
