<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
</head>
<body>
    <h1>入力内容確認</h1>
    
    <?php

    /*try1

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = $_POST["name"];
        $age = $_POST["age"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $question = $_POST["question"];
        $gender = $_POST["gender"];

        if(!preg_match("/^[ぁ-んァ-ヴー-龠a-zA-Z]+$/u",$name)){
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } elseif (!is_numeric($age)||$age<0||$age>150){
            echo "<p>年齢は0から150の間で入力してください。</p>";
        } elseif (!preg_match("/^[0-9-]+$/",$phone)){
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
        } elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)){
            echo "<p>メールアドレスの形式が正しくありません。</p>";
        } elseif (!preg_match("/^[ぁ-んァ-ヴー-龠a-zA-Z0-9]+$/u",$name)){
            echo "<p>名前は名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } else {
            echo "<p>名前：{$name}</p>";
            echo "<p>年齢：{$age}</p>";
            echo "<p>電話番号：{$phone}</p>";
            echo "<p>メールアドレス：{$email}</p>";
            echo "<p>住所：{$address}</p>";
            echo "<p>質問：{$question}</p>";

            if($gender == "male"){
                echo "<p>性別：男</p>";
            } elseif($gender == "female"){
                echo "<p>性別：女</p>";
            } else {
                echo "<p>性別：その他</p>";
            }
        }
    } else {
        echo "<p>データが送信されていません</p>";
    }
    */

    /*try2*/

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = $_POST["name"];
        $age = $_POST["age"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $question = $_POST["question"];
        $gender = $_POST["gender"];

        if(!preg_match("/^[ぁ-んァ-ヴー-龠a-zA-Z]+$/u",$name)){
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } elseif (!is_numeric($age)||$age<0||$age>150){
            echo "<p>年齢は0から150の間で入力してください。</p>";
        } elseif (!preg_match("/^[0-9-]+$/",$phone)){
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
        } elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)){
            echo "<p>メールアドレスの形式が正しくありません。</p>";
        } elseif (!preg_match("/^[ぁ-んァ-ヴー-龠a-zA-Z0-9]+$/u",$address)){
            echo "<p>住所は名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } else {
            echo "<p>名前：".htmlspecialchars($name, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>年齢：".htmlspecialchars($age, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>電話番号：".htmlspecialchars($phone, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>メールアドレス：".htmlspecialchars($email, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>住所：".htmlspecialchars($address, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>質問：".htmlspecialchars($question, ENT_QUOTES, 'UTF-8')."</p>";

            if($gender == "male"){
                echo "<p>性別：男</p>";
            } elseif($gender == "female"){
                echo "<p>性別：女</p>";
            } else {
                echo "<p>性別：その他</p>";
            }
        }
    } else {
        echo "<p>データが送信されていません</p>";
    }
    
    ?>
</body>
</html>