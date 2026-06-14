<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー管理プログラム</title>
</head>

<body>
<?php
    echo "<h1>ユーザー管理プログラム</h1>";
    echo "<h2>自己紹介</h2>";

    class User
    {
        public string $name;
        public int $age;

        public function __construct(string $name, int $age)
        {
            $this->name = $name;
            $this->age = $age;
        }

        public function introduce():string
        {
            return "こんにちは、私は" .$this->name. "です。" .$this->age. "です。";
        }

    }

    $user1 = new User('田中太郎',25);
    $user2 = new User('佐藤花子',17);
    $user3 = new User('鈴木一郎',30);
    echo $user1->introduce();
    echo "<br>";
    echo $user2->introduce();
    echo "<br>";
    echo $user3->introduce();

    echo "<h2>成人判定</h2>";

    function adult(User $user):string
    {
        if ($user->age >= 20)
            {
                return $user->name."さんは成人です。";
            } else
            {
                return $user->name."さんは未成年です。";
            }
    }

    echo adult($user1);
    echo "<br/>";
    echo adult($user2);
    echo "<br/>";
    echo adult($user3);
?>
    </body>
</html>