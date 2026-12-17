<?php

namespace App\Services;

class Workshop
{
    public const LEVELS = [
        'factory' => ['mul_1'=>5,'mul_2'=>5,'mul_3'=>7,'mul_4'=>7,'mul_5'=>7,'mul_6'=>5],
        'estimate' => ['est_1'=>7,'est_2'=>7,'est_3'=>7,'est_4'=>5,'est_5'=>5,'est_6'=>7,'est_7'=>7,'est_8'=>5],
    ];

    public const SKILLS = [
        'mul_1'=>'کارخانه ضرب • شکستن عددها', 'mul_2'=>'کارخانه ضرب • ضرب در یکان',
        'mul_3'=>'کارخانه ضرب • ضرب در دهگان', 'mul_4'=>'کارخانه ضرب • انتقال رقم',
        'mul_5'=>'کارخانه ضرب • استاد ضرب فرایندی', 'mul_6'=>'کارخانه ضرب • مسئله‌های واقعی',
        'est_1'=>'شهر تقریب • همسایه‌های ده‌تایی', 'est_2'=>'شهر تقریب • برج‌های صدتایی',
        'est_3'=>'شهر تقریب • کوه هزارگان', 'est_4'=>'شهر تقریب • راز عدد پنج',
        'est_5'=>'شهر تقریب • نخودی روی محور', 'est_6'=>'شهر تقریب • فروشگاه تقریبی',
        'est_7'=>'شهر تقریب • کارخانه تخمین', 'est_8'=>'شهر تقریب • باسکول بزرگ',
    ];

    public const STAGES = [
        'place_value'=>'ارزش مکانی','ones_product'=>'ضرب در یکان','tens_product'=>'ضرب در دهگان',
        'carry'=>'انتقال رقم','column_add'=>'جمع ستونی','interpret'=>'درک مسئله',
        'tens'=>'تقریب دهگان','hundreds'=>'تقریب صدگان','thousands'=>'تقریب هزارگان',
        'half_up'=>'گرد کردن از وسط','line_position'=>'مکان روی محور',
        'estimate_calc'=>'محاسبه با اعداد تقریبی','tonnes'=>'تبدیل کیلوگرم به تن',
    ];

    public static function generate(string $skill, int $i): array
    {
        $level = (int) substr($skill, 4);
        return str_starts_with($skill, 'mul_') ? self::factory($level, $i) : self::estimate($level, $i);
    }

    private static function factory(int $level, int $i): array
    {
        [$a,$b] = [
            1=>[[16,12],[25,13],[17,32],[21,14],[32,21]],
            2=>[[12,13],[21,14],[31,12],[22,14],[13,13]],
            3=>[[11,23],[12,32],[21,41],[22,32],[31,23],[12,42],[41,22]],
            4=>[[27,39],[16,28],[35,17],[48,26],[63,24],[29,36],[47,38]],
            5=>[[57,64],[49,75],[83,24],[78,59],[94,86],[65,79],[99,99]],
            6=>[[387,6],[70,3],[50,7],[12,4],[85,12]],
        ][$level][$i];
        $story = $level === 6 ? [
            'در اردوگاه ۳۸۷ چادر ۶ نفره داریم. ظرفیت اردوگاه چند نفر است؟',
            'امین روزی ۳ صفحه می‌خواند. در ۱۰ هفته چند صفحه می‌خواند؟',
            'برای یک بلوز ۷ کلاف ۵۰ گرمی مصرف شده است. جرم بلوز چند گرم است؟',
            'علی ۱۲ ساله است. سن پدرش ۵ سال بیشتر از چهار برابر سن علی است. اول چهار برابر سن علی را پیدا کن.',
            'اتوبوسی در هر ساعت ۸۵ کیلومتر می‌رود. در ۱۲ ساعت چند کیلومتر طی می‌کند؟',
        ][$i] : '';
        $expression = "$a × $b";
        $board = ['story'=>$story,'a'=>$a,'b'=>$b,'split'=>[],'rows'=>[]];
        $stages = [];
        $ask = function ($key,$kind,$prompt,$hint,$value,$extra=[]) use (&$board,&$stages) {
            $stages[] = compact('key','kind','prompt','hint','board') + ['expected'=>[$value]] + $extra;
        };
        if ($story) {
            if ($i === 1) $ask('interpret','number','۱۰ هفته چند روز است؟','هر هفته ۷ روز است.',70);
            $ask('interpret','choice','برای پیدا کردن حاصل گروه‌های مساوی چه عملی لازم است؟',
                'به تعداد گروه‌ها و مقدار هر گروه توجه کن.',2,['choices'=>['+','−','×','÷']]);
        }
        $ones = $b % 10;
        $tens = $b - $ones;
        if ($tens) {
            $ask('place_value','number',"یکان $b را بنویس.",'به آخرین رقم سمت راست نگاه کن.',$ones);
            $board['split'][] = $ones;
            $ask('place_value','number',"ارزش رقم دهگان $b چند است؟",'رقم دهگان را در ۱۰ ضرب کن.',$tens);
            $board['split'][] = $tens;
        }

        $width = strlen((string) ($a*$b));
        $board['width'] = $width;
        $values = $tens ? [$a*$ones,$a*$tens,$a*$b] : [$a*$ones];
        foreach ($values as $row=>$value) {
            $board['rows'][] = array_fill(0,$width,'');
            $carry = 0;
            $multiplier = $row === 0 ? $ones : intdiv($tens,10);
            $key = ['ones_product','tens_product','column_add'][$row];
            $prompt = ["$a را در $ones ضرب کن.","$a را در $tens ضرب کن.",'دو ردیف را جمع کن.'][$row];
            foreach (str_split(strrev((string) $value)) as $j=>$digit) {
                $slot = $width-1-$j;
                $place = ['یکان','دهگان','صدگان','هزارگان'][$j];
                if ($row === 2) {
                    $x = intdiv($values[0],10**$j)%10;
                    $y = intdiv($values[1],10**$j)%10;
                    $calc = $x + $y;
                    $hint = "$x و $y را جمع کن.";
                } elseif ($row === 1 && !$j) {
                    $calc = 0;
                    $hint = 'ضرب در دهگان همیشه در جای یکان صفر دارد.';
                } else {
                    $x = intdiv($a,10**($j-$row))%10;
                    $calc = $x*$multiplier;
                    $hint = "$x را در $multiplier ضرب کن.";
                }
                if ($carry) $hint .= " عدد قرمز $carry را هم اضافه کن.";
                $ask($carry ? 'carry' : $key,'digit',"$prompt رقم $place را بنویس.",
                    $hint.' فقط رقم آخر را وارد کن.',(int)$digit,compact('slot','row','carry'));
                $carry = intdiv($calc+$carry,10);
                $board['rows'][$row][$slot] = $digit;
            }
        }
        if ($story && in_array($i,[0,4],true)) {
            $ask('interpret','choice',$i===0 ? 'آیا چادرها برای ۲۳۴۰ نفر کافی است؟' : 'آیا طی کردن مسیر ۹۹۵ کیلومتری در این مدت ممکن است؟',
                'حاصل ضرب را با عدد سؤال مقایسه کن.',$i===0 ? 1 : 0,['choices'=>['بله','خیر']]);
        }
        if ($story && $i===3) $ask('interpret','number','پدر علی چند سال دارد؟','به حاصل ضرب ۵ سال اضافه کن.',53);
        $solution = $board + ['summary'=>$story ? ['۲۳۲۲ نفر جا دارند. ۱۸ نفر جا نمی‌شوند.','۲۱۰ صفحه','۳۵۰ گرم','۴۸ به اضافهٔ ۵ می‌شود ۵۳ سال.','۱۰۲۰ کیلومتر، یعنی ۲۵ کیلومتر بیشتر از مسیر.'][$i] : "$expression = ".($a*$b)];
        return compact('expression','stages','solution');
    }

    private static function estimate(int $level,int $i): array
    {
        $stages = [];
        $board = [];
        $ask = function ($key,$kind,$prompt,$hint,$value,$extra=[]) use (&$board,&$stages) {
            $stages[] = compact('key','kind','prompt','hint','board') + ['expected'=>[$value]] + $extra;
        };
        $roundHint = 'دو فاصله را مقایسه کن. اگر برابر بودند، عدد بزرگ‌تر را انتخاب کن.';
        if ($level===5) {
            $n = [1235,2781,3421,1760,3650][$i];
            $expression = (string)$n;
            $board = ['axis'=>$n];
            $ask('line_position','axis',"نخودی را روی محور به محل تقریبی $n ببر.",'هر فاصلهٔ بزرگ هزار واحد است. خط‌های کوچک صد واحد هستند.',$n);
            $board['marker'] = $n;
            $summary = "جای دقیق $n روی محور";
        } elseif ($level===6 || $level===7) {
            [$a,$op,$b] = ($level===6 ? [[22,'+',37],[55,'+',47],[89,'−',42],[51,'+',67],[75,'−',24],[49,'+',51],[81,'+',27]]
                : [[47,'×',23],[45,'×',57],[25,'×',32],[41,'×',27],[77,'×',69],[36,'×',54],[83,'×',19]])[$i];
            $expression = "$a $op $b";
            $board = ['calc'=>[$a,$op,$b],'rounded'=>[]];
            foreach ([$a,$b] as $n) {
                $v = intdiv($n+5,10)*10;
                $ask($n%10===5?'half_up':'tens','number',"$n را به نزدیک‌ترین ده‌تایی تقریب بزن.",$roundHint,$v);
                $board['rounded'][] = $v;
            }
            $calc = fn($x,$y) => match($op) {'+'=>$x+$y,'−'=>$x-$y,'×'=>$x*$y};
            $result = $calc(...$board['rounded']);
            $ask('estimate_calc','number','با دو عدد تقریبی محاسبه کن.','عمل را روی اعداد ردیف پایین انجام بده.',$result);
            $summary = "حاصل تقریبی $result و حاصل دقیق ".$calc($a,$b);
        } else {
            [$n,$unit] = match($level) {
                1=>[[47,61,38,234,357,183,1476][$i],10],
                2=>[[427,796,537,1371,3520,4560,284][$i],100],
                3=>[[1425,3257,4751,78235,8902,10240,6999][$i],1000],
                4=>[[35,10],[55,10],[450,100],[2500,1000],[1350,100]][$i],
                8=>[[4911,7021,3410,34121,8500][$i],1000],
            };
            $expression = (string)$n;
            $key = [10=>'tens',100=>'hundreds',1000=>'thousands'][$unit];
            $low = intdiv($n,$unit)*$unit;
            $high = $low+$unit;
            $near = $n-$low >= $high-$n ? $high : $low;
            $board = ['number'=>$n,'unit'=>$unit,'mass'=>$level===8,'bounds'=>[]];
            $ask($key,'number','همسایهٔ کوچک‌تر را بنویس.',"بزرگ‌ترین مضرب $unit را که از $n کوچک‌تر است پیدا کن.",$low);
            $board['bounds'][] = $low;
            $ask($key,'number','همسایهٔ بزرگ‌تر را بنویس.',"به همسایهٔ کوچک‌تر $unit اضافه کن.",$high);
            $board['bounds'][] = $high;
            $ask($level===4?'half_up':$key,'choice','نخودی به کدام خانه برود؟',$roundHint,$near===$low?0:1,['choices'=>[$low,$high]]);
            $board['near'] = $near;
            $summary = "$n ≈ $near";
            if ($level===8) {
                $tons = intdiv($near,1000);
                $ask('tonnes','number','وزن تقریبی چند تن است؟','هر هزار کیلوگرم یک تن است.',$tons);
                $summary = "تقریباً $near کیلوگرم، یعنی $tons تن";
            }
        }
        $solution = $board + compact('summary');
        return compact('expression','stages','solution');
    }
}
