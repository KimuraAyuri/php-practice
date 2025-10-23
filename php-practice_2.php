<?php
// Q1 tic-tac問題
for($i = 1; $i <= 100; $i++) {
    if ($i % 4 == 0 && $i % 5 == 0) {
        echo 'tic-tac' . "\n";
    } elseif($i % 4 == 0) {
        echo 'tic' . "\n";
    } elseif($i % 5 == 0) {
        echo 'tac' . "\n";
    } else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
// 問題１
foreach($personalInfos as $person){
    if($person['name'] === 'Bさん') {
        echo $person['name'] . 'の電話番号は' . $person['tel'] . 'です。' . "\n";
    }
}
// 問題２
$number = 1;
foreach($personalInfos as $person) {
    echo $number . '番目の' . $person['name'] . 'のメールアドレスは' . $person['mail'] . 'で、電話番号は' . $person['tel'] . 'です。' . "\n";
    $number++;
}
// 問題３
$ageList = [25, 30, 18];
foreach($personalInfos as $person_number => $person) {
    $personalInfos[$person_number]['age'] = $ageList[$person_number];
    var_dump($person_number);
}
var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($class)
    {
        echo $this->studentName . 'は' . $class . 'の授業に出席しました。' . "\n";
    }
}
$yamada = new Student(120, '山田');
echo '学籍番号' . $yamada->studentId . 'の生徒は' . $yamada->studentName . 'です。' . "\n";

// Q4 オブジェクト-2
$yamada->attend('PHP');

// Q5 定義済みクラス
// 問題１
$date = new DateTime();
$date->modify('+1 month');
echo $date->format('Y-m-d') . "\n";
// 問題２
$day1  = new DateTime('1992-04-25');
$today  = new DateTime('now');
$diff = $day1->diff($today);
echo $diff->format('あの日から%a日経過しました。');
?>