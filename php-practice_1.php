<?php
// Q1 変数と文字列
$name = '木村歩里';
echo '私の名前は「' . $name . '」です。';

// Q2 四則演算
$num = 5 * 4;
echo $num;
echo $num / 2;

// Q3 日付操作
echo '現在時刻は、' . date('Y年m月d日 H時i分s秒') . 'です。';

// Q4 条件分岐-1 if文
$device  = 'mac';
if(
    $device === 'windows' ||
    $device === 'mac' 
    ) {
    echo '使用OSは、' . $device . 'です。';
} else {
    echo 'どちらでもありません。';
}

// Q5 条件分岐-2 三項演算子
$age = 20;
$messege = ($age > 18) ? '成人です。' : '未成年です。';
echo $messege;

// Q6 配列
$area = ['東京都','神奈川県','栃木県','千葉県','埼玉県','茨城県'];
echo $area[2] . 'と' . $area[3] . 'は関東地方の都道府県です。';

// Q7 連想配列-1
$area2 = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市'
];
foreach($area2 as $prefecture => $city){
    echo $city . "\n";
};

// Q8 連想配列-2
foreach($area2 as $prefecture => $city){
    if($prefecture === '埼玉県'){
        echo $prefecture . 'の県庁所在地は、' . $city . 'です。';
    };
};
echo $area2[3] . "\n";

// Q9 連想配列-3
$area3 = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
    '愛知県' => '名古屋市',
    '大阪府' => '大阪市'
];
foreach($area3 as $prefecture => $city){
    if($prefecture === '東京都' ||
       $prefecture === '神奈川県' ||
       $prefecture === '千葉県' ||
       $prefecture === '埼玉県' ||
       $prefecture === '栃木県' ||
       $prefecture === '群馬県' ||
       $prefecture === '茨城県' ||
    ) {
        echo $prefecture . 'の県庁所在地は、' . $city . 'です。' . "\n";
    } else {
        echo $prefecture . 'は関東地方ではありません。' . "\n";
    }
}

// Q10 関数-1
function hello($name){
    echo $name . 'さん、こんにちは。' . "\n";
}
hello('金谷');
hello('安藤');

// Q11 関数-2
function calcTaxInPrice($price){
    $taxInPrice = $price * 1.1;
    return $taxInPrice;
}
$taxInPrice = calcTaxInPrice(1000);
echo  '1000円の商品の税込価格は' . $taxInPrice . 'です。' . "\n";

// Q12 関数とif文
function distinguishNum($num){
    if($num % 2 === 1) {
        echo $num . 'は奇数です。' . "\n";
    } else {
        echo $num . 'は偶数です。' . "\n";
    }
}
distinguishNum(11);
distinguishNum(24);

// Q13 関数とswitch文
function evaluateGrade($grade){
    switch ($grade){
        case 'A':
        case 'B':
            echo '合格です。' . "\n";
            break;

        case 'C':
            echo '合格ですが追加課題があります。' . "\n";
            break;

        case 'D':
            echo '不合格です。' . "\n";
            break;
        
        default:
            echo '判定不明です。講師に問い合わせてください。' . "\n";
            break;
    }
}
evaluateGrade('A');
evaluateGrade('X');


?>