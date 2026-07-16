<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績判定システム</title>
</head>
<body>
    <div class="container">
        <h1>成績判定システム</h1>
        <?php
        $students = [
            ["name" => "田中太郎", "score" => 85],
            ["name" => "佐藤花子", "score" => 92],
            ["name" => "鈴木一郎", "score" => 78],
            ["name" => "高橋美咲", "score" => 65],
            ["name" => "伊藤健太", "score" => 58],
        ];

        function getGrade($score) {
            if ($score >= 90) {
                return ["grade" => "A", "status" => "優秀"];
            } elseif ($score >= 80) {
                return ["grade" => "B", "status" => "良好"];
            } elseif ($score >= 70) {
                return ["grade" => "C", "status" => "普通"];
            } elseif ($score >= 60) {
                return ["grade" => "D", "status" => "要努力"];
            } else {
                return ["grade" => "F", "status" => "不合格"];
            }
        }

        $pass_count = 0;
        $fail_count = 0;
        $total_score = 0;

        echo "<h2>【個別成績】</h2>";
        echo "<table>";
        echo "<tr><th>名前</th><th>点数</th><th>評価</th><th>判定</th></tr>";

        foreach ($students as $student) {
            $name = $student["name"];
            $score = $student["score"];
            $result = getGrade($score);
            $grade = $result["grade"];
            $status = $result["status"];

            $total_score += $score;
            if ($score >= 60) {
                $pass_count++;
            } else {
                $fail_count++;
            }

            echo "<tr>";
            echo "<td>{$name}</td>";
            echo "<td>{$score}点</td>";
            echo "<td class='grade-{$grade}'>{$grade}</td>";
            echo "<td>{$status}</td>";
            echo "</tr>";
        }
        echo "</table>";

        $average_score = $total_score / count($students);

        echo "【統計情報】";
        echo "<div class = 'status'>";
        echo "<p>合格者数: <strong>{$pass_count}</strong>人</p>";
        echo "<p>不合格者数: <strong>{$fail_count}</strong>人</p>";
        echo "<p>平均点: <strong>" . number_format($average_score, 1) . "</strong>点</p>";
        echo "</div>";
        
        ?>
    </div>
</body>
</html> 