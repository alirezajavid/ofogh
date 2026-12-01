<!doctype html>
<html lang="fa" dir="rtl">
<meta charset="utf-8">
<title>بازی رمز ریاضی</title>
<style>
@page { size: A4; margin: 11mm 12mm }
* { box-sizing: border-box }
body { margin: 0; color: #182937; font: 11pt "Noto Sans Arabic", sans-serif }
.page + .page { break-before: page }
header { display: flex; justify-content: flex-start; align-items: center; gap: 5mm }
h1, h2, p { margin: 0 }
h1 { font-size: 23pt }
.product-answer { display: inline-block; vertical-align: middle; width: 6mm; height: 5mm; border: .65pt solid; margin-left: .5mm }
h2 { font-size: 13pt }
header img { width: 25mm; height: 25mm; flex: none }
.worksheet-heading { min-width: 0; overflow-wrap: anywhere }
.qr-help { flex: 0 0 32mm; font-size: 9pt; line-height: 1.55 }
.instructions { margin: 2mm 0 3mm }
.problem-grid { direction: rtl; margin-bottom: 4mm }
.problem-grid td { height: 31mm; padding: 2mm 1mm; vertical-align: top }
.problem-grid .word-end { border-left: 1.8pt solid #182937 }
.problem-grid .empty { border: 0 }
.card { height: 26.5mm; position: relative }
.math { font: 10.5pt "DejaVu Sans", sans-serif; text-align: center; direction: ltr; white-space: nowrap; padding-top: 1mm }
.division { position: relative; width: 20mm; height: 12mm; margin: 0 auto; direction: ltr; font: 12pt "DejaVu Sans", sans-serif }
.division-number { position: absolute; top: .7mm; white-space: nowrap }
.dividend { right: 12mm }
.divisor { left: 12mm }
.division-bracket { position: absolute; left: 10.5mm; top: .5mm; width: 9mm; height: 10.5mm; border-left: .65pt solid }
.division-bracket::after { content: ""; position: absolute; top: 5mm; left: 0; width: 100%; border-top: .65pt solid }
.guide-equation { display: inline-block; direction: ltr; font-family: "DejaVu Sans", sans-serif }
.letter { position: absolute; bottom: 1mm; right: 2mm; left: 2mm; font-size: 8.5pt }
.letter::after { content: ""; position: absolute; left: 0; bottom: 1.4mm; width: 8mm; border-bottom: .55pt solid }
.guide { border: .65pt solid #667583; border-radius: 2mm; padding: 1mm 3mm; margin: 2mm 0 }
table { width: 100%; table-layout: fixed; border-collapse: collapse; text-align: center; font-size: 9pt; margin: 0 0 .7mm }
td, th { border: .6pt solid #667583; padding: 0; height: 4.5mm; line-height: 1.15 }
th { width: 16mm; font-size: 7.5pt }
</style>
@php
    $fa = fn ($value) => strtr((string) $value, array_combine(range(0, 9), preg_split('//u', '۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY)));
    $problems = [];
    foreach ($puzzle['rows'] as $wordIndex => $word) {
        $wordProblems = array_merge(...$word);
        foreach ($wordProblems as $index => $problem) {
            $wordEnd = $index === array_key_last($wordProblems) && $wordIndex !== array_key_last($puzzle['rows']);
            $problems[] = [...$problem, $wordEnd];
        }
    }
    $columns = 7;
    $pages = array_chunk(array_chunk($problems, $columns), 5);
    [$exampleLetter, $exampleCode] = $puzzle['example'];
@endphp
@foreach ($students as $student)
    @foreach ($pages as $page)
        <section class="page">
            <header>
                <div class="worksheet-heading">
                    <h1>بازی رمز ریاضی</h1>
                    <p><strong>{{ $student['first_name'] }} {{ $student['last_name'] }}</strong> · {{ $student['nickname'] }}</p>
                    <p>آموزگار: {{ $teacher }}</p>
                </div>
                <img src="data:image/svg+xml;base64,{{ $student['qr'] }}" alt="ورود به بازی جدول ضرب">
                <p class="qr-help">از بزرگ‌ترها کمک بگیر و این علامت رو اسکن کن!</p>
            </header>
            <div class="instructions">
                <p>از راست شروع کن. حاصل ضرب یا خارج‌قسمت را در جدول پیدا کن و حرف بالای آن را بنویس.</p>
                <p>آخر هر ردیف، از سمت راست ردیف بعد ادامه بده. خط پررنگ یعنی پایان کلمه.</p>
            </div>
            <table class="problem-grid">
                @foreach ($page as $line)
                    <tr>
                        @foreach ($line as [$a, $operator, $b, $wordEnd])
                            <td @class(['word-end' => $wordEnd])>
                                <div class="card">
                                    @if ($operator === '÷')
                                        <div class="division" dir="ltr">
                                            <span class="division-number dividend">{{ $fa($a) }}</span>
                                            <span class="division-number divisor">{{ $fa($b) }}</span>
                                            <span class="division-bracket" aria-hidden="true"></span>
                                        </div>
                                    @else
                                        <div class="math" dir="ltr">{{ $fa($a) }} × {{ $fa($b) }} = <span class="product-answer" aria-hidden="true"></span></div>
                                    @endif
                                    <div class="letter">حرف</div>
                                </div>
                            </td>
                        @endforeach
                        @for ($column = count($line); $column < $columns; $column++)
                            <td class="empty"></td>
                        @endfor
                    </tr>
                @endforeach
            </table>
            <aside class="guide"><strong>نمونهٔ پیدا کردن حرف</strong> · <span class="guide-equation" dir="ltr">{{ $fa($exampleCode * 2) }} ÷ ۲ = {{ $fa($exampleCode) }}</span> ← کد {{ $fa($exampleCode) }} در جدول ← حرف <b>«{{ $exampleLetter }}»</b></aside>
            <h2>جدول رمز الفبا</h2>
            @foreach (array_chunk($puzzle['key'], (int) ceil(count($puzzle['key']) / 2), true) as $codes)
                <table>
                    <tr><th>حرف</th>@foreach ($codes as $letter => $code)<td>{{ $letter }}</td>@endforeach</tr>
                    <tr><th>کد</th>@foreach ($codes as $code)<td>{{ $fa($code) }}</td>@endforeach</tr>
                </table>
            @endforeach
        </section>
    @endforeach
@endforeach
</html>
