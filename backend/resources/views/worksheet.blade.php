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
.product-answer { margin: 1mm auto; width: 10mm; border-bottom: .55pt solid }
h2 { font-size: 13pt }
header img { width: 25mm; height: 25mm }
.instructions { margin: 2mm 0 3mm }
.row { display: flex; gap: 1.7mm; margin-bottom: 1.6mm }
.card { width: 25mm; height: 23mm; position: relative; padding: 1.8mm; border: .65pt solid #667583; border-radius: 2mm }
.math { font: 13pt "DejaVu Sans", sans-serif; text-align: center; direction: ltr }
.division { position: relative; width: 20mm; height: 12mm; margin: 0 auto; direction: ltr; font: 12pt "DejaVu Sans", sans-serif }
.division-number { position: absolute; top: .7mm; white-space: nowrap }
.dividend { right: 12mm }
.divisor { left: 12mm }
.division-bracket { position: absolute; left: 10.5mm; top: .5mm; width: 9mm; height: 10.5mm; border-left: .65pt solid }
.division-bracket::after { content: ""; position: absolute; top: 5mm; left: 0; width: 100%; border-top: .65pt solid }
.guide-equation { display: inline-block; direction: ltr; font-family: "DejaVu Sans", sans-serif }
.letter { position: absolute; bottom: 1mm; right: 2mm; left: 2mm; font-size: 8.5pt }
.letter::after { content: ""; position: absolute; left: 0; bottom: 1.4mm; width: 8mm; border-bottom: .55pt solid }
.continues { font-size: 8pt; margin: -1mm 0 1mm }
.guide { border: .65pt solid #667583; border-radius: 2mm; padding: 1mm 3mm; margin: 2mm 0 }
table { width: 100%; table-layout: fixed; border-collapse: collapse; text-align: center; font-size: 9pt; margin: 0 0 .7mm }
td, th { border: .6pt solid #667583; padding: 0; height: 4.5mm; line-height: 1.15 }
th { width: 16mm; font-size: 7.5pt }
</style>
@php
    $fa = fn ($value) => strtr((string) $value, array_combine(range(0, 9), preg_split('//u', '۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY)));
    $lines = [];
    foreach ($puzzle['rows'] as $word) {
        foreach ($word as $index => $line) {
            $lines[] = ['problems' => $line, 'continues' => $index < count($word) - 1];
        }
    }
    $pages = array_chunk($lines, 6);
    [$exampleLetter, $exampleCode] = $puzzle['example'];
@endphp
@foreach ($students as $student)
    @foreach ($pages as $page)
        <section class="page">
            <header>
                <div>
                    <h1>بازی رمز ریاضی</h1>
                    <p><strong>{{ $student['first_name'] }} {{ $student['last_name'] }}</strong> · {{ $student['nickname'] }}</p>
                    <p>آموزگار: {{ $teacher }}</p>
                </div>
                <img src="data:image/svg+xml;base64,{{ $student['qr'] }}" alt="ورود به بازی جدول ضرب">
            </header>
            <div class="instructions">
                <p>از راست شروع کن. حاصل ضرب یا خارج‌قسمت را در جدول پیدا کن و حرف بالای آن را بنویس.</p>
                <p>کلمه‌ها را از بالا به پایین بخوان تا جملهٔ مخفی پیدا شود.</p>
            </div>
            @foreach ($page as $line)
                <div class="row">
                    @foreach ($line['problems'] as [$a, $operator, $b])
                        <div class="card">
                            @if ($operator === '÷')
                                <div class="division" dir="ltr">
                                    <span class="division-number dividend">{{ $fa($a) }}</span>
                                    <span class="division-number divisor">{{ $fa($b) }}</span>
                                    <span class="division-bracket" aria-hidden="true"></span>
                                </div>
                            @else
                                <div class="math">{{ $fa($a) }} × {{ $fa($b) }}</div><div class="product-answer"></div>
                            @endif
                            <div class="letter">حرف</div>
                        </div>
                    @endforeach
                </div>
                @if ($line['continues'])<p class="continues">ادامهٔ همین کلمه در ردیف بعد</p>@endif
            @endforeach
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
